<?php

namespace App\Http\Controllers\Admin\HR\Attendance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

// ✅ مكتبة الـ QR (اختر واحدة فقط - انظر الملاحظة أسفل الكود)
use SimpleSoftwareIO\QrCode\Facades\QrCode;  // ✅ الخيار الأسهل (مثبت مسبقاً)
// أو استخدم endroid (إذا فضلتها):
// use Endroid\QrCode\Builder\Builder;
// use Endroid\QrCode\Encoding\Encoding;
// use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevel;
// use Endroid\QrCode\RoundBlockSizeMode;

use App\Models\Staff;              // ✅ يجب أن تكون هنا مع باقي الـ use
use App\Models\StaffQrToken;       // ✅ تأكد من وجود هذا السطر أيضاً

class StaffQrController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', StaffQrToken::class);

        $query = StaffQrToken::with('staff')->latest();

        if ($request->filled('staff_id')) {
            $query->where('staff_id', $request->staff_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $tokens = $query->paginate(20);
        $staff = Staff::active()->orderBy('first_name')->get();

        return view('Admin.AdminControl.HR.Attendance.Qr.index', compact('tokens', 'staff'));
    }

    /**
     * توليد QR Code لموظف معين - باستخدام simplesoftwareio (الأسهل)
     */
    public function generate(Staff $staff): void
    {
        if (!$staff->employee_number) return;

        try {
            $qrDir = storage_path('app/public/qr_codes/staff');
            if (!is_dir($qrDir)) {
                mkdir($qrDir, 0755, true);
            }

            $fileName = $staff->employee_number . '.png';
            $fullPath = $qrDir . '/' . $fileName;
            
            // ✅ توليد وحفظ مباشر باستخدام simplesoftwareio
            QrCode::format('png')
                ->size(300)
                ->margin(10)
                ->errorCorrection('H')
                ->generate($staff->employee_number, $fullPath);

        } catch (\Exception $e) {
            Log::warning('Failed to generate QR for staff: ' . $staff->id, [
                'error' => $e->getMessage()
            ]);
        }
    }

    public function revoke(string $tokenId)
    {
        $this->authorize('delete', StaffQrToken::class);

        $token = StaffQrToken::findOrFail($tokenId);
        $token->update(['is_active' => false]);

        // حذف صورة الـ QR
        $qrPath = 'qr_codes/staff/' . $token->staff->employee_number . '.png';
        if (Storage::disk('public')->exists($qrPath)) {
            Storage::disk('public')->delete($qrPath);
        }

        return back()->with('success', __('HR.QrRevokedSuccessfully'));
    }

    /**
     * توليد صورة QR وحفظها - باستخدام endroid (إذا فضلتها)
     * ⚠️ استخدم هذه الدالة فقط إذا اخترت مكتبة endroid في الـ use statements
     */
    private function generateQrImageWithEndroid(StaffQrToken $token): string
    {
        $qrDir = storage_path('app/public/qr_codes/staff');
        if (!is_dir($qrDir)) {
            mkdir($qrDir, 0755, true);
        }

        $fileName = $token->staff->employee_number . '.png';
        $filePath = 'qr_codes/staff/' . $fileName;

        // ✅ كود endroid/qr-code:^4.8
        $result = Builder::create()
            ->data($token->token)
            ->encoding(new Encoding('UTF-8'))
            ->errorCorrectionLevel(new ErrorCorrectionLevel('High'))
            ->size(300)
            ->margin(10)
            ->roundBlockSizeMode(RoundBlockSizeMode::Margin)
            ->build();

        Storage::disk('public')->put($filePath, $result->getString());

        return $filePath;
    }
}