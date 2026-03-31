<?php

namespace App\Http\Controllers\Admin\Accounting\Wallets;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wallet;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class WalletsController extends Controller
{
    /**
     * عرض قائمة المحافظ والبنوك (بدون كاش - بيانات لحظية)
     */
    public function index(Request $request)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('view_wallets')) {
            abort(403, __('Unauthorized access'));
        }

        // ✅ بناء الاستعلام الأساسي
        $query = Wallet::query()
            ->with(['creator:id,uuid,name,email'])
            ->latest('created_at');

        // ✅ فلترة البحث
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name_ar', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('name_en', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('account_number', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('iban', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('wallet_number', 'LIKE', "%{$searchTerm}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN));
        }

        if ($request->filled('currency')) {
            $query->where('currency', strtoupper($request->currency));
        }

        if ($request->filled('is_default')) {
            $query->where('is_default', filter_var($request->is_default, FILTER_VALIDATE_BOOLEAN));
        }

        // ✅ تنفيذ الاستعلام مع الترقيم
        $wallets = $query->paginate($request->per_page ?? 15)->withQueryString();

        // ✅ حساب الإحصائيات مباشرة من قاعدة البيانات (بدون كاش نهائياً)
        // هذا يضمن أن "إجمالي الأرصدة" يظهر محدثاً في نفس لحظة التحويل
        $stats = [
            'total' => Wallet::count(),
            'active' => Wallet::where('is_active', true)->count(),
            'inactive' => Wallet::where('is_active', false)->count(),
            'banks' => Wallet::where('type', 'bank')->count(),
            'wallets' => Wallet::where('type', 'wallet')->count(),
            'total_balance' => Wallet::where('is_active', true)->sum('current_balance'),
        ];

        $types = [
            'bank' => 'حساب بنكي',
            'wallet' => 'محفظة إلكترونية',
            'credit_card' => 'بطاقة ائتمان',
        ];

        $currencies = ['EGP', 'USD', 'EUR', 'SAR', 'AED'];

        return view('Admin.AdminControl.accounting.Wallets.index', compact(
            'wallets', 
            'stats', 
            'types', 
            'currencies',
            'request'
        ));
    }

    /**
     * عرض صفحة إنشاء محفظة جديدة
     */
    public function create()
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('create_wallets')) {
            abort(403, __('Unauthorized access'));
        }

        $types = [
            'bank' => 'حساب بنكي',
            'wallet' => 'محفظة إلكترونية',
            'credit_card' => 'بطاقة ائتمان',
        ];

        $currencies = ['EGP', 'USD', 'EUR', 'SAR', 'AED'];

        return view('Admin.AdminControl.accounting.Wallets.create', compact('types', 'currencies'));
    }

    /**
     * حفظ محفظة جديدة
     */
    public function store(Request $request)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('create_wallets')) {
            abort(403, __('Unauthorized access'));
        }

        $validator = Validator::make($request->all(), [
            'name_ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'type' => 'required|in:bank,wallet,credit_card',
            'account_number' => 'nullable|string|max:100',
            'iban' => 'nullable|string|max:50',
            'branch_name' => 'nullable|string|max:255',
            'wallet_number' => 'nullable|string|max:50',
            'account_holder_name' => 'nullable|string|max:255',
            'currency' => 'required|string|size:3',
            'current_balance' => 'nullable|numeric|min:0',
            'is_default' => 'nullable|boolean',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            if ($request->is_default) {
                Wallet::where('type', $request->type)
                    ->where('is_default', true)
                    ->update(['is_default' => false]);
            }

            $wallet = Wallet::create([
                'id' => Str::uuid()->toString(),
                'name_ar' => $request->name_ar,
                'name_en' => $request->name_en,
                'type' => $request->type,
                'account_number' => $request->account_number,
                'iban' => $request->iban,
                'branch_name' => $request->branch_name,
                'wallet_number' => $request->wallet_number,
                'account_holder_name' => $request->account_holder_name,
                'currency' => strtoupper($request->currency),
                'current_balance' => $request->current_balance ?? 0,
                'is_active' => true,
                'is_default' => $request->is_default ?? false,
                'notes' => $request->notes,
                'created_by' => Auth::guard('admin')->id(),
            ]);

            DB::commit();
            // ✅ لا يوجد كاش لمسحه

            return redirect()->route('accounting.wallets.show', $wallet->id)
                ->with('success', __('Wallet created successfully.'));

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Failed to create wallet', ['error' => $e->getMessage()]);
            return back()->with('error', __('Failed to create wallet: :error', ['error' => $e->getMessage()]))->withInput();
        }
    }

    /**
     * عرض تفاصيل محفظة معينة
     */
    public function show(Wallet $wallet)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('view_wallets')) {
            abort(403, __('Unauthorized access'));
        }

        $wallet->load([
            'creator:id,uuid,name,email',
            'outgoingTransfers' => function($q) {
                $q->latest('transferred_at')->take(10);
            },
            'incomingTransfers' => function($q) {
                $q->latest('transferred_at')->take(10);
            },
        ]);

        $stats = [
            'total_outgoing' => $wallet->outgoingTransfers()->sum('amount'),
            'total_incoming' => $wallet->incomingTransfers()->sum('amount'),
            'outgoing_count' => $wallet->outgoingTransfers()->count(),
            'incoming_count' => $wallet->incomingTransfers()->count(),
            'net_flow' => $wallet->incomingTransfers()->sum('amount') - $wallet->outgoingTransfers()->sum('amount'),
        ];

        return view('Admin.AdminControl.accounting.Wallets.show', compact('wallet', 'stats'));
    }

    /**
     * عرض صفحة تعديل محفظة
     */
    public function edit(Wallet $wallet)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('edit_wallets')) {
            abort(403, __('Unauthorized access'));
        }

        $types = [
            'bank' => 'حساب بنكي',
            'wallet' => 'محفظة إلكترونية',
            'credit_card' => 'بطاقة ائتمان',
        ];

        $currencies = ['EGP', 'USD', 'EUR', 'SAR', 'AED'];

        return view('Admin.AdminControl.accounting.Wallets.edit', compact('wallet', 'types', 'currencies'));
    }

    /**
     * تحديث محفظة موجودة
     */
    public function update(Request $request, Wallet $wallet)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('edit_wallets')) {
            abort(403, __('Unauthorized access'));
        }

        $validator = Validator::make($request->all(), [
            'name_ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'type' => 'required|in:bank,wallet,credit_card',
            'account_number' => 'nullable|string|max:100',
            'iban' => 'nullable|string|max:50',
            'branch_name' => 'nullable|string|max:255',
            'wallet_number' => 'nullable|string|max:50',
            'account_holder_name' => 'nullable|string|max:255',
            'currency' => 'required|string|size:3',
            'current_balance' => 'nullable|numeric|min:0',
            'is_default' => 'nullable|boolean',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $updateData = [
                'name_ar' => $request->name_ar,
                'name_en' => $request->name_en,
                'type' => $request->type,
                'account_number' => $request->account_number,
                'iban' => $request->iban,
                'branch_name' => $request->branch_name,
                'wallet_number' => $request->wallet_number,
                'account_holder_name' => $request->account_holder_name,
                'currency' => strtoupper($request->currency),
                'current_balance' => $request->current_balance ?? $wallet->current_balance,
                'notes' => $request->notes,
                'updated_by' => Auth::guard('admin')->id(),
            ];

            if ($request->has('is_default')) {
                $isDefault = filter_var($request->is_default, FILTER_VALIDATE_BOOLEAN);
                if ($isDefault && $wallet->is_default !== true) {
                    Wallet::where('type', $wallet->type)
                        ->where('id', '!=', $wallet->id)
                        ->where('is_default', true)
                        ->update(['is_default' => false]);
                }
                $updateData['is_default'] = $isDefault;
            }

            $wallet->update($updateData);

            DB::commit();
            // ✅ لا يوجد كاش لمسحه

            return back()->with('success', __('Wallet updated successfully.'));

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Failed to update wallet', ['wallet_id' => $wallet->id, 'error' => $e->getMessage()]);
            return back()->with('error', __('Failed to update wallet: :error', ['error' => $e->getMessage()]))->withInput();
        }
    }

    /**
     * تفعيل/إلغاء تفعيل محفظة
     */
    public function toggleStatus(Wallet $wallet)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('edit_wallets')) {
            abort(403, __('Unauthorized access'));
        }

        DB::beginTransaction();
        try {
            $wallet->update([
                'is_active' => !$wallet->is_active,
                'updated_by' => Auth::guard('admin')->id(),
            ]);

            DB::commit();
            // ✅ لا يوجد كاش لمسحه

            $status = $wallet->is_active ? 'activated' : 'deactivated';
            return back()->with('success', __("Wallet {$status} successfully."));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', __('Failed to toggle wallet status: :error', ['error' => $e->getMessage()]));
        }
    }

    /**
     * حذف محفظة (Soft Delete)
     */
    public function destroy(Wallet $wallet)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('delete_wallets')) {
            abort(403, __('Unauthorized access'));
        }

        if ($wallet->is_default) {
            return back()->with('error', __('Cannot delete the default wallet. Please set another wallet as default first.'));
        }

        if ($wallet->outgoingTransfers()->count() > 0 || $wallet->incomingTransfers()->count() > 0) {
            return back()->with('error', __('Cannot delete wallet with existing transactions.'));
        }

        DB::beginTransaction();
        try {
            $wallet->delete();
            DB::commit();
            // ✅ لا يوجد كاش لمسحه

            return back()->with('success', __('Wallet deleted successfully.'));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', __('Failed to delete wallet: :error', ['error' => $e->getMessage()]));
        }
    }

    /**
     * تصدير قائمة المحافظ إلى Excel
     */
    public function export(Request $request)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('export_wallets')) {
            abort(403, __('Unauthorized access'));
        }

        $query = Wallet::query()->with(['creator']);

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name_ar', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('name_en', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('account_number', 'LIKE', "%{$searchTerm}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN));
        }

        return back()->with('info', __('Export feature is under development. Data filtered: :count records', [
            'count' => $query->count()
        ]));
    }

    /**
     * ✅ تم حذف دالة refreshStats لأنها لم تعد ضرورية بدون كاش
     */

    /**
     * ضبط محفظة كافتراضية
     */
    public function setAsDefault(Wallet $wallet)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('edit_wallets')) {
            abort(403, __('Unauthorized access'));
        }

        DB::beginTransaction();
        try {
            Wallet::where('type', $wallet->type)
                ->where('is_default', true)
                ->update(['is_default' => false]);

            $wallet->update([
                'is_default' => true,
                'updated_by' => Auth::guard('admin')->id(),
            ]);

            DB::commit();
            // ✅ لا يوجد كاش لمسحه

            return back()->with('success', __('Wallet set as default successfully.'));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', __('Failed to set default wallet: :error', ['error' => $e->getMessage()]));
        }
    }
}