<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (file_exists(app_path('helpers.php'))) {
            require_once app_path('helpers.php');
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('app.env') === 'production' || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')) {
            URL::forceScheme('https');
        }

        if (config('database.default') === 'sqlite') {
            $dbPath = config('database.connections.sqlite.database');
            if ($dbPath === '/tmp/database.sqlite' && ! file_exists('/tmp/database.sqlite') && file_exists(database_path('seed.db'))) {
                copy(database_path('seed.db'), '/tmp/database.sqlite');
                chmod('/tmp/database.sqlite', 0666);
            }
        }

        Blade::directive('setting', function ($expression) {
            return "<?php echo e(site_setting({$expression})); ?>";
        });

        // Dynamically configure mailer from SiteSetting if configured
        try {
            if (site_setting('mail_enabled', '0') === '1') {
                $driver = site_setting('mail_driver', 'sendmail');
                $mailFromAddress = site_setting('mail_from_address', 'no-reply@sumisbeautyworld.com');
                $mailFromName = site_setting('mail_from_name', site_setting('site_name', "Sumi's Beauty World"));

                if ($driver === 'sendmail' || empty(site_setting('mail_password'))) {
                    config([
                        'mail.default' => 'sendmail',
                        'mail.mailers.sendmail.path' => file_exists('/usr/sbin/hsendmail') ? '/usr/sbin/hsendmail -t -i' : '/usr/sbin/sendmail -bs -i',
                        'mail.from.address' => $mailFromAddress,
                        'mail.from.name' => $mailFromName,
                    ]);
                } elseif (! empty(site_setting('mail_host'))) {
                    config([
                        'mail.default' => 'smtp',
                        'mail.mailers.smtp.host' => site_setting('mail_host', 'smtp.hostinger.com'),
                        'mail.mailers.smtp.port' => (int) site_setting('mail_port', '587'),
                        'mail.mailers.smtp.encryption' => site_setting('mail_encryption', 'tls') === 'none' ? null : site_setting('mail_encryption', 'tls'),
                        'mail.mailers.smtp.username' => site_setting('mail_username', 'no-reply@sumisbeautyworld.com'),
                        'mail.mailers.smtp.password' => site_setting('mail_password'),
                        'mail.from.address' => $mailFromAddress,
                        'mail.from.name' => $mailFromName,
                    ]);
                }
            }
        } catch (\Throwable) {
            // Graceful fallback during migration or boot
        }
    }
}
