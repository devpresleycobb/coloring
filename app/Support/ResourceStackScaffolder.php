<?php

namespace App\Support;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;
use RuntimeException;

class ResourceStackScaffolder
{
    public function __construct(protected Filesystem $files) {}

    /**
     * Build the file and class naming context for a new resource stack.
     *
     * @return array<string, string>
     */
    public function buildContext(string $name, ?string $model = null): array
    {
        $resourceSlug = Str::of($name)
            ->trim()
            ->replace('_', '-')
            ->slug('-')
            ->value();

        if ($resourceSlug === '') {
            throw new RuntimeException('The resource name must contain at least one letter or number.');
        }

        $resourceSlug = Str::plural($resourceSlug);
        $modelName = $model !== null && $model !== ''
            ? Str::studly(Str::singular($model))
            : Str::studly(Str::singular($resourceSlug));

        $resourceHeadline = Str::headline(Str::replace('-', ' ', $resourceSlug));
        $resourceSingularHeadline = Str::headline(Str::singular(Str::replace('-', ' ', $resourceSlug)));
        $resourceVariable = Str::camel($modelName);

        return [
            'controller_name' => "{$modelName}Controller",
            'model_name' => $modelName,
            'model_class' => "App\\Models\\{$modelName}",
            'resource_slug' => $resourceSlug,
            'resource_headline' => $resourceHeadline,
            'resource_singular_headline' => $resourceSingularHeadline,
            'resource_variable' => $resourceVariable,
            'page_directory' => "resources/js/pages/{$resourceSlug}",
        ];
    }

    /**
     * Create the standard Inertia page files for a resource.
     *
     * @param  array<string, string>  $context
     * @return list<string>
     */
    public function scaffoldPages(string $rootPath, array $context, bool $force = false): array
    {
        $files = [
            $context['page_directory'].'/index.tsx' => $this->indexTemplate($context),
            $context['page_directory'].'/create.tsx' => $this->createTemplate($context),
            $context['page_directory'].'/edit.tsx' => $this->editTemplate($context),
            $context['page_directory'].'/show.tsx' => $this->showTemplate($context),
            $context['page_directory'].'/components/form.tsx' => $this->formTemplate($context),
        ];

        $createdFiles = [];

        foreach ($files as $relativePath => $contents) {
            $fullPath = rtrim($rootPath, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.$relativePath;

            if ($this->files->exists($fullPath) && ! $force) {
                throw new RuntimeException("Refusing to overwrite existing file [{$relativePath}]. Re-run with --force to replace starter page stubs.");
            }

            $this->files->ensureDirectoryExists(dirname($fullPath));
            $this->files->put($fullPath, $contents);

            $createdFiles[] = $fullPath;
        }

        return $createdFiles;
    }

    /**
     * @param  array<string, string>  $context
     */
    protected function indexTemplate(array $context): string
    {
        return <<<TSX
import { Head, Link } from '@inertiajs/react';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: '{$context['resource_headline']}',
        href: '/{$context['resource_slug']}',
    },
];

export default function {$context['model_name']}Index() {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="{$context['resource_headline']}" />

            <div className="space-y-6 p-4">
                <div className="flex items-start justify-between gap-4">
                    <Heading
                        title="{$context['resource_headline']}"
                        description="Manage {$context['resource_headline']} using the starter's CRUD resource structure."
                    />

                    <Button asChild>
                        <Link href="/{$context['resource_slug']}/create">Create {$context['resource_singular_headline']}</Link>
                    </Button>
                </div>

                <Card>
                    <CardHeader>
                        <CardTitle>{$context['resource_headline']} index</CardTitle>
                        <CardDescription>
                            Replace this placeholder with your table, cards, filters, and pagination.
                        </CardDescription>
                    </CardHeader>
                    <CardContent className="text-sm text-muted-foreground">
                        Start by loading a collection of {$context['resource_headline']} and mapping it into page-level components.
                    </CardContent>
                </Card>
            </div>
        </AppLayout>
    );
}
TSX;
    }

    /**
     * @param  array<string, string>  $context
     */
    protected function createTemplate(array $context): string
    {
        return <<<TSX
import { Head } from '@inertiajs/react';
import Heading from '@/components/heading';
import AppLayout from '@/layouts/app-layout';
import ResourceForm from './components/form';
import type { BreadcrumbItem } from '@/types';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: '{$context['resource_headline']}',
        href: '/{$context['resource_slug']}',
    },
    {
        title: 'Create',
        href: '/{$context['resource_slug']}/create',
    },
];

