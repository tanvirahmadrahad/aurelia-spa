<?php

namespace App\Http\Controllers;

use App\Mail\AdminInquiryAlertMail;
use App\Models\Inquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class InquiryController extends Controller
{
    /**
     * Store a guest inquiry or gift voucher inquiry.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'type' => ['nullable', 'string', 'in:contact,gift_voucher,membership'],
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'min:10', 'max:25'],
            'email' => ['nullable', 'email', 'max:100'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'name.required' => 'Please enter your name.',
            'phone.required' => 'Please provide your phone number.',
            'message.required' => 'Please enter your message or request.',
        ]);

        $inquiry = Inquiry::create([
            'type' => $validated['type'] ?? 'contact',
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'subject' => $validated['subject'] ?? null,
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        // Send alert to admin if mail is enabled
        try {
            if (site_setting('mail_enabled', '0') === '1') {
                $adminEmail = site_setting('admin_alert_email', site_setting('site_email'));
                if (! empty($adminEmail)) {
                    Mail::to($adminEmail)
                        ->send(new AdminInquiryAlertMail($inquiry));
                }
            }
        } catch (\Throwable) {
            // Fail-safe
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'inquiry' => $inquiry,
                'message' => 'Your inquiry has been submitted successfully. Our wellness team will contact you shortly.',
            ]);
        }

        return back()->with('success', 'Your inquiry has been submitted successfully! Our wellness concierge will contact you shortly.');

    }
}
