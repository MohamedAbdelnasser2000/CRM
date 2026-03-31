<?php
namespace App\Http\Controllers\Admin\SalesManager\CallScript;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CallScript;
use App\Models\CallScriptBlock;
use App\Models\CourseInstance;
use App\Models\CallScriptUsage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use App\Models\Admin;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class CallScriptController extends Controller
{
public function __construct()
{
$this->middleware('check.permission:manage_call_scripts');
}
/**
* عرض جميع السكريبتات
*/
public function index(Request $request)
{
// ✅ إضافة تحقق من البيانات
\Log::info('Call Scripts Index - Loading data...');
$query = CallScript::with([
'createdBy:id,uuid,name',
'courseInstances' => function($q) {
$q->with('course:id,title_ar,title_en');
}
])
->withCount('usages')
->when($request->filled('search'), function ($q) use ($request) {
$q->where(function($query) use ($request) {
$query->where('title_ar', 'like', "%{$request->search}%")
->orWhere('title_en', 'like', "%{$request->search}%");
});
})
->when($request->filled('status'), function ($q) use ($request) {
$q->where('is_active', $request->status === 'active');
});
$scripts = $query->latest()->paginate(15);
// ✅ تسجيل البيانات للتحقق
\Log::info('Scripts loaded:', [
'count' => $scripts->count(),
'first_id' => $scripts->first()?->id ?? 'null',
'first_title' => $scripts->first()?->title ?? 'null'
]);
// حساب الإحصائيات
$totalScripts = CallScript::count();
$activeScripts = CallScript::where('is_active', true)->count();
$totalUsages = CallScriptUsage::count();
// معدل الامتثال
$usedActiveScripts = CallScript::where('is_active', true)
->has('usages')
->count();
$complianceRate = $totalScripts > 0 ? round(($usedActiveScripts / $totalScripts) * 100, 2) : 0;
// إحصائيات إضافية
$topPerformingScripts = CallScript::withCount(['usages as successful_usages' => function($q) {
$q->where('outcome', 'enrolled');
}])
->with('courseInstances.course:id,title_ar,title_en')
->orderBy('successful_usages', 'desc')
->limit(5)
->get();
$recentlyUsedScripts = CallScript::with([
'courseInstances.course:id,title_ar,title_en',
'usages' => function($q) {
$q->latest()->limit(1)->with('usedBy:id,uuid,name');
}
])
->has('usages')
->join('call_script_usages as csu', 'call_scripts.id', '=', 'csu.call_script_id')
->select('call_scripts.*')
->distinct()
->orderByDesc(\DB::raw('csu.used_at'))
->limit(5)
->get();
return view('Admin.AdminControl.SalesManager.call-scripts.index', compact(
'scripts',
'totalScripts',
'activeScripts',
'totalUsages',
'complianceRate',
'topPerformingScripts',
'recentlyUsedScripts'
));
}
/**
* عرض نموذج إنشاء سكريبت جديد
*/
public function create()
{
$courseInstances = CourseInstance::active()
->with('course:id,title_ar,title_en')
->get();
$templates = \App\Models\CallScriptTemplate::active()->get();
return view('Admin.AdminControl.SalesManager.call-scripts.create', compact('courseInstances', 'templates'));
}
/**
* تخزين سكريبت جديد
*/
public function store(Request $request)
{
\Log::info('Call Script Store Request:', [
'title_ar' => $request->title_ar,
'title_en' => $request->title_en,
'course_instance_ids_count' => count($request->course_instance_ids),
'blocks_count' => count($request->blocks),
]);
$validator = Validator::make($request->all(), [
'title_ar' => 'required|string|max:255',
'title_en' => 'required|string|max:255',
'description_ar' => 'nullable|string',
'description_en' => 'nullable|string',
'course_instance_ids' => 'required|array|min:1',
'course_instance_ids.*' => 'exists:course_instances,id',
'blocks' => 'required|array|min:1',
'blocks.*.title_ar' => 'required|string|max:255',
'blocks.*.title_en' => 'required|string|max:255',
'blocks.*.content_ar' => 'required|string',
'blocks.*.content_en' => 'required|string',
'blocks.*.block_type' => 'nullable|string|in:introduction,objection,closing,custom,screening',
]);
if ($validator->fails()) {
\Log::warning('Validation Failed:', $validator->errors()->toArray());
return back()->withErrors($validator)->withInput();
}
try {
\DB::beginTransaction();
$currentUser = Auth::guard('admin')->user();
if (!$currentUser) {
throw new \Exception(__('User session is invalid.'));
}
// ✅ الحل: استخدام DB::table بدلًا من save()
$scriptId = (string) Str::orderedUuid();
\DB::table('call_scripts')->insert([
'id' => $scriptId,
'title_ar' => $request->title_ar,
'title_en' => $request->title_en,
'description_ar' => $request->description_ar,
'description_en' => $request->description_en,
'is_active' => true,
'created_by' => $currentUser->uuid,
'created_at' => now(),
'updated_at' => now(),
]);
\Log::info('Call Script Created with DB::table:', [
'id' => $scriptId,
'title' => $request->title_ar
]);
// التحقق من صحة Course Instance IDs
$validInstanceIds = CourseInstance::whereIn('id', $request->course_instance_ids)
->pluck('id')
->toArray();
if (empty($validInstanceIds)) {
throw new \Exception(__('No course instances found. Please check your selection.'));
}
// ربط بالجلسات
\DB::table('call_script_course_instance')->insert(
collect($validInstanceIds)->map(function ($instanceId) use ($scriptId, $currentUser) {
return [
'call_script_id' => $scriptId,
'course_instance_id' => $instanceId,
'assigned_by' => $currentUser->uuid,
'assigned_at' => now(),
];
})->toArray()
);
\Log::info('Course Instances Attached:', [
'count' => count($validInstanceIds),
'instances' => $validInstanceIds
]);
// ✅ إنشاء الكتل مع توليد UUID لكل كتلة
$blocks = $request->blocks;
$createdBlocks = 0;
foreach ($blocks as $index => $blockData) {
if (empty($blockData['title_ar']) || empty($blockData['content_ar'])) {
\Log::warning('Skipping invalid block:', ['index' => $index, 'data' => $blockData]);
continue;
}
// ✅ توليد UUID جديد لكل كتلة
$blockId = (string) Str::orderedUuid();
\DB::table('call_script_blocks')->insert([
'id' => $blockId, // ✅ إضافة UUID
'call_script_id' => $scriptId,
'title_ar' => $blockData['title_ar'],
'title_en' => $blockData['title_en'] ?? $blockData['title_ar'],
'content_ar' => $blockData['content_ar'],
'content_en' => $blockData['content_en'] ?? $blockData['content_ar'],
'block_type' => $blockData['block_type'] ?? 'custom',
'order' => $index,
'is_active' => true,
'created_at' => now(),
'updated_at' => now(),
]);
$createdBlocks++;
\Log::info('Block Created:', [
'id' => $blockId, // ✅ استخدام $blockId الصحيح
'title' => $blockData['title_ar'],
'order' => $index
]);
}
\DB::commit();
\Log::info('Call Script Creation Successful:', [
'script_id' => $scriptId,
'blocks_created' => $createdBlocks,
'instances_attached' => count($validInstanceIds)
]);
return redirect()->route('sales.manager.call-scripts.index')
->with('success', __('Call script ":title" created successfully and linked to :count course instances.', [
'title' => $request->title_ar,
'count' => count($validInstanceIds)
]));
} catch (\Exception $e) {
\DB::rollback();
\Log::error('Call Script Creation Error:', [
'message' => $e->getMessage(),
'file' => $e->getFile(),
'line' => $e->getLine(),
]);
$errorMessage = __('An error occurred while creating the call script. Please try again.');
if (app()->environment('local', 'development')) {
$errorMessage .= ' (' . $e->getMessage() . ')';
}
return back()->with('error', $errorMessage)->withInput();
}
}
/**
* تفعيل/إيقاف سكريبت
*/
public function toggleStatus(CallScript $script)
{
$script->update(['is_active' => !$script->is_active]);
return response()->json([
'success' => true,
'is_active' => $script->is_active,
'message' => $script->is_active
? __('تم تفعيل السكريبت بنجاح.')
: __('تم إيقاف السكريبت بنجاح.')
]);
}
/**
* عرض تقرير عام لجميع السكريبتات
*/
public function usageReportGlobal()
{
// ========== 1. استعلامات الفلترة والبحث ==========
$query = CallScript::with([
'createdBy:id,uuid,name,avatar',
'courseInstances.course:id,title_ar,title_en',
'usages'
])->withCount('usages');
// تطبيق فلتر البحث إذا موجود
if (request()->filled('search')) {
$query->where(function($q) {
$q->where('title', 'like', '%' . request('search') . '%')
->orWhere('description', 'like', '%' . request('search') . '%');
});
}
// تطبيق فلتر الحالة إذا موجود
if (request()->filled('status')) {
$query->where('is_active', request('status') === 'active');
}
// تطبيق فلتر الكورس إذا موجود
if (request()->filled('course')) {
$query->whereHas('courseInstances', function($q) {
$q->where('course_id', request('course'));
});
}
$scripts = $query->latest()->paginate(20);
// ========== 2. إحصائيات رئيسية شاملة ==========
$totalScripts = CallScript::count();
$activeScripts = CallScript::where('is_active', true)->count();
$totalUsages = CallScriptUsage::count();
// متوسط جودة المكالمات
$avgQuality = CallScriptUsage::whereNotNull('quality_score')
->avg('quality_score') ?? 0;
// متوسط فعالية السكريبتات
$avgEffectiveness = CallScriptUsage::whereNotNull('script_effectiveness')
->avg('script_effectiveness') ?? 0;
// متوسط المدة
$avgDuration = CallScriptUsage::whereNotNull('duration_seconds')
->avg('duration_seconds') ?? 0;
// معدل التحويل العام
$totalEnrolled = CallScriptUsage::where('outcome', 'confirmed')->count();
$conversionRate = $totalUsages > 0
? round(($totalEnrolled / $totalUsages) * 100, 2)
: 0;
// نسبة الامتثال للسكريبتات
$scriptFollowedCount = CallScriptUsage::where('script_followed', true)->count();
$scriptFollowedRate = $totalUsages > 0
? round(($scriptFollowedCount / $totalUsages) * 100, 2)
: 0;
// عدد التقييمات
$withQualityScore = CallScriptUsage::whereNotNull('quality_score')->count();
$withEffectiveness = CallScriptUsage::whereNotNull('script_effectiveness')->count();
// معدل إكمال التقييمات
$qualityCompletionRate = $totalUsages > 0
? round(($withQualityScore / $totalUsages) * 100, 2)
: 0;
$effectivenessCompletionRate = $totalUsages > 0
? round(($withEffectiveness / $totalUsages) * 100, 2)
: 0;
// إحصائيات النتائج المختلفة
$stats = [
'total_scripts' => $totalScripts,
'active_scripts' => $activeScripts,
'inactive_scripts' => $totalScripts - $activeScripts,
'total_usages' => $totalUsages,
'avg_quality' => round($avgQuality, 1),
'avg_effectiveness' => round($avgEffectiveness, 1),
'avg_duration' => round($avgDuration / 60, 2), // بالدقائق
'total_enrolled' => $totalEnrolled,
'conversion_rate' => $conversionRate,
'script_followed_rate' => $scriptFollowedRate,
'with_quality_score' => $withQualityScore,
'with_effectiveness' => $withEffectiveness,
'quality_completion_rate' => $qualityCompletionRate,
'effectiveness_completion_rate' => $effectivenessCompletionRate,
'total_interested' => CallScriptUsage::where('outcome', 'interested')->count(),
'total_callback' => CallScriptUsage::where('outcome', 'maybe')->count(),
'total_rejected' => CallScriptUsage::where('outcome', 'rejected')->count(),
'total_vip' => CallScriptUsage::where('outcome', 'vip')->count(),
'total_answered' => CallScriptUsage::where('outcome', 'answer')->count(),
'total_no_answer' => CallScriptUsage::where('outcome', 'no_answer')->count(),
];
// ========== 3. أفضل 10 سكريبتات حسب معدل التحويل ==========
$topScriptsByConversion = CallScript::select([
'call_scripts.id',
'call_scripts.title_en',
'call_scripts.is_active',
])
->join('call_script_usages', 'call_scripts.id', '=', 'call_script_usages.call_script_id')
->selectRaw('COUNT(call_script_usages.id) as total_count')
->selectRaw('SUM(CASE WHEN call_script_usages.outcome = "confirmed" THEN 1 ELSE 0 END) as enrolled_count')
->selectRaw('AVG(call_script_usages.script_effectiveness) as avg_effectiveness')
->selectRaw('AVG(call_script_usages.quality_score) as avg_quality')
->groupBy('call_scripts.id', 'call_scripts.title_en', 'call_scripts.is_active')
->havingRaw('COUNT(call_script_usages.id) >= 5') // حد أدنى 5 استخدامات
->orderByRaw('SUM(CASE WHEN call_script_usages.outcome = "confirmed" THEN 1 ELSE 0 END) * 100.0 / COUNT(call_script_usages.id) DESC')
->limit(10)
->get()
->map(function($script) {
$script->conversion_rate = $script->total_count > 0
? round(($script->enrolled_count / $script->total_count) * 100, 2)
: 0;
return $script;
});
// ========== 4. أفضل 10 سكريبتات حسب الاستخدام ==========
$topScriptsByUsage = CallScript::withCount('usages')
->with('courseInstances.course:id,title_ar,title_en')
->orderBy('usages_count', 'desc')
->limit(10)
->get();
// ========== 5. أفضل 10 وكلاء نشطين ==========
$topAgents = Admin::select([
'admins.uuid',
'admins.name',
'admins.position',
'admins.avatar',
])
->join('call_script_usages', 'admins.uuid', '=', 'call_script_usages.used_by')
->selectRaw('COUNT(call_script_usages.id) as total_calls')
->selectRaw('SUM(CASE WHEN call_script_usages.outcome = "confirmed" THEN 1 ELSE 0 END) as enrolled_count')
->selectRaw('AVG(call_script_usages.script_effectiveness) as avg_effectiveness')
->selectRaw('AVG(call_script_usages.quality_score) as avg_quality')
->selectRaw('AVG(call_script_usages.duration_seconds) as avg_duration')
->groupBy('admins.uuid', 'admins.name', 'admins.position', 'admins.avatar')
->havingRaw('COUNT(call_script_usages.id) >= 10') // حد أدنى 10 مكالمات
->orderBy('total_calls', 'desc')
->limit(10)
->get()
->map(function($agent) {
$agent->conversion_rate = $agent->total_calls > 0
? round(($agent->enrolled_count / $agent->total_calls) * 100, 2)
: 0;
$agent->avg_duration_minutes = round($agent->avg_duration / 60, 2);
$agent->effectiveness_percentage = $agent->avg_effectiveness
? round(($agent->avg_effectiveness / 5) * 100, 1)
: 0;
return $agent;
});
// ========== 6. بيانات الرسوم البيانية ==========
// أ. توزيع الاستخدام حسب السكريبتات
$scriptUsageData = CallScriptUsage::selectRaw('call_script_id, COUNT(*) as count')
->groupBy('call_script_id')
->orderByDesc('count')
->limit(10)
->get()
->mapWithKeys(function($item) {
$script = CallScript::find($item->call_script_id);
return [$script ? $script->title : 'Unknown' => $item->count];
});
// ب. توزيع النتائج
$outcomeData = [
'confirmed' => CallScriptUsage::where('outcome', 'confirmed')->count(),
'interested' => CallScriptUsage::where('outcome', 'interested')->count(),
'vip' => CallScriptUsage::where('outcome', 'vip')->count(),
'maybe' => CallScriptUsage::where('outcome', 'maybe')->count(),
'answer' => CallScriptUsage::where('outcome', 'answer')->count(),
'no_answer' => CallScriptUsage::where('outcome', 'no_answer')->count(),
'rejected' => CallScriptUsage::where('outcome', 'rejected')->count(),
];
// ج. توزيع الاستخدام حسب الوقت (آخر 30 يوم)
$thirtyDaysAgo = now()->subDays(30)->startOfDay();
$timeSeriesData = CallScriptUsage::where('used_at', '>=', $thirtyDaysAgo)
->selectRaw('DATE(used_at) as usage_date, COUNT(*) as usage_count')
->groupBy('usage_date')
->orderBy('usage_date')
->get()
->pluck('usage_count', 'usage_date');
// إنشاء مصفوفة كاملة للتاريخ مع ملء الأصفار
$allDates = [];
$allCounts = [];
$currentDate = clone $thirtyDaysAgo;
while ($currentDate->lte(now())) {
$dateString = $currentDate->format('Y-m-d');
$allDates[] = $currentDate->format('M d');
$allCounts[] = $timeSeriesData->get($dateString, 0);
$currentDate->addDay();
}
$chartData = [
'scripts' => [
'labels' => $scriptUsageData->keys()->toArray(),
'values' => $scriptUsageData->values()->toArray(),
'colors' => ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40', '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0']
],
'outcomes' => [
'labels' => [
__('Confirmed'),
__('Interested'),
__('VIP'),
__('Maybe'),
__('Answered'),
__('No Answer'),
__('Rejected')
],
'values' => array_values($outcomeData),
'colors' => ['#4CAF50', '#2196F3', '#9C27B0', '#FF9800', '#03A9F4', '#9E9E9E', '#F44336']
],
'time_series' => [
'dates' => $allDates,
'counts' => $allCounts
]
];
// ========== 7. توزيع الكتل الأكثر استخداماً ==========
$allBlocks = CallScriptBlock::all();
$usagesWithBlocks = CallScriptUsage::whereNotNull('blocks_used_ids')
->where('blocks_used_ids', '!=', '[]')
->pluck('blocks_used_ids');
$blockCounts = [];
foreach ($usagesWithBlocks as $blocksData) {
// ✅ التحقق من نوع البيانات قبل json_decode
if (is_array($blocksData)) {
$blocksArray = $blocksData;
} elseif (is_string($blocksData)) {
$blocksArray = json_decode($blocksData, true);
} else {
continue;
}
if (is_array($blocksArray)) {
foreach ($blocksArray as $blockId) {
$blockId = (string) $blockId;
$blockCounts[$blockId] = ($blockCounts[$blockId] ?? 0) + 1;
}
}
}
$blocksUsage = $allBlocks->map(function($block) use ($blockCounts) {
return [
'id' => $block->id,
'title' => $block->title_ar ?? $block->title_en,
'usage_count' => $blockCounts[(string) $block->id] ?? 0,
'block_type' => $block->block_type,
'script_title' => optional($block->script)->title,
];
})
->sortByDesc('usage_count')
->take(15)
->values();
// ========== 8. آخر 10 مكالمات ==========
$recentCalls = CallScriptUsage::with([
'usedBy:id,uuid,name',
'lead:id,full_name',
'script:id,title_en',
])
->latest()
->limit(10)
->get();
// ========== 9. إحصائيات إضافية ==========
$uniqueAgents = CallScriptUsage::distinct('used_by')->count('used_by');
$uniqueLeads = CallScriptUsage::distinct('lead_id')->count('lead_id');
// متوسط عدد الكتل المستخدمة
$avgBlocksUsed = CallScriptUsage::avg('blocks_used_count') ?? 0;
return view('Admin.AdminControl.SalesManager.call-scripts.global-usage-report', compact(
'scripts',
'stats',
'topScriptsByConversion',
'topScriptsByUsage',
'topAgents',
'chartData',
'blocksUsage',
'recentCalls',
'uniqueAgents',
'uniqueLeads',
'avgBlocksUsed'
));
}
// في CallScriptController.php
public function getScriptDetails(string $scriptId)
{
$script = CallScript::with([
'blocks' => fn($q) => $q->active()->orderBy('order'),
'courseInstances.course:id,title_ar,title_en',
'createdBy:id,uuid,name'
])->findOrFail($scriptId);
return response()->json([
'id' => $script->id,
'title' => $script->title,
'description' => $script->description,
'is_active' => $script->is_active,
'blocks' => $script->blocks->map(fn($block) => [
'id' => $block->id,
'title' => $block->title,
'content' => $block->content,
'block_type' => $block->block_type,
'order' => $block->order,
]),
'course_instances' => $script->courseInstances->map(fn($instance) => [
'id' => $instance->id,
'course_title' => app()->getLocale() == 'ar'
? $instance->course?->title_ar
: $instance->course?->title_en,
'start_date' => $instance->start_date?->format('Y-m-d'),
]),
'usage_count' => $script->usages()->count(),
'creator' => [
'name' => $script->createdBy->name ?? 'System',
'avatar' => $script->createdBy->avatar
? asset('storage/' . $script->createdBy->avatar)
: asset('assets/img/avatar.png')
],
'created_at' => $script->created_at->format('M d, Y'),
'updated_at' => $script->updated_at->format('M d, Y'),
]);
}
/**
* API: جلب سكريبت لجلسة محددة
*/
public function getScriptForInstance($instanceId)
{
$instance = CourseInstance::findOrFail($instanceId);
$script = $instance->callScripts()
->active()
->with('blocks')
->first();
if (!$script) {
return response()->json([
'error' => __('لم يتم العثور على سكريبت مكالمة نشط لهذه الجلسة.')
], 404);
}
return response()->json([
'id' => $script->id,
'title' => $script->title,
'description' => $script->description,
'blocks' => $script->blocks->sortBy('order')->map(function ($block) {
return [
'id' => $block->id,
'title' => $block->title,
'content' => $block->content,
'block_type' => $block->block_type,
'order' => $block->order,
];
})
]);
}
/**
* استيراد من قالب
*/
public function importFromTemplate(Request $request)
{
$validator = Validator::make($request->all(), [
'template_id' => 'required|exists:call_script_templates,id',
]);
if ($validator->fails()) {
return response()->json(['error' => $validator->errors()->first()], 422);
}
$template = \App\Models\CallScriptTemplate::findOrFail($request->template_id);
return response()->json([
'success' => true,
'template' => $template,
'blocks_template' => $template->blocks_template,
]);
}
/**
* عرض تقرير استخدام سكريبت محدد
*/
public function usageReport(CallScript $script)
{
// ========== 1. استعلامات الفلترة ==========
$query = CallScriptUsage::with([
'usedBy:id,uuid,name,avatar,position',
'lead:id,full_name,email,phone',
'courseInstance.course:id,title_ar,title_en'
])
->where('call_script_id', $script->id);
// تطبيق فلتر الوكيل إذا موجود
if (request()->filled('agent')) {
$query->where('used_by', request()->agent);
}
$usages = $query->latest()->paginate(20);
// ========== 2. إحصائيات رئيسية دقيقة ==========
$totalUsages = CallScriptUsage::where('call_script_id', $script->id)->count();
// متوسط المدة - فقط للسجلات التي لديها مدة
$avgDuration = CallScriptUsage::where('call_script_id', $script->id)
->whereNotNull('duration_seconds')
->avg('duration_seconds') ?? 0;
// عدد التحويلات (ملاحظة: التحويلات في النموذج تسمى 'confirmed' وليس 'enrolled')
$conversionCount = CallScriptUsage::where('call_script_id', $script->id)
->where('outcome', 'confirmed') // تم التصحيح هنا
->count();
// معدل التحويل
$conversionRate = $totalUsages > 0
? round(($conversionCount / $totalUsages) * 100, 2)
: 0;
// متوسط الجودة - فقط للسجلات التي لديها تقييم من المدير
$avgQuality = CallScriptUsage::where('call_script_id', $script->id)
->whereNotNull('quality_score')
->avg('quality_score') ?? 0;
// فعالية السكريبت - فقط للسجلات التي لديها تقييم من الوكيل
$avgEffectiveness = CallScriptUsage::where('call_script_id', $script->id)
->whereNotNull('script_effectiveness')
->avg('script_effectiveness') ?? 0;
// متوسط عدد الكتل المستخدمة
$avgBlocksUsed = CallScriptUsage::where('call_script_id', $script->id)
->avg('blocks_used_count') ?? 0;
// نسبة الامتثال للسكريبت
$scriptFollowedCount = CallScriptUsage::where('call_script_id', $script->id)
->where('script_followed', true)
->count();
$scriptFollowedRate = $totalUsages > 0
? round(($scriptFollowedCount / $totalUsages) * 100, 2)
: 0;
// عدد التقييمات
$withEffectiveness = CallScriptUsage::where('call_script_id', $script->id)
->whereNotNull('script_effectiveness')
->count();
$withQualityScore = CallScriptUsage::where('call_script_id', $script->id)
->whereNotNull('quality_score')
->count();
// معدل إكمال التقييمات
$qualityCompletionRate = $totalUsages > 0
? round(($withQualityScore / $totalUsages) * 100, 2)
: 0;
$effectivenessCompletionRate = $totalUsages > 0
? round(($withEffectiveness / $totalUsages) * 100, 2)
: 0;
// حساب النتائج المختلفة (مطابقة لقيم النموذج)
$stats = [
'total_usages' => $totalUsages,
'avg_duration' => round($avgDuration / 60, 2), // بالدقائق
'conversion_rate' => $conversionRate,
'avg_quality' => round($avgQuality, 1), // من المدير (قد يكون 0)
'avg_effectiveness' => round($avgEffectiveness, 1), // من الوكيل (البيان الفعلي)
'avg_blocks_used' => round($avgBlocksUsed, 1), // من الوكيل
'script_followed_count' => $scriptFollowedCount, // من الوكيل
'script_followed_rate' => $scriptFollowedRate, // من الوكيل
'with_quality_score' => $withQualityScore,
'with_effectiveness' => $withEffectiveness,
'quality_completion_rate' => $qualityCompletionRate,
'effectiveness_completion_rate' => $effectivenessCompletionRate,
'total_enrolled' => $conversionCount, // confirmed = enrolled
'total_interested' => CallScriptUsage::where('call_script_id', $script->id)
->where('outcome', 'interested')
->count(),
'total_callback' => CallScriptUsage::where('call_script_id', $script->id)
->where('outcome', 'maybe') // تم التصحيح: 'maybe' = callback في النموذج
->count(),
'total_rejected' => CallScriptUsage::where('call_script_id', $script->id)
->where('outcome', 'rejected')
->count(),
'total_vip' => CallScriptUsage::where('call_script_id', $script->id)
->where('outcome', 'vip')
->count(),
'total_answered' => CallScriptUsage::where('call_script_id', $script->id)
->where('outcome', 'answer')
->count(),
'total_no_answer' => CallScriptUsage::where('call_script_id', $script->id)
->where('outcome', 'no_answer')
->count(),
];
// ========== 3. وكلاء نشطين ==========
$uniqueAgents = CallScriptUsage::where('call_script_id', $script->id)
->distinct('used_by')
->count('used_by');
// ========== 4. أفضل الوكلاء (معدل دقيق مع حد أدنى) ==========
$topAgents = Admin::select([
'admins.uuid',
'admins.name',
'admins.position',
'admins.avatar',
])
->join('call_script_usages', 'admins.uuid', '=', 'call_script_usages.used_by')
->where('call_script_usages.call_script_id', $script->id)
->whereNotNull('call_script_usages.script_effectiveness') // فقط التقييمات الفعلية من الوكيل
->selectRaw('COUNT(call_script_usages.id) as usage_count')
->selectRaw('AVG(call_script_usages.script_effectiveness) as avg_effectiveness') // من الوكيل
->selectRaw('AVG(call_script_usages.blocks_used_count) as avg_blocks_used') // من الوكيل
->selectRaw('SUM(CASE WHEN call_script_usages.script_followed = 1 THEN 1 ELSE 0 END) * 100.0 / COUNT(*) as compliance_rate') // من الوكيل
->selectRaw('SUM(CASE WHEN call_script_usages.outcome = "confirmed" THEN 1 ELSE 0 END) as enrolled_count')
->selectRaw('SUM(CASE WHEN call_script_usages.outcome = "confirmed" THEN 1 ELSE 0 END) * 100.0 / COUNT(*) as conversion_rate')
->groupBy('admins.uuid', 'admins.name', 'admins.position', 'admins.avatar')
->havingRaw('COUNT(call_script_usages.id) >= 3') // حد أدنى 3 استخدامات
->orderBy('avg_effectiveness', 'desc') // ترتيب حسب فعالية السكريبت
->limit(5)
->get()
->map(function($agent) {
$agent->effectiveness_percentage = round(($agent->avg_effectiveness / 5) * 100, 1);
$agent->performance_level = $this->getAgentPerformanceLevel($agent->avg_effectiveness);
$agent->performance_color = $this->getAgentPerformanceColor($agent->avg_effectiveness);
return $agent;
});
// ========== 5. وكلاء للـ filter ==========
$agents = Admin::whereIn('uuid', function($query) use ($script) {
$query->select('used_by')
->from('call_script_usages')
->where('call_script_id', $script->id);
})
->get();
// ========== 6. بيانات الرسوم البيانية ==========
// تحديد تاريخ البداية: إما تاريخ إنشاء السكريبت أو قبل 30 يوماً (أيهما أقرب)
$scriptCreationDate = $script->created_at->startOfDay();
$thirtyDaysAgo = now()->subDays(30)->startOfDay();
$chartStartDate = $scriptCreationDate->isAfter($thirtyDaysAgo) ? $scriptCreationDate : $thirtyDaysAgo;
$chartEndDate = now()->endOfDay();
// جلب البيانات الفعلية من قاعدة البيانات
$actualUsageData = CallScriptUsage::where('call_script_id', $script->id)
->whereBetween('used_at', [$chartStartDate, $chartEndDate])
->selectRaw('DATE(used_at) as usage_date, COUNT(*) as usage_count')
->groupBy('usage_date')
->get()
->pluck('usage_count', 'usage_date'); // مصفوفة: التاريخ => العدد
// إنشاء مصفوفة كاملة للتاريخ مع ملء الأصفار
$allDates = [];
$allCounts = [];
$currentDate = clone $chartStartDate;
while ($currentDate->lte($chartEndDate)) {
$dateString = $currentDate->format('Y-m-d');
$allDates[] = $currentDate->format('M d'); // تنسيق العرض
$allCounts[] = $actualUsageData->get($dateString, 0); // 0 إذا لم توجد بيانات
$currentDate->addDay();
}
// بيانات الرسم البياني
$chartData = [
'dates' => $allDates,
'calls' => $allCounts,
// توزيع النتائج (مطابقة لقيم النموذج)
'outcomes' => [
'labels' => [
__('Confirmed'),
__('Interested'),
__('VIP'),
__('Maybe'),
__('Answered'),
__('No Answer'),
__('Rejected')
],
'values' => [
CallScriptUsage::where('call_script_id', $script->id)->where('outcome', 'confirmed')->count(),
CallScriptUsage::where('call_script_id', $script->id)->where('outcome', 'interested')->count(),
CallScriptUsage::where('call_script_id', $script->id)->where('outcome', 'vip')->count(),
CallScriptUsage::where('call_script_id', $script->id)->where('outcome', 'maybe')->count(),
CallScriptUsage::where('call_script_id', $script->id)->where('outcome', 'answer')->count(),
CallScriptUsage::where('call_script_id', $script->id)->where('outcome', 'no_answer')->count(),
CallScriptUsage::where('call_script_id', $script->id)->where('outcome', 'rejected')->count(),
],
'colors' => ['#4CAF50', '#2196F3', '#9C27B0', '#FF9800', '#03A9F4', '#9E9E9E', '#F44336']
],
];
// ========== 7. توزيع الكتل المستخدمة (طريقة محسّنة) ==========
// جلب جميع الكتل الخاصة بالسكريبت
$allBlocks = CallScriptBlock::where('call_script_id', $script->id)->get();
// جلب جميع استخدامات السكريبت مع الكتل المستخدمة
$usagesWithBlocks = CallScriptUsage::where('call_script_id', $script->id)
->whereNotNull('blocks_used_ids')
->where('blocks_used_ids', '!=', '[]')
->pluck('blocks_used_ids');
// حساب عدد مرات استخدام كل كتلة
$blockCounts = [];
foreach ($usagesWithBlocks as $blocksData) {
// ✅ التحقق من نوع البيانات قبل json_decode
if (is_array($blocksData)) {
$blocksArray = $blocksData;
} elseif (is_string($blocksData)) {
$blocksArray = json_decode($blocksData, true);
} else {
continue;
}
if (is_array($blocksArray)) {
foreach ($blocksArray as $blockId) {
$blockId = (string) $blockId; // تأكد من أن الـ ID نص
$blockCounts[$blockId] = ($blockCounts[$blockId] ?? 0) + 1;
}
}
}
// ربط العدد بالكتل
$blocksUsage = $allBlocks->map(function($block) use ($blockCounts) {
return [
'id' => $block->id,
'title_ar' => $block->title_ar,
'title_en' => $block->title_en,
'usage_count' => $blockCounts[(string) $block->id] ?? 0,
'block_type' => $block->block_type,
];
})
->sortByDesc('usage_count')
->take(10)
->values();
// ========== 8. آخر 5 مكالمات ==========
$recentCalls = CallScriptUsage::with([
'usedBy:id,uuid,name',
'lead:id,full_name'
])
->where('call_script_id', $script->id)
->latest()
->limit(5)
->get();
return view('Admin.AdminControl.SalesManager.call-scripts.usage-report', compact(
'script',
'usages',
'stats',
'uniqueAgents',
'topAgents',
'agents',
'chartData',
'blocksUsage',
'recentCalls'
));
}
/**
* تحديد مستوى أداء الوكيل
*/
private function getAgentPerformanceLevel($score)
{
if ($score >= 4.5) return 'excellent';
if ($score >= 3.5) return 'good';
if ($score >= 2.5) return 'average';
if ($score >= 1.5) return 'poor';
return 'very-poor';
}
/**
* تحديد لون أداء الوكيل
*/
private function getAgentPerformanceColor($score)
{
if ($score >= 4.5) return 'success';      // أخضر - ممتاز
if ($score >= 3.5) return 'info';         // أزرق - جيد
if ($score >= 2.5) return 'warning';      // أصفر - متوسط
if ($score >= 1.5) return 'orange';       // برتقالي - ضعيف
return 'danger';                          // أحمر - سيء جداً
}
public function edit(CallScript $call_script)
{
\Log::info('=== EDIT PAGE ===');
\Log::info('Script:', [
'id' => $call_script->id,
'title' => $call_script->title_ar,
'blocks_count' => $call_script->blocks->count()
]);
foreach ($call_script->blocks as $block) {
\Log::info('Block:', [
'id' => $block->id,
'title' => $block->title_ar,
'type' => gettype($block->id),
'is_uuid' => preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/', $block->id) ? 'yes' : 'no'
]);
}
$call_script->load([
'blocks' => fn($q) => $q->orderBy('order'),
'courseInstances' => fn($q) => $q->with('course:id,title_ar,title_en')
]);
\Log::info('Edit Script:', [
'id' => $call_script->id,
'title' => $call_script->title_ar,
'blocks_count' => $call_script->blocks->count()
]);
$call_script->load([
'blocks' => fn($q) => $q->orderBy('order'),
'courseInstances' => fn($q) => $q->with('course:id,title_ar,title_en')
]);
$courseInstances = CourseInstance::active()
->with('course:id,title_ar,title_en')
->get();
$linkedInstanceIds = $call_script->courseInstances->pluck('id')->toArray();
$templates = \App\Models\CallScriptTemplate::active()->get();
return view('Admin.AdminControl.SalesManager.call-scripts.edit', compact(
'call_script', 'courseInstances', 'linkedInstanceIds', 'templates'
));
}
public function update(Request $request, $call_script)
{
\Log::info('=== UPDATE REQUEST START ===');
\Log::info('Update Request Received:', [
'script_id' => $call_script,
'title_ar' => $request->title_ar,
'course_instances_count' => count($request->course_instance_ids ?? []),
'blocks_count' => count($request->blocks ?? []),
]);
// ✅ تسجيل بيانات الكتل بالتفصيل
foreach ($request->blocks ?? [] as $index => $block) {
\Log::info('Block ' . $index . ':', [
'id' => $block['id'] ?? 'null',
'title_ar' => $block['title_ar'] ?? 'null',
'is_numeric' => is_numeric($block['id'] ?? ''),
'is_uuid' => preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/', $block['id'] ?? '') ? 'yes' : 'no'
]);
}
$script = CallScript::findOrFail($call_script);
$validator = Validator::make($request->all(), [
'title_ar' => 'required|string|max:255',
'title_en' => 'required|string|max:255',
'description_ar' => 'nullable|string',
'description_en' => 'nullable|string',
'course_instance_ids' => 'required|array|min:1',
'course_instance_ids.*' => 'exists:course_instances,id',
'blocks' => 'required|array|min:1',
'blocks.*.id' => 'nullable|string',  // ✅ تغيير من 'uuid' إلى 'string'
'blocks.*.title_ar' => 'required|string|max:255',
'blocks.*.title_en' => 'required|string|max:255',
'blocks.*.content_ar' => 'required|string',
'blocks.*.content_en' => 'required|string',
'blocks.*.block_type' => 'nullable|string|in:introduction,objection,closing,custom,screening',
], [
'course_instance_ids.required' => __('يرجى اختيار جلسة دورة واحدة على الأقل.'),
'blocks.required' => __('يرجى إضافة عنصر سكريبت واحد على الأقل.'),
]);
if ($validator->fails()) {
\Log::warning('Validation Failed:', $validator->errors()->toArray());
return back()->withErrors($validator)->withInput();
}
try {
\DB::beginTransaction();
// ✅ تحديث البيانات الأساسية
$script->update([
'title_ar' => $request->title_ar,
'title_en' => $request->title_en,
'description_ar' => $request->description_ar,
'description_en' => $request->description_en,
]);
\Log::info('Script Basic Info Updated:', [
'script_id' => $script->id,
'title_ar' => $script->title_ar,
'title_en' => $script->title_en
]);
// ✅ تحديث ربط الجلسات
$validInstanceIds = CourseInstance::whereIn('id', $request->course_instance_ids)
->pluck('id')
->toArray();
if (empty($validInstanceIds)) {
throw new \Exception(__('لم يتم العثور على جلسات دورة صالحة.'));
}
$existingIds = $script->courseInstances()->pluck('id')->toArray();
$toAttach = array_diff($validInstanceIds, $existingIds);
$toDetach = array_diff($existingIds, $validInstanceIds);
if (!empty($toDetach)) {
$script->courseInstances()->detach($toDetach);
\Log::info('Detached Instances:', ['count' => count($toDetach)]);
}
if (!empty($toAttach)) {
$pivotData = [];
foreach ($toAttach as $id) {
$pivotData[$id] = [
'assigned_by' => Auth::guard('admin')->user()->uuid,
'assigned_at' => now()
];
}
$script->courseInstances()->attach($pivotData);
\Log::info('Attached Instances:', ['count' => count($toAttach)]);
}
// ✅ تحديث الكتل - مع معالجة أفضل
$existingBlockIds = [];
$newBlocksData = [];
foreach ($request->blocks as $index => $blockData) {
// ✅ تحقق من أن الـ id صالح (ليس 0 أو فارغ أو رقم)
$blockId = $blockData['id'] ?? null;
\Log::info('Processing Block ' . $index . ':', [
'raw_id' => $blockId,
'is_empty' => empty($blockId),
'is_zero' => $blockId === '0' || $blockId === 0,
'is_numeric' => is_numeric($blockId),
]);
if (!empty($blockId) && $blockId !== '0' && $blockId !== 'null' && $blockId !== 'undefined' && !is_numeric($blockId)) {
// ✅ كتلة موجودة - تحديث
$existingBlockIds[] = $blockId;
$block = \App\Models\CallScriptBlock::where('call_script_id', $script->id)
->where('id', $blockId)
->first();
if ($block) {
$block->update([
'title_ar' => $blockData['title_ar'],
'title_en' => $blockData['title_en'],
'content_ar' => $blockData['content_ar'],
'content_en' => $blockData['content_en'],
'block_type' => $blockData['block_type'] ?? 'custom',
'order' => $index,
]);
\Log::info('✅ Updated existing block:', [
'id' => $block->id,
'title' => $block->title_ar
]);
} else {
\Log::warning('⚠️ Block not found for update:', [
'id' => $blockId,
'script_id' => $script->id
]);
}
} else {
// ✅ كتلة جديدة - إنشاء
$newBlocksData[] = [
'index' => $index,
'data' => $blockData
];
\Log::info('🆕 New block to create:', [
'index' => $index,
'title' => $blockData['title_ar']
]);
}
}
\Log::info('Existing Block IDs to keep:', ['ids' => $existingBlockIds]);
\Log::info('New blocks to create:', ['count' => count($newBlocksData)]);
// ✅ حذف الكتل غير الموجودة في الطلب
$blocksToDelete = $script->blocks()
->whereNotIn('id', $existingBlockIds)
->pluck('id')
->toArray();
if (!empty($blocksToDelete)) {
\Log::info('🗑️ Blocks to delete:', ['ids' => $blocksToDelete]);
\App\Models\CallScriptBlock::whereIn('id', $blocksToDelete)->delete();
} else {
\Log::info('✅ No blocks to delete');
}
// ✅ إنشاء الكتل الجديدة
$created = 0;
foreach ($newBlocksData as $item) {
$blockData = $item['data'];
$index = $item['index'];
if (empty($blockData['title_ar']) || empty($blockData['content_ar'])) {
\Log::warning('⚠️ Skipping invalid block:', ['index' => $index]);
continue;
}
$blockId = (string) \Illuminate\Support\Str::orderedUuid();
\DB::table('call_script_blocks')->insert([
'id' => $blockId,
'call_script_id' => $script->id,
'title_ar' => $blockData['title_ar'],
'title_en' => $blockData['title_en'],
'content_ar' => $blockData['content_ar'],
'content_en' => $blockData['content_en'],
'block_type' => $blockData['block_type'] ?? 'custom',
'order' => $index,
'is_active' => true,
'created_at' => now(),
'updated_at' => now(),
]);
$created++;
\Log::info('✅ Created new block:', [
'id' => $blockId,
'title' => $blockData['title_ar'],
'order' => $index
]);
}
\DB::commit();
\Log::info('=== UPDATE SUCCESSFUL ===', [
'script_id' => $script->id,
'blocks_kept' => count($existingBlockIds),
'blocks_created' => $created,
'blocks_deleted' => count($blocksToDelete),
'instances_attached' => count($toAttach),
'instances_detached' => count($toDetach)
]);
return redirect()->route('sales.manager.call-scripts.index')
->with('success', __('تم تحديث السكريبت بنجاح.'));
} catch (\Exception $e) {
\DB::rollback();
\Log::error('=== UPDATE ERROR ===', [
'message' => $e->getMessage(),
'file' => $e->getFile(),
'line' => $e->getLine(),
'trace' => substr($e->getTraceAsString(), 0, 500)
]);
return back()->with('error', __('حدث خطأ أثناء التحديث: ') . $e->getMessage())
->withInput();
}
}
public function exportUsageReportPDF(CallScript $script)
{
// ========== 1. استعلامات الفلترة ==========
$query = CallScriptUsage::with([
'usedBy:id,uuid,name,avatar,position',
'lead:id,full_name,email,phone',
'courseInstance.course:id,title_ar,title_en'
])
->where('call_script_id', $script->id);
// تطبيق فلتر الوكيل إذا موجود
if (request()->filled('agent')) {
$query->where('used_by', request()->agent);
}
$usages = $query->latest()->paginate(20);
// ========== 2. إحصائيات رئيسية دقيقة ==========
$totalUsages = CallScriptUsage::where('call_script_id', $script->id)->count();
// متوسط المدة - فقط للسجلات التي لديها مدة
$avgDuration = CallScriptUsage::where('call_script_id', $script->id)
->whereNotNull('duration_seconds')
->avg('duration_seconds') ?? 0;
// عدد التحويلات
$conversionCount = CallScriptUsage::where('call_script_id', $script->id)
->where('outcome', 'confirmed')
->count();
// معدل التحويل
$conversionRate = $totalUsages > 0
? round(($conversionCount / $totalUsages) * 100, 2)
: 0;
// متوسط الجودة
$avgQuality = CallScriptUsage::where('call_script_id', $script->id)
->whereNotNull('quality_score')
->avg('quality_score') ?? 0;
// فعالية السكريبت
$avgEffectiveness = CallScriptUsage::where('call_script_id', $script->id)
->whereNotNull('script_effectiveness')
->avg('script_effectiveness') ?? 0;
// متوسط عدد الكتل المستخدمة
$avgBlocksUsed = CallScriptUsage::where('call_script_id', $script->id)
->avg('blocks_used_count') ?? 0;
// نسبة الامتثال للسكريبت
$scriptFollowedCount = CallScriptUsage::where('call_script_id', $script->id)
->where('script_followed', true)
->count();
$scriptFollowedRate = $totalUsages > 0
? round(($scriptFollowedCount / $totalUsages) * 100, 2)
: 0;
// عدد التقييمات
$withEffectiveness = CallScriptUsage::where('call_script_id', $script->id)
->whereNotNull('script_effectiveness')
->count();
$withQualityScore = CallScriptUsage::where('call_script_id', $script->id)
->whereNotNull('quality_score')
->count();
// معدل إكمال التقييمات
$qualityCompletionRate = $totalUsages > 0
? round(($withQualityScore / $totalUsages) * 100, 2)
: 0;
$effectivenessCompletionRate = $totalUsages > 0
? round(($withEffectiveness / $totalUsages) * 100, 2)
: 0;
// حساب النتائج المختلفة
$stats = [
'total_usages' => $totalUsages,
'avg_duration' => round($avgDuration / 60, 2),
'conversion_rate' => $conversionRate,
'avg_quality' => round($avgQuality, 1),
'avg_effectiveness' => round($avgEffectiveness, 1),
'avg_blocks_used' => round($avgBlocksUsed, 1),
'script_followed_count' => $scriptFollowedCount,
'script_followed_rate' => $scriptFollowedRate,
'with_quality_score' => $withQualityScore,
'with_effectiveness' => $withEffectiveness,
'quality_completion_rate' => $qualityCompletionRate,
'effectiveness_completion_rate' => $effectivenessCompletionRate,
'total_enrolled' => $conversionCount,
'total_interested' => CallScriptUsage::where('call_script_id', $script->id)
->where('outcome', 'interested')
->count(),
'total_callback' => CallScriptUsage::where('call_script_id', $script->id)
->where('outcome', 'maybe')
->count(),
'total_rejected' => CallScriptUsage::where('call_script_id', $script->id)
->where('outcome', 'rejected')
->count(),
'total_vip' => CallScriptUsage::where('call_script_id', $script->id)
->where('outcome', 'vip')
->count(),
'total_answered' => CallScriptUsage::where('call_script_id', $script->id)
->where('outcome', 'answer')
->count(),
'total_no_answer' => CallScriptUsage::where('call_script_id', $script->id)
->where('outcome', 'no_answer')
->count(),
];
// ========== 3. وكلاء نشطين ==========
$uniqueAgents = CallScriptUsage::where('call_script_id', $script->id)
->distinct('used_by')
->count('used_by');
// ========== 4. أفضل الوكلاء (معدل دقيق مع حد أدنى) ==========
$topAgents = Admin::select([
'admins.uuid',
'admins.name',
'admins.position',
'admins.avatar',
])
->join('call_script_usages', 'admins.uuid', '=', 'call_script_usages.used_by')
->where('call_script_usages.call_script_id', $script->id)
->whereNotNull('call_script_usages.script_effectiveness')
->selectRaw('COUNT(call_script_usages.id) as usage_count')
->selectRaw('AVG(call_script_usages.script_effectiveness) as avg_effectiveness')
->selectRaw('AVG(call_script_usages.blocks_used_count) as avg_blocks_used')
->selectRaw('SUM(CASE WHEN call_script_usages.script_followed = 1 THEN 1 ELSE 0 END) * 100.0 / COUNT(*) as compliance_rate')
->selectRaw('SUM(CASE WHEN call_script_usages.outcome = "confirmed" THEN 1 ELSE 0 END) as enrolled_count')
->selectRaw('SUM(CASE WHEN call_script_usages.outcome = "confirmed" THEN 1 ELSE 0 END) * 100.0 / COUNT(*) as conversion_rate')
->groupBy('admins.uuid', 'admins.name', 'admins.position', 'admins.avatar')
->havingRaw('COUNT(call_script_usages.id) >= 3')
->orderBy('avg_effectiveness', 'desc')
->limit(5)
->get()
->map(function($agent) {
$agent->effectiveness_percentage = round(($agent->avg_effectiveness / 5) * 100, 1);
$agent->performance_level = $this->getAgentPerformanceLevel($agent->avg_effectiveness);
$agent->performance_color = $this->getAgentPerformanceColor($agent->avg_effectiveness);
return $agent;
});
// ========== 5. وكلاء للـ filter ==========
$agents = Admin::whereIn('uuid', function($query) use ($script) {
$query->select('used_by')
->from('call_script_usages')
->where('call_script_id', $script->id);
})
->get();
// ========== 6. بيانات الرسوم البيانية ==========
$scriptCreationDate = $script->created_at->startOfDay();
$thirtyDaysAgo = now()->subDays(30)->startOfDay();
$chartStartDate = $scriptCreationDate->isAfter($thirtyDaysAgo) ? $scriptCreationDate : $thirtyDaysAgo;
$chartEndDate = now()->endOfDay();
// جلب البيانات الفعلية من قاعدة البيانات
$actualUsageData = CallScriptUsage::where('call_script_id', $script->id)
->whereBetween('used_at', [$chartStartDate, $chartEndDate])
->selectRaw('DATE(used_at) as usage_date, COUNT(*) as usage_count')
->groupBy('usage_date')
->get()
->pluck('usage_count', 'usage_date');
// إنشاء مصفوفة كاملة للتاريخ مع ملء الأصفار
$allDates = [];
$allCounts = [];
$currentDate = clone $chartStartDate;
while ($currentDate->lte($chartEndDate)) {
$dateString = $currentDate->format('Y-m-d');
$allDates[] = $currentDate->format('M d');
$allCounts[] = $actualUsageData->get($dateString, 0);
$currentDate->addDay();
}
// بيانات الرسم البياني
$chartData = [
'dates' => $allDates,
'calls' => $allCounts,
'outcomes' => [
'labels' => [
__('Confirmed'),
__('Interested'),
__('VIP'),
__('Maybe'),
__('Answered'),
__('No Answer'),
__('Rejected')
],
'values' => [
CallScriptUsage::where('call_script_id', $script->id)->where('outcome', 'confirmed')->count(),
CallScriptUsage::where('call_script_id', $script->id)->where('outcome', 'interested')->count(),
CallScriptUsage::where('call_script_id', $script->id)->where('outcome', 'vip')->count(),
CallScriptUsage::where('call_script_id', $script->id)->where('outcome', 'maybe')->count(),
CallScriptUsage::where('call_script_id', $script->id)->where('outcome', 'answer')->count(),
CallScriptUsage::where('call_script_id', $script->id)->where('outcome', 'no_answer')->count(),
CallScriptUsage::where('call_script_id', $script->id)->where('outcome', 'rejected')->count(),
],
'colors' => ['#4CAF50', '#2196F3', '#9C27B0', '#FF9800', '#03A9F4', '#9E9E9E', '#F44336']
],
];
// ========== 7. توزيع الكتل المستخدمة ==========
$allBlocks = CallScriptBlock::where('call_script_id', $script->id)->get();
$usagesWithBlocks = CallScriptUsage::where('call_script_id', $script->id)
->whereNotNull('blocks_used_ids')
->where('blocks_used_ids', '!=', '[]')
->pluck('blocks_used_ids');
$blockCounts = [];
foreach ($usagesWithBlocks as $blocksData) {
// ✅ التحقق من نوع البيانات قبل json_decode
if (is_array($blocksData)) {
$blocksArray = $blocksData;
} elseif (is_string($blocksData)) {
$blocksArray = json_decode($blocksData, true);
} else {
continue;
}
if (is_array($blocksArray)) {
foreach ($blocksArray as $blockId) {
$blockId = (string) $blockId;
$blockCounts[$blockId] = ($blockCounts[$blockId] ?? 0) + 1;
}
}
}
$blocksUsage = $allBlocks->map(function($block) use ($blockCounts) {
return [
'id' => $block->id,
'title_ar' => $block->title_ar,
'title_en' => $block->title_en,
'usage_count' => $blockCounts[(string) $block->id] ?? 0,
'block_type' => $block->block_type,
];
})
->sortByDesc('usage_count')
->take(10)
->values();
// ========== 8. آخر 5 مكالمات ==========
$recentCalls = CallScriptUsage::with([
'usedBy:id,uuid,name',
'lead:id,full_name'
])
->where('call_script_id', $script->id)
->latest()
->limit(5)
->get();
// ========== 9. تصدير الـ PDF ==========
$pdf = \PDF::loadView('Admin.AdminControl.SalesManager.call-scripts.pdf-export', compact(
'script',
'usages',
'stats',
'uniqueAgents',
'topAgents',
'agents',
'chartData',
'blocksUsage',
'recentCalls'
));
$pdf->setPaper('a4', 'landscape');
$pdf->setOption('isHtml5ParserEnabled', true);
$pdf->setOption('isRemoteEnabled', true);
return $pdf->download('call-script-usage-report-' . $script->id . '-' . date('Y-m-d') . '.pdf');
}
/**
* حذف سكريبت
*/
public function destroy($script)
{
$script = CallScript::findOrFail($script);
try {
$script->delete();
return redirect()->route('sales.manager.call-scripts.index')
->with('success', __('تم حذف سكريبت المكالمة ":title" بنجاح.', [
'title' => $script->title
]));
} catch (\Exception $e) {
\Log::error('Error deleting call script', [
'script_id' => $script->id,
'message' => $e->getMessage(),
'file' => $e->getFile(),
'line' => $e->getLine()
]);
return response()->json([
'success' => false,
'message' => __('حدث خطأ أثناء حذف السكريبت. يرجى المحاولة مرة أخرى.')
], 500);
}
}
}