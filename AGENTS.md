# AGENTS.md

This repository follows a CRUDY-by-design approach for Laravel application code.

## Controller Rules

- Controllers must be resource controllers.
- Controller methods must be limited to Laravel's resource actions: `index`, `create`, `store`, `show`, `edit`, `update`, and `destroy`.
- Controllers should stay thin and primarily coordinate HTTP concerns.
- Controller methods should generally pass validated data into dedicated classes, return responses, or persist straightforward changes.
- Avoid heavy business logic, branching workflows, data shaping, or complex queries inside controllers.
- Move business logic into dedicated action, service, query, or domain classes.
- Handle validation outside controllers, preferably with Form Request classes or other dedicated validators.
- Do not add custom controller methods such as `archive`, `restore`, `toggle`, `search`, or other ad hoc actions.
- If a feature does not fit cleanly into a resource action, model it as a separate resource instead of adding a custom controller method.

## Route Rules

- Define application routes with `Route::resource(...)`.
- When a resource only needs some actions, use `->only([...])` or `->except([...])` instead of custom route definitions.
- Prefer nested resources when modeling child records.
- Do not add ad hoc CRUD-style routes with `Route::get`, `Route::post`, `Route::put`, `Route::patch`, or `Route::delete` when the behavior belongs to a resource.

## Frontend Structure Rules

- Inertia page files must mirror the resource routes they serve.
- For a resource such as `Route::resource('users', UserController::class)`, the page files should live under `resources/js/pages/users/`.
- Match resource actions to page filenames when a page is needed, such as `resources/js/pages/users/index.tsx`, `create.tsx`, `show.tsx`, and `edit.tsx`.
- Follow the project's existing TypeScript convention and use `.tsx` files for pages and React components unless the codebase is explicitly changed away from TypeScript.
- If a route is nested, mirror that nesting in the page directory structure when practical.
- Custom components that only support a single page or resource should be scoped to that page area, for example `resources/js/pages/users/components/form.tsx`.
- Only place components in `resources/js/components/` when they are truly shared across multiple pages or are part of the global UI layer, such as shadcn components or other application-wide building blocks.
- If a component is only shared by create and edit screens for the same resource, keep it inside that resource's page directory instead of promoting it to the global components directory.

## UI Composition Rules

- Page files should primarily compose components, not hand-roll large amounts of custom HTML.
- Keep page files thin. They should assemble page sections, resource-specific components, and shared UI components rather than contain the bulk of the markup themselves.
- Prefer shadcn/ui components first when building page UI.
- Before creating a custom UI primitive, check whether an equivalent shadcn component already exists.
- If a needed shadcn component is not yet installed in the project, install it instead of recreating it from scratch.
- Use custom components only when shadcn does not provide a good fit or when the feature is specific to this application's domain.
- Custom, non-global components should stay scoped to the page or resource they support.

## Theme Rules

- Never use custom one-off colors directly in pages, components, or inline styles.
- Do not introduce raw color literals such as hex, `rgb()`, `hsl()`, or `oklch()` values in application UI code outside the theme files.
- If a specific color is needed, add it to the theme first and then consume it through semantic theme tokens or mapped utility classes.
- Prefer semantic color names and existing design tokens over feature-specific color naming.

## Smoke Test Rules

- After building or changing a feature, run the repo-local `playwright-route-smoke-test` skill.
- Use the skill at `.codex/skills/playwright-route-smoke-test/SKILL.md`.
- Use Playwright CLI, not the Playwright MCP server, for that smoke test.
- The default smoke-test user is defined in `database/seeders/DatabaseSeeder.php`.
- Use `test@example.com` with password `password` for authenticated smoke checks unless the user tells you otherwise.

## Agent Behavior

- Default to resource controllers and resource routes for all new application features.
- Default to Form Request classes for validation instead of inline controller validation.
- Default to dedicated action or service classes when a controller starts accumulating business logic.
- Default to page directories that mirror the route resource name.
- Default to page-local components before creating new global shared components.
- Default to shadcn/ui components before writing custom UI.
- Default to theme tokens instead of raw color values.
- If a requested change appears to require a non-resource controller method or a non-resource route, stop and ask for approval before implementing it.