export default function Create{$context['model_name']}() {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Create {$context['resource_singular_headline']}" />

            <div className="space-y-6 p-4">
                <Heading
                    title="Create {$context['resource_singular_headline']}"
                    description="Keep the page thin and let the page-local form component handle the shared resource UI."
                />

                <ResourceForm
                    title="Create {$context['resource_singular_headline']}"
                    description="Swap this placeholder for your real create form."
                    submitLabel="Create {$context['resource_singular_headline']}"
                />
            </div>
        </AppLayout>
    );
}
TSX;
    }

    /**
     * @param  array<string, string>  $context
     */
    protected function editTemplate(array $context): string
    {
        return <<<TSX
import { Head } from '@inertiajs/react';
import Heading from '@/components/heading';
import AppLayout from '@/layouts/app-layout';
import ResourceForm from './components/form';
import type { BreadcrumbItem } from '@/types';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: '{$context['resource_headline']}',
        href: '/{$context['resource_slug']}',
    },
    {
        title: 'Edit',
        href: '/{$context['resource_slug']}',
    },
];

export default function Edit{$context['model_name']}() {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Edit {$context['resource_singular_headline']}" />

            <div className="space-y-6 p-4">
                <Heading
                    title="Edit {$context['resource_singular_headline']}"
                    description="Reuse the page-local form component for shared create and edit UI."
                />

                <ResourceForm
                    title="Edit {$context['resource_singular_headline']}"
                    description="Replace this placeholder with the real edit experience for {$context['resource_singular_headline']}."
                    submitLabel="Save {$context['resource_singular_headline']}"
                />
            </div>
        </AppLayout>
    );
}
TSX;
    }

    /**
     * @param  array<string, string>  $context
     */
    protected function showTemplate(array $context): string
    {
        return <<<TSX
import { Head } from '@inertiajs/react';
import Heading from '@/components/heading';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: '{$context['resource_headline']}',
        href: '/{$context['resource_slug']}',
    },
    {
        title: '{$context['resource_singular_headline']}',
        href: '/{$context['resource_slug']}',
    },
];

export default function Show{$context['model_name']}() {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="{$context['resource_singular_headline']}" />

            <div className="space-y-6 p-4">
                <Heading
                    title="{$context['resource_singular_headline']}"
                    description="Use this page for the focused read-only view of a single {$context['resource_variable']}."
                />

                <Card>
                    <CardHeader>
                        <CardTitle>{$context['resource_singular_headline']} details</CardTitle>
                        <CardDescription>
                            Replace this card with the domain-specific components that matter for the show screen.
                        </CardDescription>
                    </CardHeader>
                    <CardContent className="text-sm text-muted-foreground">
                        Keep resource-specific UI scoped under `{$context['page_directory']}/components`.
                    </CardContent>
                </Card>
            </div>
        </AppLayout>
    );
}
TSX;
    }

    /**
     * @param  array<string, string>  $context
     */
    protected function formTemplate(array $context): string
    {
        return <<<TSX
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type ResourceFormProps = {
    title: string;
    description: string;
    submitLabel: string;
};

export default function ResourceForm({
    title,
    description,
    submitLabel,
}: ResourceFormProps) {
    return (
        <Card>
            <CardHeader>
                <CardTitle>{title}</CardTitle>
                <CardDescription>{description}</CardDescription>
            </CardHeader>
            <CardContent className="space-y-4">
                <div className="grid gap-2">
                    <Label htmlFor="name">Name</Label>
                    <Input id="name" name="name" placeholder="{$context['resource_singular_headline']} name" />
                </div>
            </CardContent>
            <CardFooter>
                <Button type="button">{submitLabel}</Button>
            </CardFooter>
        </Card>
    );
}
TSX;
    }
}
