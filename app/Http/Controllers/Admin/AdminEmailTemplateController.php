<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminBookingAlertMail;
use App\Mail\AdminInquiryAlertMail;
use App\Mail\BookingConfirmationMail;
use App\Mail\BookingStatusUpdatedMail;
use App\Mail\TestMail;
use App\Mail\WelcomeEmail;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Service;
use App\Models\Therapist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class AdminEmailTemplateController extends Controller
{
    /**
     * List of available email templates with paths and metadata.
     *
     * @return array<string, array{title: string, audience: string, trigger: string, file: string, description: string, variables: list<string>}>
     */
    protected function getTemplates(): array
    {
        return [
            'welcome' => [
                'title' => 'New Guest Sanctuary Welcome',
                'audience' => 'Guest / Customer',
                'trigger' => 'Registration / First Visit',
                'file' => 'welcome.blade.php',
                'description' => 'Welcomes newly registered patrons to Sumi\'s Beauty World, highlighting signature rituals and presenting their first-visit privilege coupon code.',
                'variables' => [
                    '{{ $name }}' => 'Guest Full Name',
                    '{{ $email }}' => 'Guest Email Address',
                    '{{ $promoCode }}' => 'Promotional Coupon Code (e.g. SUMI2026)',
                    "{{ route('booking.index') }}" => 'Direct Booking URL',
                    "{{ route('services.index') }}" => 'Services Catalog URL',
                ],
            ],
            'booking-confirmation' => [
                'title' => 'Guest Appointment Confirmation Slip',
                'audience' => 'Guest / Customer',
                'trigger' => 'Online Booking Created',
                'file' => 'booking-confirmation.blade.php',
                'description' => 'Dispatches digital reservation slip with Reference Code, scheduled treatment, specialist, time slot, pricing breakdown, and arrival etiquette.',
                'variables' => [
                    '{{ $booking->reference_code }}' => 'Unique Reference Code (e.g. SBW-2026-X8R4)',
                    '{{ $booking->customer_name }}' => 'Guest Full Name',
                    '{{ $booking->service->title }}' => 'Booked Service / Treatment Name',
                    '{{ $booking->therapist->name }}' => 'Assigned Specialist Name',
                    '{{ $booking->booking_date }}' => 'Appointment Date',
                    '{{ $booking->time_slot }}' => 'Time Slot (e.g. 11:00 AM)',
                    '{{ $booking->total_price }}' => 'Total Payable Amount in BDT',
                    '{{ $booking->discount_amount }}' => 'Discount Savings in BDT',
                    '{{ $booking->aroma_preference }}' => 'Aroma Oil Choice',
                    '{{ $booking->pressure_preference }}' => 'Massage Pressure Preference',
                ],
            ],
            'admin-booking-alert' => [
                'title' => 'Admin New Booking Notification',
                'audience' => 'Salon Front Desk / Owner',
                'trigger' => 'Guest Reserves Online',
                'file' => 'admin-booking-alert.blade.php',
                'description' => 'Real-time alert notifying salon managers of a newly submitted online reservation with contact info and direct admin link.',
                'variables' => [
                    '{{ $booking->reference_code }}' => 'Booking Reference Code',
                    '{{ $booking->customer_name }}' => 'Client Full Name',
                    '{{ $booking->customer_phone }}' => 'Client Mobile Phone',
                    '{{ $booking->customer_email }}' => 'Client Email Address',
                    '{{ $booking->service->title }}' => 'Selected Treatment',
                    '{{ $booking->therapist->name }}' => 'Selected Specialist',
                    '{{ $booking->booking_date }}' => 'Scheduled Date',
                    '{{ $booking->time_slot }}' => 'Scheduled Time Slot',
                    '{{ $booking->total_price }}' => 'Amount Payable',
                    '{{ $booking->special_notes }}' => 'Guest Remarks / Special Requests',
                ],
            ],
            'admin-inquiry-alert' => [
                'title' => 'Admin Guest Inquiry Alert',
                'audience' => 'Salon Front Desk / Owner',
                'trigger' => 'Contact / Bridal Form Submit',
                'file' => 'admin-inquiry-alert.blade.php',
                'description' => 'Instant alert when a client submits an inquiry or bridal consultation request with full message content and phone number.',
                'variables' => [
                    '{{ $inquiry->name }}' => 'Guest Name',
                    '{{ $inquiry->phone }}' => 'Guest Phone Number',
                    '{{ $inquiry->email }}' => 'Guest Email Address',
                    '{{ $inquiry->type }}' => 'Inquiry Category',
                    '{{ $inquiry->subject }}' => 'Subject Line',
                    '{{ $inquiry->message }}' => 'Message Content',
                ],
            ],
            'booking-status-updated' => [
                'title' => 'Appointment Status Update',
                'audience' => 'Guest / Customer',
                'trigger' => 'Status Marked Confirmed / Done',
                'file' => 'booking-status-updated.blade.php',
                'description' => 'Notifies the guest that their booking has been formally confirmed or updated by our front desk concierge.',
                'variables' => [
                    '{{ $booking->reference_code }}' => 'Booking Reference Code',
                    '{{ $booking->customer_name }}' => 'Guest Name',
                    '{{ $booking->status }}' => 'Current Status (Confirmed / Completed)',
                    '{{ $booking->status_note }}' => 'Concierge Status Remarks',
                    '{{ $booking->service->title }}' => 'Treatment Title',
                    '{{ $booking->booking_date }}' => 'Appointment Date',
                    '{{ $booking->time_slot }}' => 'Appointment Time',
                ],
            ],
            'test-mail' => [
                'title' => 'SMTP Diagnostic Verification',
                'audience' => 'Administrator',
                'trigger' => 'Manual Diagnostic Test',
                'file' => 'test-mail.blade.php',
                'description' => 'Validates that SMTP transport credentials, port, and security handshakes are fully operational.',
                'variables' => [
                    '{{ $recipientEmail }}' => 'Recipient Email Address',
                    '{{ $sentAt }}' => 'Dispatched Timestamp',
                ],
            ],
            'master' => [
                'title' => 'Master Layout (Header & Footer)',
                'audience' => 'Global Layout',
                'trigger' => 'Wraps All Emails',
                'file' => 'layouts/master.blade.php',
                'description' => 'The parent luxury responsive email canvas, containing the top gold bar, emerald brand lockup, typography styles, and footer address.',
                'variables' => [
                    '@yield(\'content\')' => 'Child Template Body Slot',
                    '{{ $subject }}' => 'Email Subject Header',
                    '{{ site_setting(\'site_name\') }}' => 'Salon Name',
                    '{{ site_setting(\'site_address\') }}' => 'Salon Physical Address',
                    '{{ site_setting(\'site_phone\') }}' => 'Concierge Phone Number',
                    '{{ site_setting(\'site_email\') }}' => 'Concierge Email',
                ],
            ],
        ];
    }

    /**
     * Display the email template studio catalog.
     */
    public function index(): View
    {
        $templates = $this->getTemplates();

        return view('admin.emails.index', compact('templates'));
    }

    /**
     * Display the code editor and live preview studio for a template.
     */
    public function edit(string $template): View
    {
        $templates = $this->getTemplates();

        if (! array_key_exists($template, $templates)) {
            abort(404, 'Email template not found.');
        }

        $meta = $templates[$template];
        $filePath = resource_path('views/emails/'.$meta['file']);

        if (! File::exists($filePath)) {
            abort(404, 'Template file not found.');
        }

        $codeContent = File::get($filePath);
        $previewUrl = route('admin.email-templates.preview', $template);

        return view('admin.emails.edit', compact('template', 'meta', 'codeContent', 'previewUrl', 'templates'));
    }

    /**
     * Save updated code content for an email template.
     */
    public function update(Request $request, string $template): RedirectResponse
    {
        $templates = $this->getTemplates();

        if (! array_key_exists($template, $templates)) {
            abort(404, 'Email template not found.');
        }

        $validated = $request->validate([
            'code' => ['required', 'string'],
        ]);

        $meta = $templates[$template];
        $filePath = resource_path('views/emails/'.$meta['file']);

        File::put($filePath, $validated['code']);

        // Clear view cache so changes reflect instantly
        try {
            Artisan::call('view:clear');
        } catch (\Throwable) {
        }

        return redirect()->route('admin.email-templates.edit', $template)
            ->with('success', "'{$meta['title']}' code updated successfully. You can inspect the live preview immediately.");
    }

    /**
     * Reset an email template to its pristine default code.
     */
    public function reset(string $template): RedirectResponse
    {
        $templates = $this->getTemplates();

        if (! array_key_exists($template, $templates)) {
            abort(404, 'Email template not found.');
        }

        $meta = $templates[$template];
        $defaultPath = resource_path('views/emails/defaults/'.$meta['file']);
        $filePath = resource_path('views/emails/'.$meta['file']);

        if (File::exists($defaultPath)) {
            File::copy($defaultPath, $filePath);
            try {
                Artisan::call('view:clear');
            } catch (\Throwable) {
            }

            return redirect()->route('admin.email-templates.edit', $template)
                ->with('success', "'{$meta['title']}' has been reset to its pristine default luxury code.");
        }

        return back()->with('error', 'Default backup template not found.');
    }

    /**
     * Render a live preview of any email template with realistic sample data.
     */
    public function preview(string $template): Response|View
    {
        $sampleCategory = new Category(['name' => 'Hair Architecture & Silk Artistry']);
        $sampleService = new Service([
            'name' => 'German Keratin & Mirror Rebonding',
            'title' => 'German Keratin & Mirror Rebonding',
            'duration_minutes' => 180,
            'price' => 8500,
        ]);
        $sampleService->setRelation('category', $sampleCategory);

        $sampleTherapist = new Therapist([
            'name' => 'Arpita Paul',
            'title' => 'Senior Hair Specialist',
        ]);

        $sampleBooking = new Booking([
            'id' => 999,
            'reference_code' => 'SBW-2026-X8R4',
            'customer_name' => 'Farhana Anjum',
            'customer_phone' => '+880 1712 345678',
            'customer_email' => 'farhana.anjum@example.com',
            'booking_date' => date('Y-m-d', strtotime('+2 days')),
            'time_slot' => '11:00 AM',
            'aroma_preference' => 'Wild Lavender & Bergamot',
            'pressure_preference' => 'Medium Relaxation',
            'special_notes' => 'Looking for bridal hair prep for next month.',
            'original_price' => 8500,
            'discount_amount' => 1275,
            'total_price' => 7225,
            'status' => 'confirmed',
            'status_note' => 'Suite 3 sanitized and reserved for Farhana.',
        ]);
        $sampleBooking->setRelation('service', $sampleService);
        $sampleBooking->setRelation('therapist', $sampleTherapist);

        $sampleInquiry = new Inquiry([
            'type' => 'contact',
            'name' => 'Sharmin Akter',
            'phone' => '+880 1819 876543',
            'email' => 'sharmin.akter@example.com',
            'subject' => 'Bridal Package Consultation for December',
            'message' => 'Hello Sumi Rahman, I am getting married on Dec 18 and would love to consult for complete bridal makeup and skin prep for 3 events.',
            'status' => 'new',
        ]);

        return match ($template) {
            'welcome' => response()->view('emails.welcome', [
                'name' => 'Farhana Anjum',
                'email' => 'farhana.anjum@example.com',
                'promoCode' => 'SUMI2026',
            ]),
            'booking-confirmation' => response()->view('emails.booking-confirmation', [
                'booking' => $sampleBooking,
            ]),
            'admin-booking-alert' => response()->view('emails.admin-booking-alert', [
                'booking' => $sampleBooking,
            ]),
            'admin-inquiry-alert' => response()->view('emails.admin-inquiry-alert', [
                'inquiry' => $sampleInquiry,
            ]),
            'booking-status-updated' => response()->view('emails.booking-status-updated', [
                'booking' => $sampleBooking,
            ]),
            'test-mail' => response()->view('emails.test-mail', [
                'recipientEmail' => 'admin@sumisbeautyworld.com',
                'sentAt' => now()->toDayDateTimeString(),
            ]),
            'master' => response()->view('emails.welcome', [
                'name' => 'Valued Sanctuary Guest',
                'email' => 'guest@sumisbeautyworld.com',
                'promoCode' => 'SUMI2026',
            ]),
            default => abort(404, 'Template not found'),
        };
    }

    /**
     * Dispatch a sample template to a designated email.
     */
    public function sendSample(Request $request, string $template): RedirectResponse
    {
        $request->validate([
            'sample_email' => ['required', 'email'],
        ]);

        $target = $request->input('sample_email');

        // Build sample models
        $sampleCategory = new Category(['name' => 'Hair Architecture & Silk Artistry']);
        $sampleService = new Service([
            'name' => 'German Keratin & Mirror Rebonding',
            'title' => 'German Keratin & Mirror Rebonding',
            'duration_minutes' => 180,
            'price' => 8500,
        ]);
        $sampleService->setRelation('category', $sampleCategory);

        $sampleTherapist = new Therapist([
            'name' => 'Arpita Paul',
            'title' => 'Senior Hair Specialist',
        ]);

        $sampleBooking = new Booking([
            'id' => 999,
            'reference_code' => 'SBW-2026-X8R4',
            'customer_name' => 'Farhana Anjum',
            'customer_phone' => '+880 1712 345678',
            'customer_email' => $target,
            'booking_date' => date('Y-m-d', strtotime('+2 days')),
            'time_slot' => '11:00 AM',
            'aroma_preference' => 'Wild Lavender & Bergamot',
            'pressure_preference' => 'Medium Relaxation',
            'special_notes' => 'Sample email preview.',
            'original_price' => 8500,
            'discount_amount' => 1275,
            'total_price' => 7225,
            'status' => 'confirmed',
            'status_note' => 'Suite 3 sanitized and reserved.',
        ]);
        $sampleBooking->setRelation('service', $sampleService);
        $sampleBooking->setRelation('therapist', $sampleTherapist);

        $sampleInquiry = new Inquiry([
            'type' => 'contact',
            'name' => 'Sharmin Akter',
            'phone' => '+880 1819 876543',
            'email' => $target,
            'subject' => 'Bridal Package Consultation for December',
            'message' => 'Hello Sumi Rahman, I am inquiring about complete bridal makeup.',
            'status' => 'new',
        ]);

        try {
            $mailable = match ($template) {
                'welcome' => new WelcomeEmail('Farhana Anjum', $target, 'SUMI2026'),
                'booking-confirmation' => new BookingConfirmationMail($sampleBooking),
                'admin-booking-alert' => new AdminBookingAlertMail($sampleBooking),
                'admin-inquiry-alert' => new AdminInquiryAlertMail($sampleInquiry),
                'booking-status-updated' => new BookingStatusUpdatedMail($sampleBooking),
                'test-mail' => new TestMail($target, now()->toDayDateTimeString()),
                'master' => new WelcomeEmail('Farhana Anjum', $target, 'SUMI2026'),
                default => throw new \InvalidArgumentException('Unknown template'),
            };

            Mail::to($target)->send($mailable);

            return back()->with('success', "Sample template '{$template}' was successfully dispatched to {$target}!");
        } catch (\Throwable $e) {
            return back()->with('error', 'Sample dispatch failed: '.$e->getMessage());
        }
    }
}
