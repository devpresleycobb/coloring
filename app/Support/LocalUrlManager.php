<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use InvalidArgumentException;

class LocalUrlManager
{
    /**
     * Build the full local URL configuration from a user supplied app name.
     *
     * @return array<string, string>
     */
    public function buildConfiguration(string $input): array
    {
        $slug = $this->normalizeSlug($input);

        return [
            'slug' => $slug,
            'app_url' => "http://{$slug}.localhost",
            'app_proxy_slug' => $slug,
            'app_proxy_host' => "{$slug}.localhost",
            'mailpit_proxy_host' => "{$slug}.mail.localhost",
            'redis_commander_proxy_host' => "{$slug}.redis.localhost",
            'db_admin_proxy_host' => "{$slug}.sql.localhost",
        ];
    }

    /**
     * Update the URL-related keys in an environment file.
     *
     * @param  array<string, string>  $configuration
     */
    public function updateEnvironmentFile(string $path, array $configuration): void
    {
        $contents = File::exists($path) ? File::get($path) : '';

        foreach ($this->environmentValues($configuration) as $key => $value) {
            $line = "{$key}={$value}";
            $pattern = '/^'.preg_quote($key, '/').'=.*$/m';

            if (preg_match($pattern, $contents) === 1) {
                $contents = (string) preg_replace($pattern, $line, $contents, 1);

                continue;
            }

            $contents = $contents === ''
                ? $line.PHP_EOL
                : rtrim($contents).PHP_EOL.$line.PHP_EOL;
        }

        File::ensureDirectoryExists(dirname($path));
        File::put($path, $contents);
    }

    protected function normalizeSlug(string $input): string
    {
        $value = Str::of($input)
            ->trim()
            ->lower()
            ->replaceStart('http://', '')
            ->replaceStart('https://', '')
            ->before('/')
            ->replaceEnd('.localhost', '')
            ->replaceEnd('.mail', '')
            ->replaceEnd('.redis', '')
            ->replaceEnd('.sql', '')
            ->slug('-')
            ->value();

        if ($value === '') {
            throw new InvalidArgumentException('The local app name must contain at least one letter or number.');
        }

        return $value;
    }

    /**
     * @param  array<string, string>  $configuration
     * @return array<string, string>
     */
    protected function environmentValues(array $configuration): array
    {
        return [
            'APP_URL' => $configuration['app_url'],
            'APP_PROXY_SLUG' => $configuration['app_proxy_slug'],
            'APP_PROXY_HOST' => $configuration['app_proxy_host'],
            'MAILPIT_PROXY_HOST' => $configuration['mailpit_proxy_host'],
            'REDIS_COMMANDER_PROXY_HOST' => $configuration['redis_commander_proxy_host'],
            'DB_ADMIN_PROXY_HOST' => $configuration['db_admin_proxy_host'],
        ];
    }
}
