<?php

namespace App\Services\Mail;

use App\Models\Platform\Setting;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Throwable;

class MailSettingsManager
{
    public const SETTING_KEY = 'mail.configuration';

    /** @return array<string, mixed> */
    public function formState(): array
    {
        $settings = $this->settings();

        return [
            'enabled' => (bool) ($settings['enabled'] ?? false),
            'host' => (string) ($settings['host'] ?? ''),
            'port' => (int) ($settings['port'] ?? 587),
            'encryption' => (string) ($settings['encryption'] ?? 'starttls'),
            'username' => (string) ($settings['username'] ?? ''),
            'smtp_password' => '',
            'smtp_password_configured' => filled($settings['smtp_password'] ?? null),
            'from_address' => (string) ($settings['from_address'] ?? config('mail.from.address', '')),
            'from_name' => (string) ($settings['from_name'] ?? config('mail.from.name', config('app.name'))),
            'support_address' => (string) ($settings['support_address'] ?? $this->defaultSupportAddress() ?? ''),
        ];
    }

    /** @param array<string, mixed> $input */
    public function save(array $input): void
    {
        $settings = $this->settings();
        $password = filled($input['smtp_password'] ?? null)
            ? Crypt::encryptString((string) $input['smtp_password'])
            : ($settings['smtp_password'] ?? null);

        Setting::query()->updateOrCreate(
            ['key' => self::SETTING_KEY],
            ['value' => [
                'enabled' => (bool) ($input['enabled'] ?? false),
                'host' => trim((string) ($input['host'] ?? '')),
                'port' => (int) ($input['port'] ?? 587),
                'encryption' => (string) ($input['encryption'] ?? 'starttls'),
                'username' => trim((string) ($input['username'] ?? '')),
                'smtp_password' => $password,
                'from_address' => trim((string) ($input['from_address'] ?? '')),
                'from_name' => trim((string) ($input['from_name'] ?? '')),
                'support_address' => trim((string) ($input['support_address'] ?? '')),
            ]],
        );

        $this->apply();
    }

    public function isConfigured(): bool
    {
        $settings = $this->settings();

        if ($settings === []) {
            return ! in_array(config('mail.default'), ['log', 'array'], true)
                && filter_var(config('mail.from.address'), FILTER_VALIDATE_EMAIL) !== false
                && $this->defaultSupportAddress() !== null;
        }

        return (bool) ($settings['enabled'] ?? false)
            && filled($settings['host'] ?? null)
            && (blank($settings['username'] ?? null) || filled($settings['smtp_password'] ?? null))
            && filter_var($settings['from_address'] ?? null, FILTER_VALIDATE_EMAIL) !== false
            && filter_var($settings['support_address'] ?? null, FILTER_VALIDATE_EMAIL) !== false;
    }

    public function supportAddress(): ?string
    {
        $address = $this->settings()['support_address'] ?? $this->defaultSupportAddress();

        return filter_var($address, FILTER_VALIDATE_EMAIL) !== false ? $address : null;
    }

    public function apply(): void
    {
        try {
            if (! Schema::hasTable('settings')) {
                return;
            }

            $settings = $this->settings();
        } catch (Throwable) {
            return;
        }

        if (! ($settings['enabled'] ?? false)) {
            return;
        }

        $scheme = match ($settings['encryption'] ?? 'starttls') {
            'ssl' => 'smtps',
            'none' => 'smtp',
            default => null,
        };

        try {
            $password = filled($settings['smtp_password'] ?? null)
                ? Crypt::decryptString((string) $settings['smtp_password'])
                : null;
        } catch (Throwable) {
            $password = null;
        }

        Config::set('mail.mailers.ordigame', [
            'transport' => 'smtp',
            'scheme' => $scheme,
            'url' => null,
            'host' => $settings['host'] ?? '127.0.0.1',
            'port' => (int) ($settings['port'] ?? 587),
            'username' => filled($settings['username'] ?? null) ? $settings['username'] : null,
            'password' => $password,
            'timeout' => 15,
            'local_domain' => parse_url((string) config('app.url'), PHP_URL_HOST),
        ]);
        Config::set('mail.default', 'ordigame');
        Config::set('mail.from.address', $settings['from_address'] ?? config('mail.from.address'));
        Config::set('mail.from.name', $settings['from_name'] ?? config('mail.from.name'));
        Config::set('mail.reply_to.address', $settings['support_address'] ?? null);
        Config::set('mail.reply_to.name', $settings['from_name'] ?? config('app.name'));
        Mail::purge('ordigame');
    }

    /** @return array<string, mixed> */
    private function settings(): array
    {
        if (! Schema::hasTable('settings')) {
            return [];
        }

        $value = Setting::query()->where('key', self::SETTING_KEY)->value('value');

        if (is_string($value)) {
            $value = json_decode($value, true);
        }

        return is_array($value) ? $value : [];
    }

    private function defaultSupportAddress(): ?string
    {
        $address = config('app.support_email') ?: config('app.admin.email');

        return filter_var($address, FILTER_VALIDATE_EMAIL) !== false ? $address : null;
    }
}
