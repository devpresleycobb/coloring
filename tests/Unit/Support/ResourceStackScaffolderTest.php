<?php

use App\Support\ResourceStackScaffolder;
use Illuminate\Filesystem\Filesystem;

beforeEach(function () {
    $this->temporaryPath = sys_get_temp_dir().'/laravel-starter-kit-resource-stack-'.bin2hex(random_bytes(6));

    (new Filesystem)->ensureDirectoryExists($this->temporaryPath);
});

afterEach(function () {
    (new Filesystem)->deleteDirectory($this->temporaryPath);
});

test('it builds a resource context from a plural resource name', function () {
    $context = new ResourceStackScaffolder(new Filesystem)->buildContext('blog-posts');

    expect($context)
        ->controller_name->toBe('BlogPostController')
        ->model_name->toBe('BlogPost')
        ->resource_slug->toBe('blog-posts')
        ->page_directory->toBe('resources/js/pages/blog-posts');
});

test('it scaffolds the expected page files', function () {
    $filesystem = new Filesystem;
    $scaffolder = new ResourceStackScaffolder($filesystem);
    $context = $scaffolder->buildContext('projects');

    $createdFiles = $scaffolder->scaffoldPages($this->temporaryPath, $context);

    expect($createdFiles)->toHaveCount(5);
    expect($filesystem->exists($this->temporaryPath.'/resources/js/pages/projects/index.tsx'))->toBeTrue();
    expect($filesystem->exists($this->temporaryPath.'/resources/js/pages/projects/components/form.tsx'))->toBeTrue();
    expect($filesystem->get($this->temporaryPath.'/resources/js/pages/projects/index.tsx'))
        ->toContain('title="Projects"')
        ->toContain('href="/projects/create"');
});
