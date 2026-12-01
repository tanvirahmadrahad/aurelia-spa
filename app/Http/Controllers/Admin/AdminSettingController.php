<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\TestMail;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class AdminSettingController extends Controller
{
    /**
     * Display the site settings management page.
     */
    public function index(): View
    {
        $settings = SiteSetting::all()->keyBy('key');

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update site settings across groups.
     */
    public function update(Request $request): RedirectResponse
    {
        $inputs = $request->except(['_token', '_method']);

        $groupMapping = [
            'site_name' => 'general',
            'site_tagline' => 'general',
            'site_phone' => 'contact',
            'site_phone_secondary' => 'contact',
            'site_email' => 'contact',
            'site_address' => 'contact',
            'hours_mon_thu' => 'contact',
            'hours_fri_sun' => 'contact',
            'hero_title' => 'hero',
            'hero_subtitle' => 'hero',
            'about_founder_quote' => 'about',
            'about_founder_story' => 'about',
            'announcement_enabled' => 'announcement',
            'announcement_text' => 'announcement',
            'announcement_link' => 'announcement',
            'announcement_badge' => 'announcement',
            'whatsapp_enabled' => 'social',
            'site_whatsapp' => 'social',
            'social_facebook' => 'social',
            'social_instagram' => 'social',
            'social_tiktok' => 'social',
            'google_maps_url' => 'social',
            'meta_title' => 'seo',
            'meta_description' => 'seo',
            'meta_keywords' => 'seo',
            'mail_enabled' => 'mail',
            'mail_driver' => 'mail',
            'mail_host' => 'mail',
            'mail_port' => 'mail',
            'mail_encryption' => 'mail',
            'mail_username' => 'mail',
            'mail_password' => 'mail',
            'mail_from_address' => 'mail',
            'mail_from_name' => 'mail',
            'admin_alert_email' => 'mail',
        ];

        // Ensure checkboxes are recorded properly
        $inputs['announcement_enabled'] = $request->boolean('announcement_enabled') ? '1' : '0';
        $inputs['whatsapp_enabled'] = $request->boolean('whatsapp_enabled') ? '1' : '0';
        $inputs['mail_enabled'] = $request->boolean('mail_enabled') ? '1' : '0';

        foreach ($inputs as $key => $value) {
            if (array_key_exists($key, $groupMapping)) {
                SiteSetting::set($key, (string) $value, $groupMapping[$key]);
            }
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Site settings updated successfully. Changes are now live across the sanctuary portal.');
    }

    /**
     * Send a diagnostic test email to verify mail delivery.
     */
    public function testEmail(Request $request): RedirectResponse
    {
        $request->validate([
            'test_email' => ['required', 'email'],
        ]);

        $targetEmail = $request->input('test_email');

        try {
            $driver = $request->input('mail_driver', site_setting('mail_driver', 'sendmail'));
            $mailHost = $request->input('mail_host', site_setting('mail_host', 'smtp.hostinger.com'));
            $mailPort = (int) $request->input('mail_port', site_setting('mail_port', '587'));
            $mailEncryption = $request->input('mail_encryption', site_setting('mail_encryption', 'tls'));
            $mailUsername = $request->input('mail_username', site_setting('mail_username', 'no-reply@sumisbeautyworld.com'));
            $mailPassword = $request->input('mail_password', site_setting('mail_password'));
            $mailFromAddress = $request->input('mail_from_address', site_setting('mail_from_address', 'no-reply@sumisbeautyworld.com'));
            $mailFromName = $request->input('mail_from_name', site_setting('mail_from_name', "Sumi's Beauty World"));

            if ($driver === 'sendmail' || empty($mailPassword)) {
                $hsendmail = '/usr/sbin/hsendmail';
                config([
                    'mail.default' => 'sendmail',
                    'mail.mailers.sendmail.path' => file_exists($hsendmail) ? "{$hsendmail} -t -i" : '/usr/sbin/sendmail -bs -i',
                    'mail.from.address' => $mailFromAddress,
                    'mail.from.name' => $mailFromName,
                ]);
            } else {
                config([
                    'mail.default' => 'smtp',
                    'mail.mailers.smtp.host' => $mailHost,
                    'mail.mailers.smtp.port' => $mailPort,
                    'mail.mailers.smtp.encryption' => $mailEncryption === 'none' ? null : $mailEncryption,
                    'mail.mailers.smtp.username' => $mailUsername,
                    'mail.mailers.smtp.password' => $mailPassword,
                    'mail.from.address' => $mailFromAddress,
                    'mail.from.name' => $mailFromName,
                ]);
            }

            Mail::to($targetEmail)->send(new TestMail(
                recipientEmail: $targetEmail,
                sentAt: now()->toDayDateTimeString()
            ));

            return back()->with('success', "Test email successfully dispatched to {$targetEmail} from {$mailFromAddress}! Mail connection is active.");
        } catch (\Throwable $e) {
            return back()->with('error', 'Mail connection failed: '.$e->getMessage());
        }
    }
}
