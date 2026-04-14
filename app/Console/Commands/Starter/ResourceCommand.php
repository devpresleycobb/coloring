<?php

namespace App\Console\Commands\Starter;

use App\Support\ResourceStackScaffolder;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use RuntimeException;

#[Signature('starter:resource
    {name : Resource name like posts or blog-posts}
    {--model= : Model class name to use. Defaults to the singular Studly version of the resource}
    {--force : Overwrite generated page files if they already exist}
    {--no-model : Skip generating the model, migration, and factory when the model is missing}')]
#[Description('Scaffold a CRUD-style resource stack that matches this starter kit')]
class ResourceCommand extends Command
{
    public function handle(ResourceStackScaffolder $scaffolder): int
    {
        try {
            $context = $scaffolder->buildContext(
                $this->argument('name'),
                $this->option('model') ?: null,
            );
        } catch (RuntimeException $exception) {
            $this->components->error($exception->getMessage());

            return self::FAILURE;
        }

        if (! $this->option('no-model') && ! class_exists($context['model_class'])) {
            $this->call('make:model', [
                'name' => $context['model_name'],
                '--migration' => true,
                '--factory' => true,
            ]);
        }

        $this->call('make:controller', [
            'name' => $context['controller_name'],
            '--model' => $context['model_name'],
            '--resource' => true,
            '--requests' => true,
            '--force' => (bool) $this->option('force'),
        ]);

        try {
            $createdFiles = $scaffolder->scaffoldPages(
                base_path(),
                $context,
                (bool) $this->option('force'),
            );
        } catch (RuntimeException $exception) {
            $this->components->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->components->info('Resource stack scaffolded.');
        $this->newLine();
        $this->line('Route snippet:');
        $this->line('use App\\Http\\Controllers\\'.$context['controller_name'].';');
        $this->line("Route::resource('".$context['resource_slug']."', ".$context['controller_name'].'::class);');
        $this->newLine();
        $this->line('Generated page files:');

        foreach ($createdFiles as $file) {
            $this->comment('- '.Str::after($file, base_path().DIRECTORY_SEPARATOR));
        }

        $this->newLine();
        $this->components->twoColumnDetail('Next step', 'Add the resource route, wire real data into the generated pages, then run the route smoke-test skill.');

        return self::SUCCESS;
    }
}
