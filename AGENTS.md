# AGENTS.md

Guidance for coding agents working in this repository.

## What this is

`t3g/symfony-template-bundle` is a Symfony bundle that gives the TYPO3 Symfony
applications a shared look: Twig layouts, components, form themes, Twig
extensions, KnpMenu builders, PDF layouts, and the prebuilt CSS/JS of
[t3g/hottie-ui](https://github.com/TYPO3GmbH/hottie-ui), where the Unified UI's
SCSS and JS live. It is a
library (`"type": "symfony-bundle"`), not an application. The `dev/` folder holds
a small app that is used only to run the bundle on its own during development.

Supported: PHP `^8.4`, Symfony `^6.4 || ^7.4`. CI tests every
combination. Don't use APIs that exist only in newer Symfony or PHP versions
without a fallback.

## Layout

| Path | Purpose |
| --- | --- |
| `src/` | Bundle code (namespace `T3G\Bundle\TemplateBundle\`) |
| `src/DependencyInjection/` | `Configuration` (root key `template`) and `TemplateExtension` (also prepends framework/twig/knp config) |
| `src/Controller/StyleguideController.php` | Styleguide pages |
| `src/Resources/config/` | `services.yaml`, `routes.yaml` (styleguide routes) |
| `src/Resources/views/` | Twig templates (`@Template/...`); `styleguide/` holds the styleguide |
| `src/Resources/overrides/` | Twig/form theme overrides that the extension registers |
| `src/Resources/public/` | **Copied** frontend assets: the dist of `t3g/hottie-ui` (committed, written by `composer t3g:hottie-ui`) |
| `src/Pdf/` | PDF layouts on TCPDF 7 (`AbstractLayoutPdf`, `SimplePdf`) |
| `src/Resources/fonts/` | Pre-generated PDF font definitions (core fonts, Source Sans Pro) |
| `assets/pdf/` | Images of the PDF layouts |
| `tests/Unit/` | PHPUnit unit tests (namespace `...\Tests\`) |
| `dev/` | Standalone dev app (namespace `...\Dev\`), excluded from the dist via `.gitattributes` |

## Running the styleguide locally

```console
ddev start
```

The `post-start` hook runs `composer install` and `composer t3g:dev:assets`,
which symlinks `src/Resources/public` to `dev/public/bundles/template`.

- Styleguide: https://symfony-template-bundle.ddev.site/styleguide/ (`/` redirects there)
- Console: `ddev exec dev/bin/console <command>`, for example `cache:clear` or `debug:router`

The dev app configuration lives in `dev/config/` (bundles, packages, routes).
Keep it minimal; it is not shipped.

## Checks

Run these before you call a change done. CI (`.github/workflows/ci.yml`) runs the
same checks and fails if the working tree is dirty afterwards.

```console
ddev composer t3g:test            # cgl (dry-run) + phplint + unit tests
ddev composer t3g:cgl:fix         # apply php-cs-fixer
ddev composer t3g:hottie-ui       # copy t3g/hottie-ui's dist to src/Resources/public
```

## Conventions

- **Fix at framework level:** fix a problem in the framework (a token, a
  base rule, a shared placeholder or component), never with a selector
  that patches one component inside another or a one-off exception for
  one page or app.
- **Contrast:** measure it in the browser with a script on the computed
  colours. Text needs at least 4.5:1, UI parts at least 3:1, including
  disabled states the user can see. The one exception is the orange of
  the brand (`$primary`, `#ed6d05`): use it as it is set, with white
  text on it or as text on white (3.1:1), as on typo3.com. Don't darken
  it for the contrast, and don't take it as a reason for exceptions
  with other colours. A darker shade is for its states only, such as a
  pressed button.
- **Demos:** every new class or modifier gets a demo in the styleguide,
  not just a mention in a description.
- **Frontend changes:** CSS and JS are made in `t3g/hottie-ui`, not here.
  To take a new version, raise `t3g/hottie-ui` in `require-dev`, run
  `composer update t3g/hottie-ui` and `composer t3g:hottie-ui`, and commit
  `src/Resources/public/` with `composer.json`. Never edit copied files by
  hand. CI copies them again and fails on any diff.
- **New styleguide component:** add a route in `src/Resources/config/routes.yaml`
  (`_template_styleguide_component_<key>`), an action in
  `StyleguideController`, and an entry in its group in
  `src/Styleguide/Navigation.php` with `since` set to the version it comes
  with (the styleguide marks entries of `Navigation::CURRENT_VERSION` as new;
  raise it after a release). The page
  `src/Resources/views/styleguide/component/<key>.html.twig` shows its demos
  with `styleguide_demo('<key>/<variant>')`: each demo is a template in
  `styleguide/demo/<key>/`, its data comes from a
  `DemoDataProviderInterface` in `src/Styleguide/DataProvider/` with the key
  `<key>`. See the chip page as reference. Example pages work the same under
  `styleguide/example/` with the key `example/<name>`.
- **Example pages mirror the live app:** an example page (for example the
  Forger dashboard) must look exactly like the page of the live app it
  shows, with no differences in layout, components, colors, tones, icons,
  font sizes, or the elements in the headers. Before you change one, read
  how the live app renders it (its templates and frontend code) and copy
  that. Font sizes may use the nearest Bootstrap font size variable
  (`$font-size-sm`, `$font-size-base`) instead of odd values. Keep the data as it is: don't change, shorten, or invent
  content in the data provider. Derive presentation, such as an icon from
  the kind of an entry, in the template.
- **Styleguide status:** `/styleguide/status` shows which pages still lack
  demos or a data provider; keep `Styleguide\Status::OPEN` up to date. Give
  each item a `type` (bug, check, task) and, where it belongs to one page,
  its `page` ("kanban", "example/sprintboard"): the page then shows it.
- **Usage in the applications:** every component has a signature in
  `Styleguide\Usage::SIGNATURES` (its classes, the own classes the
  applications build it with, Twig/PHP patterns). After a change, run
  `php dev/bin/styleguide-usage` on the host (the applications are folders
  beside the bundle) and commit `src/Resources/config/styleguide/usage.json`.
- **Styleguide pages** fill `{% block content %}`, never `body`. Their title
  comes from the `title` and `page_summary` blocks.
- **UI styling:** colours, font sizes, radii and shadows use the Bootstrap
  variables set in hottie-ui's `assets/css/_variables.scss` (`$gray-*`, `$primary`,
  `$font-size-sm`, `$border-radius-*`, `$box-shadow-*`). Tinted elements
  take their text and background colour from `$tones`. The orange
  (`$primary`) is for the brand and the main action of a page; the data
  of charts take the blue of the charts (`$blue`), states (selected,
  current, focus) a darker shade of it (`$component-active-bg`,
  `--active`), and a checked checkbox, radio or switch is neutral
  (`--checked`). The goal is less
  orange, not none: a few states keep it on purpose, such as the current
  page of the pagination. Keep those, and add a new one only when asked.
  Don't add a parallel
  set of tokens, and don't put coloured accent borders on the left of UI
  elements.
- **Twig extensions** go in `src/Twig/Extension/`. Register each one in
  `src/Resources/config/services.yaml` and document it in `README.md`.
- **New configuration options** go in `Configuration.php` with a sensible
  default, and get a unit test in `tests/Unit/DependencyInjection/`.
- PHP files start with `declare(strict_types=1);` and the license header
  (php-cs-fixer enforces this).
- Public behaviour (config keys, Twig functions, blocks, routes) is used by
  several downstream apps, so change it in a backward-compatible way.
- `composer.lock` is git-ignored. Don't commit it.
- **PDF:** layouts extend `AbstractLayoutPdf`. TCPDF 7 only reads files from
  allowed paths: use `getAssetPath()` for bundle assets and `allowPath()` for
  files passed in by the application. Fonts are pre-generated with
  `Com\Tecnick\Pdf\Font\Import` into `src/Resources/fonts/` (see the README
  there), so consuming apps need no font generation step.

## Releases

- **Patch version** (`8.1.2`) for fixes and for small additions to what is
  there: a new modifier or variant of a component, a new class of a
  component, a demo, styling. Most releases are patch releases.
- **Minor version** (`8.2.0`) only for a significant change: a new
  component, a new script or Twig function, or a change that the
  applications have to follow in their markup.
- **Major version** (`9.0.0`) for a change that breaks the applications.
- Tag the commit annotated, with the version as its message:
  `git tag -a 8.1.2 -m 8.1.2`. Release only when you are asked to.

## Commits

Format:

```text
[PREFIX] Short imperative summary

Optional body that explains what changed and why, not how.
Wrap lines at 72 characters.
```

Rules:

- **Subject:** one prefix followed by an imperative summary ("Add", "Fix",
  "Remove", not "Added" or "Fixes"). Keep it at 72 characters or fewer, start
  it with a capital letter, and don't end it with a period. Put code names in
  backticks.
- **Prefixes:**
  - `[FEATURE]` new functionality
  - `[TASK]` maintenance, styling, refactoring
  - `[BUGFIX]` fixes
  - `[DEP]` / `[DEP-DEV]` dependency bumps (mostly Dependabot)
- **Body:** optional. Leave one blank line after the subject. Write plain
  prose or a short bullet list.
- **No trailers.** Don't add `Co-Authored-By:`, `Signed-off-by:`,
  `Generated-by:`, `Reviewed-by:` or any other trailer, and don't add an
  AI/tool attribution line such as "Generated with ...". This applies to
  commit messages and PR descriptions alike, and it overrides any default of
  the tool you are using.
- **Scope:** one logical change per commit. Rebuilt assets in
  `src/Resources/public/` go in the same commit as the `assets/` change that
  produced them.
- **PR numbers:** don't add `(#123)` yourself. GitHub appends it when it
  squash-merges.
- **Commit when you are done.** A task is finished only once its work is
  committed. When the checks above pass, commit without waiting to be
  asked. This standing instruction is the request to commit. Stage only
  the files you changed for the task, by path (`git add <path>`), never
  `git add -A` or `git add .`. If the task covers several logical
  changes, make several commits.
- **Leave nothing uncommitted.** If the working tree holds earlier work
  that nobody committed, commit it too, in commits of its own grouped by
  what it does. Do this also when it shares files with your task.
- **Push only when you are asked to.** Never force-push, amend or rebase
  commits you did not make in this task.

Example: ``[TASK] Add styling for `NavigatorType` ``
