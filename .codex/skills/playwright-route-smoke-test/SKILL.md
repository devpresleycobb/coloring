---
name: "playwright-route-smoke-test"
description: "Use after building or changing a feature to smoke test the affected Laravel routes with Playwright CLI. Catch page-load failures, missing routes, broken links, failed requests, JavaScript runtime errors, and setup issues like unapplied migrations without doing a full end-to-end test."
---

# Playwright Route Smoke Test

Use this skill after feature work, route changes, navigation updates, or shared layout changes.
The goal is fast confidence on the affected pages, not exhaustive end-to-end coverage.

## Required tool check

This skill must use Playwright CLI workflows, not the Playwright MCP server.

Preferred invocation on this machine:

```bash
export CODEX_HOME="${CODEX_HOME:-$HOME/.codex}"
export PWCLI_BIN="$CODEX_HOME/skills/playwright/scripts/playwright_cli.sh"
"$PWCLI_BIN" --help
```

That wrapper currently calls:

```bash
npx --yes --package @playwright/cli playwright-cli "$@"
```

Check for a usable CLI path before proposing commands:

```bash
export CODEX_HOME="${CODEX_HOME:-$HOME/.codex}"
export PWCLI_BIN="$CODEX_HOME/skills/playwright/scripts/playwright_cli.sh"

if [ ! -x "$PWCLI_BIN" ]; then
  if command -v playwright-cli >/dev/null 2>&1; then
    export PWCLI_BIN="playwright-cli"
  else
    unset PWCLI_BIN
  fi
fi
```

If `PWCLI_BIN` is empty, pause and ask whether the user wants Playwright CLI installed.
Use this install suggestion:

```bash
npm install -g @playwright/cli@latest
playwright-cli --help
```

If the user declines, recommend disabling or removing this skill from `.codex/skills/playwright-route-smoke-test` and removing the AGENTS note that references it so future LLMs do not keep prompting for Playwright CLI setup.

## Scope

Smoke test only the routes affected by the change:

- each new or changed route
- pages that link to those routes
- redirect targets after create, update, or delete flows
- shared layouts or dashboard pages when the change touched global navigation

Do not turn this into a full product walkthrough.
Do not click every button.
Do not assert deep business behavior unless the user explicitly asks for that.

## What to catch

Treat these as smoke-test failures:

- the route does not exist or returns a 404
- the page crashes or returns a 500
- Laravel shows an exception page
- the browser console shows runtime errors
- the network log shows failed document, XHR, or fetch requests that should succeed
- a new or changed link points to a missing route
- the page depends on setup that was missed, such as migrations or seeded records

## Route selection workflow

1. Identify the affected routes from the changed files and `php artisan route:list`.
2. Add any obvious source pages that link to the changed routes.
3. Prefer the local proxy URLs from `.env`, usually `APP_URL` and the `*.localhost` service hosts.
4. If auth is required, log in once before opening protected pages.

For this repo, the default seeded login lives in `database/seeders/DatabaseSeeder.php`.
Use `test@example.com` with password `password`, and run `./vendor/bin/sail artisan db:seed --force` first if that account may not exist yet.

When the change adds a new link from an existing page, smoke test both pages:

- the source page, to confirm the link renders
- the destination page, to confirm the route resolves and loads cleanly

## Recommended CLI workflow

Create an artifact folder and reuse one named session:

```bash
mkdir -p output/playwright/smoke
cd output/playwright/smoke
export PLAYWRIGHT_CLI_SESSION=smoke
"$PWCLI_BIN" --help >/dev/null
```

For each affected route:

```bash
"$PWCLI_BIN" open http://laravel.localhost/target-route
"$PWCLI_BIN" console
"$PWCLI_BIN" network
"$PWCLI_BIN" snapshot
```

Use `--headed` when a visual check will help:

```bash
"$PWCLI_BIN" open http://laravel.localhost/target-route --headed
```

If a changed page contains a new or updated link, verify that link once:

```bash
"$PWCLI_BIN" open http://laravel.localhost/source-page
"$PWCLI_BIN" snapshot
"$PWCLI_BIN" click eX
"$PWCLI_BIN" console
"$PWCLI_BIN" network
"$PWCLI_BIN" snapshot
```

Re-run `snapshot` after navigation or major UI changes so refs stay valid.

## Reporting

Report a short route-by-route result:

- `ok` when the page loaded without console or network errors
- `fail` with the route, the visible error, and the likely cause

Examples of useful findings:

- missing migration causing a 500
- JavaScript error preventing page render
- broken route or undefined link target
- failed API request during initial page load

When you find a failure, include the route and the signal that exposed it.
Prefer a screenshot only when it adds clarity.
