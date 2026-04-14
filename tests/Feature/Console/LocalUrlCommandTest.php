<?php

use Illuminate\Support\Facades\File;

beforeEach(function () {
    $this->temporaryPath = sys_get_temp_dir().'/laravel-starter-kit-local-url-'.bin2hex(random_bytes(6));

    File::ensureDirectoryExists($this->temporaryPath);
});

afterEach(function () {
    File::deleteDirectory($this->temporaryPath);
});

test('it rewrites local url values from one app name', function () {
    $environmentFile = $this->temporaryPath.'/.env';

    File::put($environmentFile, implode(PHP_EOL, [
        'APP_NAME=Laravel',
        'APP_URL=http://localhost',
        'APP_PROXY_SLUG=',
        'APP_PROXY_HOST=',
        'MAILPIT_PROXY_HOST=',
        'REDIS_COMMANDER_PROXY_HOST=',
        'DB_ADMIN_PROXY_HOST=',
    ]).PHP_EOL);

    $this->artisan('local:url', [
        'name' => 'https://Mission Control.localhost/',
        '--env-file' => $environmentFile,
        '--no-config-clear' => true,
    ])->assertExitCode(0);

    expect(File::get($environmentFile))
        ->toContain('APP_URL=http://mission-control.localhost')
        ->toContain('APP_PROXY_SLUG=mission-control')
        ->toContain('APP_PROXY_HOST=mission-control.localhost')
        ->toContain('MAILPIT_PROXY_HOST=mission-control.mail.localhost')
        ->toContain('REDIS_COMMANDER_PROXY_HOST=mission-control.redis.localhost')
        ->toContain('DB_ADMIN_PROXY_HOST=mission-control.sql.localhost');
});

test('it rejects empty local app names after normalization', function () {
    $environmentFile = $this->temporaryPath.'/.env';

    File::put($environmentFile, 'APP_NAME=Laravel'.PHP_EOL);

    $this->artisan('local:url', [
        'name' => '!!!',
        '--env-file' => $environmentFile,
        '--no-config-clear' => true,
    ])->assertExitCode(1);
});
