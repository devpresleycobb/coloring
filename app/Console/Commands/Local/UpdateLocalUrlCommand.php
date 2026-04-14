<?php

namespace App\Console\Commands\Local;

use App\Support\LocalUrlManager;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use InvalidArgumentException;

#[Signature('local:url
    {name : Base app name or host, for example laravel or laravel.localhost}
    {--example : Also update .env.example}
    {--env-file=.env : Environment file path relative to the project root}
    {--no-config-clear : Skip config:clear after rewriting the URLs}')]
#[Description('Update local proxy URLs from a single app name')]
class UpdateLocalUrlCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(LocalUrlManager $localUrlManager): int
    {
        try {
            $configuration = $localUrlManager->buildConfiguration($this->argument('name'));
        } catch (InvalidArgumentException $exception) {
            $this->components->error($exception->getMessage());

            return self::FAILURE;
        }

        $environmentFile = $this->resolvePath($this->option('env-file'));
        $localUrlManager->updateEnvironmentFile($environmentFile, $configuration);

        if ($this->option('example')) {
            $localUrlManager->updateEnvironmentFile(base_path('.env.example'), $configuration);
        }

        if (! $this->option('no-config-clear')) {
            $this->callSilently('config:clear');
        }

        $this->components->info('Updated local URLs for this project.');
        $this->newLine();
        $this->line('App:   <fg=green>http://'.$configuration['app_proxy_host'].'</>');
        $this->line('Mail:  <fg=green>http://'.$configuration['mailpit_proxy_host'].'</>');
        $this->line('Redis: <fg=green>http://'.$configuration['redis_commander_proxy_host'].'</>');
        $this->line('SQL:   <fg=green>http://'.$configuration['db_admin_proxy_host'].'</>');
        $this->newLine();
        $this->comment('Updated '.Str::after($environmentFile, base_path().DIRECTORY_SEPARATOR));

        if ($this->option('example')) {
            $this->comment('Updated .env.example');
        }

        $this->newLine();
        $this->components->twoColumnDetail('Next step', 'Run ./bin/local-up.sh so Docker recreates the containers with the updated proxy labels.');

        return self::SUCCESS;
    }

    protected function resolvePath(string $path): string
    {
        if (Str::startsWith($path, [DIRECTORY_SEPARATOR, './', '../'])) {
            return str_starts_with($path, DIRECTORY_SEPARATOR)
                ? $path
                : base_path($path);
        }

        return base_path($path);
    }
}
