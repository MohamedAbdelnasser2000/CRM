<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    // ✅ فقط للـ GET (لما Meta تضغط "Verify and Save")
    public function verify(Request $request)
    {
        $token = $request->query('hub.verify_token');
        $challenge = $request->query('hub.challenge');

        if ($token === 'enskipa_whatsapp_2026') {
            // ⚠️ هذا السطر هو السر: نرجع التحدي كنص عادي
            return response($challenge)->header('Content-Type', 'text/plain');
        }

        return response('Invalid token', 403);
    }

    // ✅ فقط للـ POST (الرسائل الفعلية من واتساب)
    public function handle(Request $request)
    {
        $payload = $request->all();

        Log::info('📩 Webhook received from WhatsApp:', $payload);

        // 🎯 هنا سنُضيف لاحقًا: إنشاء Lead تلقائي

        return response()->json(['status' => 'ok']);
    }
}