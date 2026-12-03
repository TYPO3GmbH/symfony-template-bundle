# Symfony Template Bundle

This package is used across various TYPO3 Symfony Applications to ensure a streamlined visual experience and reduced maintenance.

- [Symfony Template Bundle](#symfony-template-bundle)
- [Installation](#installation)
- [Configuration](#configuration)
  - [Encore](#encore)
  - [Extending Menus](#extending-menus)
    - [Dividing Menus](#dividing-menus)
- [Page Template](#page-template)
  - [Available Blocks](#available-blocks)
    - [`title`](#title)
    - [`headline`](#headline)
    - [`body`](#body)
    - [`footer`](#footer)
    - [`stylesheets`](#stylesheets)
    - [`javascripts`](#javascripts)
- [EMail Template](#email-template)
  - [Available Blocks](#available-blocks-1)
    - [`email_subject`](#email_subject)
    - [`email_plaintext`](#email_plaintext)
    - [`email_html_preview`](#email_html_preview)
    - [`email_html_body`](#email_html_body)
- [PDF](#pdf)
  - [Custom Layouts](#custom-layouts)
  - [Upgrading from TCPDF 6 and FPDI](#upgrading-from-tcpdf-6-and-fpdi)
- [Utilities](#utilities)
  - [AvatarUtility::getAvatar(string $email, int $size)](#avatarutilitygetavatarstring-email-int-size)
  - [AvatarUtility::getAvatarUrl(string $email, int $size)](#avatarutilitygetavatarurlstring-email-int-size)
- [Twig Extensions](#twig-extensions)
  - [AutolinkExtension](#autolinkextension)
    - [`autolink`](#autolink)
  - [AvatarExtension](#avatarextension)
    - [`avatar`](#avatar)
  - [IconExtension](#iconextension)
    - [`icon`](#icon)
  - [MarkdownExtension](#markdownextension)
    - [`markdown`](#markdown)
  - [TemplateExtension](#templateextension)
    - [`template_function_exist`](#template_function_exist)
    - [`template_function_call`](#template_function_call)
  - [DateTimeExtension](#datetimeextension)
    - [`to_datetime`](#to_datetime)
    - [`localdate`](#localdate)
    - [`localdatetime`](#localdatetime)
    - [`relativetime`](#relativetime)
    - [`timediff`](#timediff)
- [Twig Tags](#twig-tags)
  - [`frame`](#frame)
    - [Usage](#usage)
    - [Example](#example)
  - [`expand`](#expand)
    - [Usage](#usage-1)
    - [Example](#example-1)
- [JavaScript Libraries](#javascript-libraries)
  - [Datepicker](#datepicker)
  - [Choices](#choices)
  - [Taginput](#taginput)
  - [File upload](#file-upload)

# Installation

```console
composer require t3g/symfony-template-bundle
```

Ensure that symfony default scripts are present in your `composer.json` file.

```json
{
    "scripts": {
        "auto-scripts": {
            "cache:clear": "symfony-cmd",
            "assets:install %PUBLIC_DIR%": "symfony-cmd"
        },
        "post-install-cmd": [
            "@auto-scripts"
        ],
        "post-update-cmd": [
            "@auto-scripts"
        ]
    }
}
```

# Configuration

The bundle comes with a sensible default configuration, which is listed below.
You can define these options if you need to change them:

```yaml
# config/packages/template.yaml
template:
    application:
        # Example: Intercept
        name: 'Template Bundle'
        # Example: intercept
        platformkey: ~
        copyright:
            author: TYPO3 GmbH
            url: https://typo3.com
        routes:
             # Example: app_index
            home: app_index
            privacy: https://typo3.com/privacy-policy
            legal: https://typo3.com/legal-notice
            feedback: https://support.typo3.com
        menu:
            # Example: App\Menu\MenuBuilder
            class: T3G\Bundle\TemplateBundle\Menu\MenuBuilder
        breadcrumb:
            # Show the trail of the current menu item on pages without a block "breadcrumb"
            enabled: false
            # The menus to look for the current item in, in this order
            menus: ['main-default', 'main-profile']
            # On a page below a menu item, or without one, add its title as the last item
            page_title: false
            # The label of the first item, which links to "routes.home"
            home_label: Home
        assets:
            # Example: app
            encore_entrypoint: ~
        email:
            legal_footer: |
                TYPO3 GmbH, Emanuel-Leutze-Straße 11, DE-40547 Düsseldorf, Germany
                Phone: +49 (0)211 20 54 36 0, Web: www.typo3.com, Email: info@typo3.com

                Court of registration: Amtsgericht Düsseldorf HRB 77950
                CEO: Daniel Fau,  (CTO & Procuration) Frank Nägler
                Supervisory Board: Olivier Dobberkau, Ric van Westhreenen, Stefan Busemann
        theme:
            # Example: md
            navbar_breakpoint: lg
            use_logo: false
            background: light
```

```console
bin/console config:dump-reference template
```

Configuration will be available within the templates and can be accessed through `template` variable.

Examples:

```twig
<title>{% block title %}{% endblock %} - {{ template.application.name }}</title>
```

```twig
<a class="navbar-brand" href="{{ path(template.application.routes.home) }}">
    <i class="fab fa-typo3 text-primary"></i>
    <strong>{{ template.application.name }}</strong>
</a>
```

## Encore

```console
composer require symfony/webpack-encore-bundle
```

To enable your encore entrypoint simply configure the key within the yaml configuration.

```yaml
# config/packages/template.yaml
template:
    application:
        assets:
            encore_entrypoint: app
```

## Extending Menus

```yaml
# config/packages/template.yml
template:
    application:
        menu:
            class: App\Menu\MenuBuilder
```

```php
<?php
namespace App\Menu;

use T3G\Bundle\TemplateBundle\Menu\MenuBuilder as TemplateMenuBuider;

class MenuBuilder extends TemplateMenuBuider
{
    public function mainDefault(array $options)
    {
        $menu = parent::mainDefault($options);
        $menu->addChild(
            'home',
            [
                'route' => 'app_index',
                'label' => 'Home',
                'extras' => [
                    'icon' => 'home',
                ],
            ]
        );
        return $menu;
    }
}
```

Available methods to override `mainDefault`, `mainProfile` and `mainFooter`.


### Dividing Menus

```php
$menu->addChild($this->getDivider());
```

### Groups and Icons in Dropdowns

`getHeader()` adds the heading of a group to a dropdown; every heading but the
first gets a line above it. The extra `icon` puts an icon before the label.

```php
$reviews = $menu->addChild('reviews', ['label' => 'Reviews', 'route' => 'app_reviews']);
$reviews->addChild($this->getHeader('Overview'));
$reviews->addChild('ready', [
    'label' => 'Ready for review',
    'route' => 'app_reviews_ready',
    'extras' => ['icon' => 'actions-code-pull-request'],
]);
$reviews->addChild($this->getHeader('Needs action'));
```

### Notification

The extra `notification` marks a menu item with something new, for example
unread messages. It shows a dot on the image of the item, or after its label
when it has no image. Pass `true` or the text screen readers get instead of
the dot.

```php
$menu->addChild('account', [
    'label' => $user->getName(),
    'extras' => [
        'image' => $avatarUrl,
        'notification' => $unread > 0 ? sprintf('%d unread system messages', $unread) : false,
    ],
]);
```

### Tag

The extra `tag` puts a small tag after the label of a menu item, for example
"Partner" behind an organisation. The tag stays whole at the end of the item;
a long label gets shorter and ends in an ellipsis.

```php
$menu->addChild('organisation_' . $organisation->getId(), [
    'label' => $organisation->getName(),
    'extras' => [
        'image' => $logoUrl,
        'tag' => $organisation->isPartner() ? 'Partner' : null,
    ],
]);
```

### Show more

The extra `collapsed` keeps an item of a dropdown behind a "Show more" button,
which the navigation adds after the last of them by itself. The dropdown is
as wide as its widest item from the start, so it does not change its width when
the items show, and it is open from the start when one of the collapsed items
is the current page. The extras `collapsed_more` and `collapsed_less` of the
parent item set other texts for the button.

```php
foreach ($organisations as $index => $organisation) {
    $account->addChild('organisation_' . $organisation->getId(), [
        'label' => $organisation->getName(),
        'route' => 'app_switch',
        'extras' => ['collapsed' => $index >= 3],
    ]);
}
```

### Search

`addSearchItem()` adds a search icon to a menu, best to `mainProfile`. It opens
the dialog of `@Template/search/dialog.html.twig`, also with Ctrl+K (Cmd+K on
macOS). Without JavaScript, or with a modifier key, it links to the route.
The collapsed navigation shows its label beside the icon.

```php
$this->addSearchItem($menu, 'app_search');
// Route parameters, label and the id of the dialog are optional
$this->addSearchItem($menu, 'app_search', [], 'Search issues', 'search-dialog');
```

Include the dialog once per page, for example in the block `subnavigation`.
Options: `action` (required), `label`, `help`, `name` (of the field, `query`),
`value` and `id` (`search-dialog`, the same as in `addSearchItem()`).

```twig
{% block subnavigation %}
    {% include '@Template/search/dialog.html.twig' with {
        action: path('app_search'),
        label: 'Search reviews and issues',
        help: 'Words find the open ones, a number the issue and the change with it.',
    } %}
{% endblock %}
```

# Page Template

Extend Default Layout

```twig
{% extends '@Template/layout.html.twig' %}
```

## Available Blocks

### `title`

```twig
{% block title %}Home{% endblock %}
```

```html
<title>Home - {{ template.application.name }}</title>
```

### `headline`

This block will **only** be rendered obove the body block if defined in the template.

```twig
{% block headline %}Super Headline{% endblock %}
```

```html
<div class="page-wrapper">
    <!-- HEADER -->
    <!-- FLASHMESSAGES -->
    <main class="page-main">
        <div class="content-section content-section-small bg-primary text-white">
            <div class="container">
                <h1 class="h2">Super Headline</h1>
            </div>
        </div>
        <!-- BODY BLOCK -->
    </main>
    <!-- FOOTER -->
</div>
```

### `breadcrumb`

The trail of the page, rendered in a band of its own with a line below it,
above the headline. Use the macro of `@Template/breadcrumb/breadcrumb.html.twig`:
the first item links to `routes.home`, every item but the last one links to
its `url`. Pass a `{label, url}` as second argument for another first item,
or `false` for none.

```twig
{% block breadcrumb %}
    {% import '@Template/breadcrumb/breadcrumb.html.twig' as breadcrumb %}
    {{ breadcrumb.trail([{label: 'Issues', url: path('app_issues')}, {label: '#91089'}]) }}
{% endblock %}
```

With `template.application.breadcrumb.enabled: true`, pages without this block
show the trail of their current menu item, see `template_breadcrumb`. The home
page has none.

A menu item can be current on further pages (`extras.routes`). With
`breadcrumb.page_title: true` such a page follows as the last item, labeled
with its `title` block, and the menu item links to its own page. A page
without any menu item then shows its title after the first item.

The first item can be what the request is about instead of the home page, for
example the user or the organization a page belongs to. Implement
`BreadcrumbContextProviderInterface` in a service of the application; it is
found by autoconfiguration:

```php
use T3G\Bundle\TemplateBundle\Breadcrumb\BreadcrumbContextProviderInterface;

final class OrganizationBreadcrumbContext implements BreadcrumbContextProviderInterface
{
    public function getBreadcrumbContext(): ?array
    {
        // null without a context: the trail starts with the home page
        return ['label' => 'ACME Inc.', 'url' => '/acme/dashboard'];
    }
}
```

The context is the first item of every trail, also of one a page sets in its
block `breadcrumb`. Its own page has no trail, like the home page, and menu
items with the label of the context are left out.

### `page_title`, `page_actions`, `page_summary`

The title of the page on the background of the page, below the breadcrumb.
`page_actions` puts buttons on its right, `page_summary` a line below it. All
three are **only** rendered if `page_title` is defined.

```twig
{% block page_title %}Issues{% endblock %}
{% block page_actions %}<a class="btn btn-primary" href="#">New issue</a>{% endblock %}
{% block page_summary %}The open issues of the project.{% endblock %}
```

The title sits in the default container. Pages that run over the whole width,
such as boards, set `pageIntroWidth` to one of the frame widths (`default`,
`full`, `large`, `medium`, `small`):

```twig
{% set pageIntroWidth = 'full' %}
```

The page intro sits outside the content of the page. A page that goes full
screen, such as a board in `.kanban-page:fullscreen`, leaves out
`page_title` and keeps its head inside the element that goes full screen,
so the title and live state stay in sight; see the example "Sprint board"
of the styleguide.

### `body`

```twig
{% block body %}
    <div class="content-section">
        <div class="container">
            BODY CONTENT
        </div>
    </div>
{% endblock %}
```

```html
<div class="page-wrapper">
    <!-- HEADER -->
    <!-- FLASHMESSAGES -->
    <main class="page-main">
        <!-- HEADLINE -->
        <div class="content-section">
            <div class="container">
                BODY CONTENT
            </div>
        </div>
    </main>
    <!-- FOOTER -->
</div>
```

### `footer`


```twig
{% block footer %}
    <div class="content-section">
        <div class="container">
            FOOTER CONTENT
        </div>
    </div>
{% endblock %}
```

```html
<div class="page-wrapper">
    <!-- HEADER -->
    <!-- FLASHMESSAGES -->
    <!-- MAIN HEADLINE AND BODY -->
    <footer class="page-footer">
        <div class="content-section">
            <div class="container">
                FOOTER CONTENT
            </div>
        </div>
        <!-- COPYRIGHT AND FOOTER MENU -->
    </footer>
</div>
```

### `stylesheets`

Stylesheet block will be rendered after the `base` and `encore` css before the closing `</head>`.

### `javascripts`

JavaScript block will be rendered after `base` and `encore` javascript before the closing `</body>`.

# EMail Template

Extend Default Layout

```twig
{% extends '@Template/email.html.twig' %}
```

## Available Blocks

### `email_subject`

```twig
{% block email_subject %}Reset Your Password{% endblock %}
```

### `email_plaintext`

```twig
{% block email_plaintext %}
Forgot your password? Let's get you a new one.

We got a request to change the password for the account with the username {{ user.username }}.

You can reset your password by accessing {{ confirmationUrl }}

If you don't want to reset your password, you can ignore this email.
{% endblock %}
```

### `email_html_preview`

```twig
{% block email_html_preview %}
You requested a password reset for your account.
{% endblock %}
```

### `email_html_body`

```twig
{% block email_html_body %}
<h3>Forgot your password?<br>Let's get you a new one.</h3>
<p>We got a request to change the password for the account with the username <strong style="color: #222222;">{{ user.username }}</strong>.</p>

<table border="0" cellpadding="0" cellspacing="0" width="100%" class="buttonBlock" style="min-width:100%;">
    <tbody class="buttonBlockOuter">
        <tr>
            <td style="padding-top: 36px; padding-right:18px; padding-bottom:36px; padding-left:18px;" valign="top" align="center" class="buttonBlockInner">
                <table border="0" cellpadding="0" cellspacing="0" class="buttonContentContainer" style="border-collapse: separate !important;border-radius: 3px;background-color: #ff8700;">
                    <tbody>
                        <tr>
                            <td align="center" valign="middle" class="buttonContent" style="font-family: &quot;Helvetica Neue&quot;, Helvetica, Arial, Verdana, sans-serif; font-size: 16px; padding: 18px;">
                                <a class="button " title="Reset Your Password" href="{{ confirmationUrl }}" rel="noopener noreferrer" target="_blank" style="font-weight: bold;letter-spacing: -0.5px;line-height: 100%;text-align: center;text-decoration: none;color: #FFFFFF;">Reset Your Password</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </tbody>
</table>

<p style="font-size: 12px;">Or reset your password using this link: {{ confirmationUrl }}</p>
<p style="font-size: 12px;">If you don't want to reset your password, you can ignore this email.</p>
{% endblock %}
```

# PDF

`SimplePdf` builds letters with the TYPO3 GmbH (`GmbhLayoutPdf`, default) or
TYPO3 Association (`AssociationLayoutPdf`) layout. It is based on TCPDF 7; the
fonts are shipped with the bundle, no font generation step is needed.

```php
use T3G\Bundle\TemplateBundle\Pdf\AssociationLayoutPdf;
use T3G\Bundle\TemplateBundle\Pdf\SimplePdf;

$pdf = new SimplePdf(new AssociationLayoutPdf());
$pdf->addPage();
$pdf->addAddressBlock("Jane Doe\nExample Street 1\n12345 Sample City");
$pdf->addDate(new \DateTimeImmutable());
$pdf->setBadge($projectDir . '/assets/badge.svg');
$pdf->addHTML('<p>Dear Jane, ...</p>');
$pdf->import($projectDir . '/var/attachment.pdf'); // append an existing PDF

$content = (string) $pdf;                     // as string
$pdf->output($projectDir . '/var/letter.pdf', 'F'); // to a file
```

In Twig, `{{ pdf|inlinePdf }}` embeds a `SimplePdf` as preview.

## Custom Layouts

Layouts extend `AbstractLayoutPdf` and may implement `setupPage()` and
`getSenderAddress()`, which `SimplePdf` calls when present.

TCPDF 7 only reads and writes files below allowed paths. `AbstractLayoutPdf`
allows every file passed explicitly to `ImageSVG()`, `Image()`, `Output()` and
the import methods. Use `allowPath()` for other files, for example images
referenced from HTML markup.

## Upgrading from TCPDF 6 and FPDI

* Remove `setasign/fpdi` (unless used for other libraries) and require
  `tecnickcom/tcpdf` `^7.0` if the application requires TCPDF directly.
* Replace `extends \setasign\Fpdi\Tcpdf\Fpdi` and `extends \TCPDF` with
  `extends \T3G\Bundle\TemplateBundle\Pdf\AbstractLayoutPdf`. It provides
  `setSourceFile()`, `importPage()`, `getTemplateSize()` and `useTemplate()`
  with the FPDI signatures. `useTemplate()` does not support `adjustPageSize`:
  add the page with the size from `getTemplateSize()` instead.
* Replace `\TCPDF_FONTS::addTTFfont($file)` with
  `AbstractLayoutPdf::addTrueTypeFont($file)`.
* Rendering differs slightly: table headers (`<th>`) are centered like in
  browsers and long documents may break pages at other positions.

# Utilities

## AvatarUtility::getAvatar(string $email, int $size)

```php
<?php
use T3G\Bundle\TemplateBundle\Utility\AvatarUtility;
echo AvatarUtility::getAvatar('info@typo3.com', 32);
// <img src="https://...avatar.png" class="avatar" height="32" width="32">
```

## AvatarUtility::getAvatarUrl(string $email, int $size)

```php
<?php
use T3G\Bundle\TemplateBundle\Utility\AvatarUtility;
echo AvatarUtility::getAvatarUrl('info@typo3.com', 32);
// https://...avatar.png
```

# Twig Extensions

## AutolinkExtension

### `autolink`

Twig filter to automaticly convert urls, emails and phone numbers to links.

```twig
{{ value|autolink }}
```

or

```twig
{% apply autolink %}
    <p>
        Phone: +49 (0)211 205436-0<br>
        Web: www.typo3.com<br>
        Email: info@typo3.com
    </p>
{% endapply %}
```

```html
<p>
    Phone: <a href="tel:+492112054360">+49 (0)211 205436-0</a><br>
    Web: <a href="https://www.typo3.com" target="_blank" rel="noopener">www.typo3.com</a><br>
    Email: <a href="mailto:info@typo3.com">info@typo3.com</a>
</p>
```

## AvatarExtension

### `avatar`

Twig function to display avatars.

```twig
{{ avatar('info@typo3.com', 32) }}
```
```html
<img src="https://...avatar.png" class="avatar" height="32" width="32">
```

## BreadcrumbExtension

### `template_breadcrumb`

Twig function that returns the trail of the current item of a KnpMenu, from
the menus in `template.application.breadcrumb.menus` or the ones passed in.
Every item has a `label`, all but the current one and items without a page
of their own, like a dropdown, also a `url`. It is empty without a current
item and on the home page.

Pass the rendered title of the page as second argument for a page that is not
the page of its menu item: the menu item links to its own page and the title
follows as the last item. The layout does so with `breadcrumb.page_title`.

```twig
{% import '@Template/breadcrumb/breadcrumb.html.twig' as breadcrumb %}
{{ breadcrumb.trail(template_breadcrumb()) }}
{{ breadcrumb.trail(template_breadcrumb(['main-default'])) }}
{{ breadcrumb.trail(template_breadcrumb(null, block('title'))) }}
```

### `template_breadcrumb_home`

Twig function that returns the first item of a trail as `{label, url}`: the
context of a `BreadcrumbContextProviderInterface` of the application, else the
route `routes.home` labeled `breadcrumb.home_label`. The macro `trail` uses it
when it gets no second argument.

## StyleguideExtension

Functions for the styleguide of the bundle (`/styleguide/`).

### `styleguide_demo`

Renders the demo template `@Template/styleguide/demo/<name>.html.twig` with
the data of its provider and shows it with its Twig source, the rendered
HTML and the data. The provider is the `DemoDataProviderInterface` whose
`getKey()` is the name without its last part.

```twig
{{ styleguide_demo('chip/filter', {title: 'Filter with counts', description: 'Uses <code>.is-active</code>.'}) }}
```

Options: `title`, `description`, `plain` (on the background of the page),
`variables` (data for this demo only), `code` (false hides the code).

### `styleguide_form`

Builds a real Symfony form for a demo, so that the demo shows what the form
theme renders for the core types. It takes the name of the form and its
fields, each with a `name`, a `type` (a core type without `Type`, for example
`Money` or `DateInterval`) and optionally `data` and `options`. The form has
no CSRF token.

```twig
{{ form(styleguide_form('purpose', [
    {name: 'estimatedCost', type: 'Money', data: 250, options: {label: 'Estimated cost', currency: 'EUR'}},
])) }}
```

### `styleguide_data`, `styleguide_navigation`, `styleguide_current_version`

The data of a provider, the pages of the styleguide in groups and the
version the styleguide marks as new, see `Styleguide\Navigation`.

## IconExtension

### `icon`

Twig function to display typo3 icons.

```twig
{{ icon('actions-heart', 'auto') }}
```
```html
<span class="icon icon-size-auto icon-state-default">
    <span class="icon-markup">
        <svg role="img" class="icon-color"><use xlink:href="/bundles/template/icons/sprites/actions.svg#actions-heart"></use></svg>
    </span>
</span>
```

## MarkdownExtension

### `markdown`

Twig function to render markdown as HTML.

```twig
{{ value|markdown }}
```

## TemplateExtension

### `template_function_exist`

A function to check if a function is available within the current Twig Environment.

```twig
{% if template_function_exist('relativetime') %}
    The relativetime function is available.
{% endif %}
```

### `template_function_call`

Twig always checks for all functions with a template, also within a condition.
This function is a wrapper around the original function call that is only executed
if the function actually exists.

```twig
# Template will still work if `encore_entry_link_tags` is not defined, function just returns null.
{{ template_function_call('encore_entry_link_tags', template.application.assets.encore_entrypoint) }}

# Template will fail if `encore_entry_link_tags` is not registered.
{{ encore_entry_link_tags(template.application.assets.encore_entrypoint) }}
```

## DateTimeExtension

### `to_datetime`

Converts a unix timestamp to datetime object.

```twig
{{ to_datetime(timestamp) }}
```

### `localdate`

Returns a localized string representing this date.

```twig
{{ localdate(datetimeObject) }}
```


### `localdatetime`

Returns a localized string representing this datetime.

```twig
{{ localdatetime(datetimeObject) }}
```

### `relativetime`

Returns a string representation of a time relative to now, such as "in two days". Rounds down by default.

| Option | Type  | Default |
|--------|-------|---------|
| units  | array | []      |

For possible values see [luxon documentation](https://moment.github.io/luxon/api-docs/index.html#datetimetorelative).

### Usage

```twig
{{ relativetime(datetimeObject) }}
```

### Example

With specific time units.

```twig
{{ relativetime(datetimeObject, ['minutes', 'seconds']) }}
```

### `timediff`

Returns a string representing the difference between a date and now() such as "1 year and 11 months".

```twig
{{ timediff(datetimeObject) }}
```

# Twig Tags

## `frame`

| Option                    | Type                                                            | Default |
| ------------------------- | --------------------------------------------------------------- | ------- |
| id                        | string                                                          |         |
| layout                    | embedded/default                                                | default |
| size                      | small/default/large                                             | default |
| color                     | see below                                                       | default |
| gradient                  | bool                                                            | false   |
| indent                    | bool/left/right                                                 | false   |
| rulerBefore               | bool                                                            | false   |
| rulerAfter                | bool                                                            | false   |
| center                    | bool                                                            | false   |
| backgroundImage           | string                                                          |         |
| backgroundImageFade       | bool                                                            | true    |
| backgroundImageBlur       | bool                                                            | false   |
| backgroundImageParallax   | bool                                                            | false   |
| backgroundImageGrayscale  | bool                                                            | false   |
| backgroundImageSepia      | bool                                                            | false   |
| height                    | auto/small/medium/max                                           | auto    |
| innerWidth                | small/medium/large/full/default                                 | default |
| title                     | string                                                          |         |
| titleSize                 | int                                                             | 2       |
| titleAnchor               | bool                                                            | true    |

`color` is one of `default`, `primary`, `secondary`, `white`, `lighter`,
`light`, `dark`, `darker`, or one of the colors of typo3.com: `orange`,
`blue`, `red`, `green`, `violet`, each also as `<color>-soft`, and
`stone`. With `gradient` the frame shows the gradient of its color
instead: from the color a step towards the color of its text, so white
runs into stone. The custom property `--frame-background-gradient-amount`
is the share of the text color (`6%` unless the color sets its own). A
card takes the same backgrounds with `.card-background-<color>` and the
gradient with `.card-gradient`, a button the colors with `.btn-<color>`.

Every color is also a set of color tokens at `:root`, for the places where
a class does not fit: `--color-<name>` is the background,
`--color-<name>-text` the text on it and `--color-<name>-link` a link in
that text. The tones of tinted elements are `--tone-<name>` and
`--tone-<name>-text`. A color by what it is for: `--text`, `--text-muted`
and `--text-faint`, `--link`, `--surface` to `--surface-3`, `--line`,
`--line-strong` and `--line-overlay`, and `--active` for a state that is on, with its shades `--on-active`,
`--active-hover`, `--active-strong`, `--active-line`, `--active-soft` and
`--active-soft-hover`: set `--active` to change every highlight; a checked checkbox, radio or switch is neutral, `--checked`. The
styleguide page "Colors" shows them all.

The font, the spacing, the radii and the shadows have tokens too, named as in bk2k-ui:
`--text-<step>` from `3xs` to `5xl` and `--text-h1` to `--text-h6` for the
headlines (smaller steps below the breakpoint `md`), `--weight-<name>` (`regular`, `medium`, `semibold`, `bold`),
`--font` and `--font-mono`, `--leading` with `-snug`, `-tight` and
`-solid` for line heights, `--tracking-label`, `--duration` with `-fast` and `-slow`,
`--space-<step>` (`0` to `16`, a step is four
pixels), `--radius-<step>` (`sm`, `md`, `lg`, `full`)
and `--elev-1` (a card) to `--elev-4` (a dialog). Every panel (cards, tiles,
the filters beside a list) takes `--panel-bg`, `--panel-border-width`, `--panel-border-color`,
`--panel-radius` and `--panel-shadow`. A status pill and a badge share
`--pill-radius`, `--pill-weight` and `--pill-padding-x`; a badge takes its
colors from `--badge-<color>` and `--badge-<color>-text`. The focus has
`--focus-default` (a darker blue), `--focus-color`, `--focus-width`, `--focus-offset`, `--focus-offset-inset`
and `--focus-field-width` (the soft ring of a field); the color follows the
background and, on a button in a color, the button. Selected text takes `--selection-bg`. The components take
their values from these tokens, and so do the components of Bootstrap:
its custom properties and the variables of its components are set to
them; the page "Tokens" shows them.

### Usage

```twig
{% frame with options %}Inner Content{% endframe %}
```

### Example

```twig
{% frame with { id: 'identifier', color: 'primary', center: true } %}
    <p class="lead">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
{% endframe %}
```

```html
<div id="identifier" class="frame frame-size-default frame-background-primary frame-no-backgroundimage frame-space-before-none frame-space-after-none">
    <div class="frame-container">
        <div class="frame-inner text-center">
            <p class="lead">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
        </div>
    </div>
</div>
```

## `expand`

### Usage

```twig
{% expand %}Inner Content{% endexpand %}
```

### Example

```twig
{% expand %}
    <p class="lead">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
{% endexpand %}
```

```html
<div class="expander">
    <input class="expander-checkbox" type="checkbox" id="expander-6267e5f76fa06">
    <label for="expander-6267e5f76fa06" class="expander-toggle">
        Show more
    </label>
    <div class="expander-content">
        <div class="expander-content-inner">
            <p class="lead">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
        </div>
    </div>
</div>
```

# JavaScript Libraries

## Datepicker

The library can be enabled and configured through the attribute `data-datepicker`, pass the configuration as json encoded string.

**Example HTML**

```html
<input
    type='text'
    name='date'
    placeholder='Select Date...'
    data-datepicker='{}'
    class="form-control"
>
```

```html
<input
    type='text'
    name='date'
    placeholder='Select Datetime...'
    data-datetimepicker='{}'
    class="form-control"
>
```

**Example FormBuilder**

```php
$builder->add('date', DateType::class, [
    'widget' => 'single_text',
    'attr' => [
        'placeholder' => 'Select Date...',
        'data-datepicker' => json_encode(
            [],
            JSON_THROW_ON_ERROR
        ),
    ],
    'html5' => false
]);
```

```php
$builder->add('date', DateTimeType::class, [
    'widget' => 'single_text',
    'attr' => [
        'placeholder' => 'Select Datetime...',
        'data-datetimepicker' => json_encode(
            [],
            JSON_THROW_ON_ERROR
        ),
    ],
    'html5' => false
]);
```

Source: https://flatpickr.js.org/

## Choices

The library can be enabled and configured through the attribute `data-choicesjs`, pass the configuration as json encoded string.

**Example HTML**

```html
<select
    name='country'
    data-choicesjs='{"maxItemCount":1}'
>
    <option value="">Please select a country</option>
    ...
    <option value="DE" selected="selected">Germany</option>
    <option value="GH">Ghana</option><option value="GI">Gibraltar</option>
    <option value="GL">Greenland</option><option value="GD">Grenada</option>
    ...
</select>
```

**Example FormBuilder**

```php
$builder->add('country', ChoiceType::class, [
    'attr' => [
        'data-choicesjs' => json_encode(
            [
                'maxItemCount' => 1,
            ],
            JSON_THROW_ON_ERROR
        ),
    ],
    'choices' => $countryChoices,
    'empty_data' => null,
    'placeholder' => 'Please select a country',
]);
```

Source: https://github.com/jshjohnson/Choices


## Taginput

The library can be enabled and configured through the attribute `data-taginput`, pass the configuration as json encoded string.

**Example FormBuilder**

```php
$builder->add('usernames', TextType::class, [
    'attr' => [
        'data-taginput' => json_encode([], JSON_THROW_ON_ERROR),
    ],
]);

$usernames = array_map(
    function($item) { return $item['value']; },
    json_decode($form->getData()['usernames'], true)
);
```

Source: https://github.com/yairEO/tagify

## File upload

A `FileType` renders as `input.form-control` of the type `file`. `FileUploadType`
shows the image a field holds beside the field. The script of the bundle shows
the image the user picks, checks its type against `accept` and its size
against `max_size`, and offers to discard the pick; the check on the server
stays the task of the application.

**Example FormBuilder**

```php
use T3G\Bundle\TemplateBundle\Form\Extension\Type\FileUploadType;

$builder->add('logo', FileUploadType::class, [
    'required' => false,
    // The url of the image the field holds now, null for none
    'current_file' => $organization->getLogoUrl(),
    // "logo" shows the whole image in a box, "avatar" fills a circle
    'variant' => 'logo',
    // Mime types, offered by the browser and checked by the script
    'accept' => ['image/jpeg', 'image/png', 'image/svg+xml'],
    // Bytes, checked by the script; null for no check
    'max_size' => 2 * 1024 * 1024,
    'hint' => 'JPG, PNG or SVG, 2 MB at most.',
]);
```

The markup is `.file-upload` with `data-file-upload`, see the component "File
upload" of the styleguide. `data-error-type` and `data-error-size` on it set the
messages of the script (`%size%` and `%max%` stand for the sizes). It fires
`fileupload:pick`, with the file in `detail.file`, and `fileupload:reset`.
