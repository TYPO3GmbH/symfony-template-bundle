<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class FormDataProvider implements DemoDataProviderInterface
{
    /**
     * The organizations the RemoteDatalistType of the demos finds.
     */
    private const array ORGANIZATIONS = [
        ['value' => '1f0c5a8e-3b7d-4e2a-9c61-7d2b8e4f0a13', 'label' => 'TYPO3 GmbH - info@typo3.com - DE815428935'],
        ['value' => '6b2e9d41-8c3a-4f57-b1e0-2a9c7d5e3f86', 'label' => 'TYPO3 Association - info@typo3.org - CHE-113.937.627'],
        ['value' => '9d4a7c12-5e8b-4b3f-a6d2-1c8e0f7b9a54', 'label' => 'Example Agency GmbH - hello@example.com - DE123456789'],
        ['value' => '3e8f1b6c-7a2d-4c95-8b4e-6f0d2a1c7e39', 'label' => 'Example Hosting AG - support@example.org - CHE-987.654.321'],
    ];

    public function __construct(
        private readonly ?UrlGeneratorInterface $urlGenerator = null,
    ) {
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public function searchOrganizations(string $term): array
    {
        $term = trim($term);
        if (mb_strlen($term) < 3) {
            return [];
        }

        return array_values(array_filter(
            self::ORGANIZATIONS,
            static fn (array $organization): bool => false !== mb_stripos($organization['label'], $term)
        ));
    }

    public static function getKey(): string
    {
        return 'form';
    }

    public function getData(): array
    {
        $searchUrl = $this->urlGenerator?->generate('_template_styleguide_component_form_search') ?? '#';

        return [
            'linkTypes' => [
                ['value' => 'web', 'label' => 'Website', 'icon' => 'actions-globe', 'prefix' => 'https://'],
                ['value' => 'github', 'label' => 'GitHub', 'icon' => 'actions-brand-github', 'prefix' => 'https://github.com/'],
                ['value' => 'gitlab', 'label' => 'GitLab', 'icon' => 'actions-brand-gitlab', 'prefix' => 'https://gitlab.com/'],
                ['value' => 'mastodon', 'label' => 'Mastodon', 'icon' => 'actions-brand-mastodon', 'prefix' => 'https://'],
                ['value' => 'bluesky', 'label' => 'Bluesky', 'icon' => 'actions-brand-bluesky', 'prefix' => 'https://bsky.app/profile/'],
                ['value' => 'linkedin', 'label' => 'LinkedIn', 'icon' => 'actions-brand-linkedin', 'prefix' => 'https://www.linkedin.com/in/'],
                ['value' => 'xing', 'label' => 'XING', 'icon' => 'actions-brand-xing', 'prefix' => 'https://www.xing.com/profile/'],
                ['value' => 'x', 'label' => 'X', 'icon' => 'actions-brand-x', 'prefix' => 'https://x.com/'],
                ['value' => 'threads', 'label' => 'Threads', 'icon' => 'actions-brand-threads', 'prefix' => 'https://www.threads.net/@'],
                ['value' => 'instagram', 'label' => 'Instagram', 'icon' => 'actions-brand-instagram', 'prefix' => 'https://www.instagram.com/'],
                ['value' => 'facebook', 'label' => 'Facebook', 'icon' => 'actions-brand-facebook', 'prefix' => 'https://www.facebook.com/'],
                ['value' => 'youtube', 'label' => 'YouTube', 'icon' => 'actions-brand-youtube', 'prefix' => 'https://www.youtube.com/@'],
                ['value' => 'discord', 'label' => 'Discord', 'icon' => 'actions-brand-discord', 'prefix' => 'https://discord.gg/'],
                ['value' => 'slack', 'label' => 'Slack', 'icon' => 'actions-brand-slack', 'prefix' => 'https://'],
            ],
            'members' => [
                ['username' => 'jane.doe', 'role' => 'admin'],
                ['username' => 'lukas.berger', 'role' => 'member'],
            ],
            'memberRoles' => [
                ['value' => 'admin', 'label' => 'Administrator'],
                ['value' => 'member', 'label' => 'Member'],
            ],
            'links' => [
                ['type' => 'web', 'value' => 'typo3.com', 'highlight' => true],
                ['type' => 'github', 'value' => 'jane-doe', 'highlight' => false],
            ],
            'membershipTypes' => [
                [
                    'value' => 'personal',
                    'title' => 'Personal Membership',
                    'text' => 'Support TYPO3 as an individual and become part of the global Open Source community.',
                    'checked' => true,
                    'path' => 'M320 320C373 320 416 277 416 224C416 171 373 128 320 128C267 128 224 171 224 224C224 277 267 320 320 320zM320 160C355.3 160 384 188.7 384 224C384 259.3 355.3 288 320 288C284.7 288 256 259.3 256 224C256 188.7 284.7 160 320 160zM192 544L448 544C465.7 544 480 529.7 480 512C480 459 437 416 384 416L256 416C203 416 160 459 160 512C160 529.7 174.3 544 192 544zM256 384L384 384C454.7 384 512 441.3 512 512C512 547.3 483.3 576 448 576L192 576C156.7 576 128 547.3 128 512C128 441.3 185.3 384 256 384z',
                ],
                [
                    'value' => 'organization',
                    'title' => 'Organization Membership',
                    'text' => 'Back TYPO3 as an organization and boost your brand in the global Open Source community.',
                    'checked' => false,
                    'path' => 'M192 96C174.3 96 160 110.3 160 128L160 512C160 529.7 174.3 544 192 544L256 544L256 464C256 437.5 277.5 416 304 416L336 416C362.5 416 384 437.5 384 464L384 544L448 544C465.7 544 480 529.7 480 512L480 128C480 110.3 465.7 96 448 96L192 96zM288 544L352 544L352 464C352 455.2 344.8 448 336 448L304 448C295.2 448 288 455.2 288 464L288 544zM256 576L192 576C156.7 576 128 547.3 128 512L128 128C128 92.7 156.7 64 192 64L448 64C483.3 64 512 92.7 512 128L512 512C512 547.3 483.3 576 448 576L256 576zM352 192C352 183.2 359.2 176 368 176L384 176C392.8 176 400 183.2 400 192L400 208C400 216.8 392.8 224 384 224L368 224C359.2 224 352 216.8 352 208L352 192zM368 288L384 288C392.8 288 400 295.2 400 304L400 320C400 328.8 392.8 336 384 336L368 336C359.2 336 352 328.8 352 320L352 304C352 295.2 359.2 288 368 288zM240 192C240 183.2 247.2 176 256 176L272 176C280.8 176 288 183.2 288 192L288 208C288 216.8 280.8 224 272 224L256 224C247.2 224 240 216.8 240 208L240 192zM256 288L272 288C280.8 288 288 295.2 288 304L288 320C288 328.8 280.8 336 272 336L256 336C247.2 336 240 328.8 240 320L240 304C240 295.2 247.2 288 256 288z',
                ],
            ],
            'categories' => ['All categories', 'Backend', 'Frontend', 'Indexed Search', 'DataHandler'],
            'forgeCategories' => [
                ['value' => 'Accessibility', 'checked' => false],
                ['value' => 'Authentication', 'checked' => false],
                ['value' => 'Backend API', 'checked' => false],
                ['value' => 'Backend JavaScript', 'checked' => false],
                ['value' => 'Backend User Interface', 'checked' => true],
                ['value' => 'Caching', 'checked' => false],
                ['value' => 'Composer', 'checked' => false],
                ['value' => 'Content Rendering', 'checked' => false],
                ['value' => 'Database API (Doctrine DBAL)', 'checked' => false],
                ['value' => 'DataHandler aka TCEmain', 'checked' => false],
                ['value' => 'Documentation', 'checked' => false],
                ['value' => 'Extension Manager', 'checked' => false],
                ['value' => 'File Abstraction Layer (FAL)', 'checked' => false],
                ['value' => 'Fluid', 'checked' => true],
                ['value' => 'Form Framework', 'checked' => false],
                ['value' => 'Frontend', 'checked' => false],
                ['value' => 'Indexed Search', 'checked' => false],
                ['value' => 'Install Tool', 'checked' => false],
                ['value' => 'Link Handling, Site Handling & Routing', 'checked' => false],
                ['value' => 'Localization', 'checked' => false],
                ['value' => 'Miscellaneous', 'checked' => false],
                ['value' => 'Page Tree', 'checked' => true],
                ['value' => 'Performance', 'checked' => false],
                ['value' => 'RTE (rich text editor)', 'checked' => false],
                ['value' => 'Scheduler', 'checked' => false],
                ['value' => 'Security', 'checked' => false],
                ['value' => 'TCA', 'checked' => false],
                ['value' => 'TypoScript', 'checked' => false],
                ['value' => 'Workspaces', 'checked' => false],
            ],
            'countries' => [
                ['value' => 'AT', 'label' => 'Austria'],
                ['value' => 'DE', 'label' => 'Germany'],
                ['value' => 'CH', 'label' => 'Switzerland'],
            ],
            'topics' => ['Fluid', 'Extbase', 'Site handling'],
            // The tag inputs side by side: one tag, and so many that they wrap
            'topicsMany' => ['Fluid', 'Extbase', 'Site handling', 'Backend', 'Frontend', 'Install Tool', 'Indexed Search', 'Workspaces', 'Scheduler', 'Redirects'],
            // The core types of Symfony, rendered as real forms through the
            // form theme of the bundle: every type with each of its widgets
            // and options that change the markup, see FormThemeTest.
            'symfonyText' => [
                ['name' => 'title', 'type' => 'Text', 'data' => 'TYPO3 Developer Days', 'options' => ['label' => 'Text']],
                ['name' => 'email', 'type' => 'Email', 'data' => 'jane.doe@example.com', 'options' => ['help' => 'An address with an @ and a domain, such as jane.doe@example.com.', 'label' => 'Email']],
                ['name' => 'website', 'type' => 'Url', 'data' => 'https://typo3.org', 'options' => ['help' => 'A full address with https://.', 'label' => 'Url', 'default_protocol' => null]],
                ['name' => 'phone', 'type' => 'Tel', 'data' => '+49 211 20 54 36 0', 'options' => ['help' => 'With the country code, such as +49.', 'label' => 'Tel']],
                ['name' => 'query', 'type' => 'Search', 'data' => 'Extbase', 'options' => ['label' => 'Search']],
                ['name' => 'password', 'type' => 'Password', 'options' => ['label' => 'Password']],
                ['name' => 'participants', 'type' => 'Integer', 'data' => 12, 'options' => ['help' => 'A whole number; the arrows of the browser count up and down.', 'label' => 'Integer']],
                ['name' => 'rating', 'type' => 'Number', 'data' => 4.5, 'options' => ['help' => 'Decimals with a point, one decimal place.', 'label' => 'Number', 'scale' => 1]],
                ['name' => 'ratingHtml5', 'type' => 'Number', 'data' => 4.5, 'options' => ['help' => 'The browser checks the number and offers arrows.', 'label' => 'Number, html5', 'html5' => true, 'scale' => 1]],
                ['name' => 'volume', 'type' => 'Range', 'data' => 40, 'options' => ['help' => 'From 0 to 100.', 'label' => 'Range', 'attr' => ['min' => 0, 'max' => 100]]],
                ['name' => 'color', 'type' => 'Color', 'data' => '#ed6d05', 'options' => ['label' => 'Color']],
                ['name' => 'description', 'type' => 'Textarea', 'data' => 'Three days of talks and workshops.', 'options' => ['label' => 'Textarea']],
                ['name' => 'token', 'type' => 'Hidden', 'data' => 'a1b2c3'],
            ],
            'symfonyAddons' => [
                ['name' => 'estimatedCost', 'type' => 'Money', 'data' => 250, 'options' => ['help' => 'The amount in euros, with two decimal places.', 'label' => 'Money, EUR', 'currency' => 'EUR']],
                ['name' => 'fee', 'type' => 'Money', 'data' => 99, 'options' => ['help' => 'The amount in US dollars.', 'label' => 'Money, USD', 'currency' => 'USD']],
                ['name' => 'costHtml5', 'type' => 'Money', 'data' => 250, 'options' => ['help' => 'The browser checks the number and offers arrows.', 'label' => 'Money, html5', 'currency' => 'EUR', 'html5' => true]],
                ['name' => 'plainCost', 'type' => 'Money', 'data' => 40, 'options' => ['label' => 'Money without a currency', 'currency' => false]],
                ['name' => 'share', 'type' => 'Percent', 'data' => 0.25, 'options' => ['help' => 'Stored from 0 to 1, shown from 0 to 100: 25 is a quarter.', 'label' => 'Percent']],
                ['name' => 'shareInteger', 'type' => 'Percent', 'data' => 25, 'options' => ['help' => 'A whole number from 0 to 100.', 'label' => 'Percent, integer, html5', 'type' => 'integer', 'html5' => true]],
                ['name' => 'plainShare', 'type' => 'Percent', 'data' => 0.25, 'options' => ['label' => 'Percent without a symbol', 'symbol' => false]],
            ],
            'symfonyChoices' => [
                ['name' => 'country', 'type' => 'Choice', 'data' => 'DE', 'options' => ['label' => 'Choice', 'choices' => ['Germany' => 'DE', 'Austria' => 'AT', 'Switzerland' => 'CH']]],
                ['name' => 'countryPlaceholder', 'type' => 'Choice', 'options' => ['help' => 'Optional: the placeholder stands for no choice.', 'label' => 'Choice with a placeholder', 'placeholder' => 'Choose a country', 'required' => false, 'choices' => ['Germany' => 'DE', 'Austria' => 'AT', 'Switzerland' => 'CH']]],
                ['name' => 'countryGroups', 'type' => 'Choice', 'data' => 'AT', 'options' => ['help' => 'The preferred choice stands above the groups.', 'label' => 'Choice with groups and preferred choices', 'preferred_choices' => ['DE'], 'choices' => ['Europe' => ['Germany' => 'DE', 'Austria' => 'AT'], 'America' => ['Canada' => 'CA', 'United States' => 'US']]]],
                ['name' => 'topicsSelect', 'type' => 'Choice', 'data' => ['fluid', 'sites'], 'options' => ['help' => 'Hold Ctrl or Cmd to pick more than one.', 'label' => 'Choice, multiple', 'multiple' => true, 'choices' => ['Fluid' => 'fluid', 'Extbase' => 'extbase', 'Site handling' => 'sites']]],
                ['name' => 'role', 'type' => 'Choice', 'data' => 'member', 'options' => ['label' => 'Choice, expanded', 'expanded' => true, 'choices' => ['Administrator' => 'admin', 'Member' => 'member']]],
                ['name' => 'topics', 'type' => 'Choice', 'data' => ['fluid'], 'options' => ['label' => 'Choice, expanded and multiple', 'expanded' => true, 'multiple' => true, 'choices' => ['Fluid' => 'fluid', 'Extbase' => 'extbase', 'Site handling' => 'sites']]],
                ['name' => 'timezone', 'type' => 'Timezone', 'data' => 'Europe/Berlin', 'options' => ['label' => 'Timezone']],
            ],
            'symfonyDates' => [
                ['name' => 'date', 'type' => 'Date', 'data' => '2026-03-12', 'options' => ['label' => 'Date', 'widget' => 'single_text', 'input' => 'string']],
                ['name' => 'dateChoice', 'type' => 'Date', 'data' => '2026-03-12', 'options' => ['help' => 'The years 2026 and 2027 only.', 'label' => 'Date, choice', 'widget' => 'choice', 'input' => 'string', 'years' => [2026, 2027]]],
                ['name' => 'dateText', 'type' => 'Date', 'data' => '2026-03-12', 'options' => ['help' => 'Month, day and year as numbers.', 'label' => 'Date, text', 'widget' => 'text', 'input' => 'string']],
                ['name' => 'birthday', 'type' => 'Birthday', 'data' => '1990-05-17', 'options' => ['label' => 'Birthday', 'widget' => 'single_text', 'input' => 'string']],
                ['name' => 'time', 'type' => 'Time', 'data' => '09:30:00', 'options' => ['label' => 'Time', 'widget' => 'single_text', 'input' => 'string']],
                ['name' => 'timeChoice', 'type' => 'Time', 'data' => '09:30:00', 'options' => ['label' => 'Time, choice', 'widget' => 'choice', 'input' => 'string']],
                ['name' => 'timeSeconds', 'type' => 'Time', 'data' => '09:30:15', 'options' => ['label' => 'Time, choice with seconds', 'widget' => 'choice', 'input' => 'string', 'with_seconds' => true]],
                ['name' => 'timeHours', 'type' => 'Time', 'data' => '09:00:00', 'options' => ['label' => 'Time, choice of hours only', 'widget' => 'choice', 'input' => 'string', 'with_minutes' => false]],
                ['name' => 'timeText', 'type' => 'Time', 'data' => '09:30:00', 'options' => ['help' => 'Hours from 0 to 23, minutes from 0 to 59.', 'label' => 'Time, text', 'widget' => 'text', 'input' => 'string']],
                ['name' => 'start', 'type' => 'DateTime', 'data' => '2026-03-12 09:30:00', 'options' => ['label' => 'DateTime', 'widget' => 'single_text', 'input' => 'string']],
                ['name' => 'startChoice', 'type' => 'DateTime', 'data' => '2026-03-12 09:30:00', 'options' => ['label' => 'DateTime, choice', 'widget' => 'choice', 'input' => 'string', 'years' => [2026, 2027]]],
                ['name' => 'startText', 'type' => 'DateTime', 'data' => '2026-03-12 09:30:00', 'options' => ['help' => 'The date as numbers, the time from 00:00 to 23:59.', 'label' => 'DateTime, text', 'date_widget' => 'text', 'time_widget' => 'text', 'input' => 'string']],
                ['name' => 'week', 'type' => 'Week', 'data' => '2026-W11', 'options' => ['help' => 'An ISO week: week 1 holds the first Thursday of the year.', 'label' => 'Week', 'widget' => 'single_text', 'input' => 'string']],
                ['name' => 'weekChoice', 'type' => 'Week', 'data' => '2026-W11', 'options' => ['help' => 'The years 2026 and 2027, weeks 1 to 53.', 'label' => 'Week, choice', 'widget' => 'choice', 'input' => 'string', 'years' => [2026, 2027]]],
                ['name' => 'weekText', 'type' => 'Week', 'data' => '2026-W11', 'options' => ['help' => 'The year and the week from 1 to 53.', 'label' => 'Week, text', 'widget' => 'text', 'input' => 'string']],
                ['name' => 'duration', 'type' => 'DateInterval', 'data' => 'P1M14D', 'options' => ['help' => 'Months and days; the form stores them as P1M14D.', 'label' => 'DateInterval', 'input' => 'string', 'with_years' => false, 'with_days' => true]],
                ['name' => 'durationInteger', 'type' => 'DateInterval', 'data' => 'P1M14D', 'options' => ['label' => 'DateInterval, integer', 'widget' => 'integer', 'input' => 'string', 'with_years' => false, 'with_days' => true]],
                ['name' => 'durationText', 'type' => 'DateInterval', 'data' => 'P1Y2M0D', 'options' => ['help' => 'Years, months and days as numbers.', 'label' => 'DateInterval, text', 'widget' => 'text', 'input' => 'string']],
                ['name' => 'durationSingle', 'type' => 'DateInterval', 'data' => 'P0Y1M14D', 'options' => ['help' => 'An ISO 8601 duration, such as P1M14D for one month and 14 days.', 'label' => 'DateInterval, single_text', 'widget' => 'single_text', 'input' => 'string']],
            ],
            'symfonyChecks' => [
                ['name' => 'accept', 'type' => 'Checkbox', 'data' => true, 'options' => ['label' => 'Checkbox']],
                ['name' => 'single', 'type' => 'Radio', 'data' => true, 'options' => ['label' => 'Radio']],
                ['name' => 'receipt', 'type' => 'File', 'options' => ['label' => 'File', 'required' => false]],
                ['name' => 'attachments', 'type' => 'File', 'options' => ['help' => 'Hold Ctrl or Cmd to pick more than one file.', 'label' => 'File, multiple', 'required' => false, 'multiple' => true]],
            ],
            'symfonyCompound' => [
                ['name' => 'newPassword', 'type' => 'Repeated', 'options' => ['help' => 'Type the same password twice.', 'type' => 'Symfony\Component\Form\Extension\Core\Type\PasswordType', 'first_options' => ['label' => 'Repeated: password'], 'second_options' => ['label' => 'Repeat the password']]],
                ['name' => 'tags', 'type' => 'Collection', 'data' => ['Fluid', 'Extbase'], 'options' => ['help' => 'Add and Remove change the entries; the new entry comes from the prototype.', 'label' => 'Collection', 'allow_add' => true, 'allow_delete' => true, 'entry_options' => ['label' => false]]],
            ],
            'symfonyButtons' => [
                ['name' => 'save', 'type' => 'Submit', 'options' => ['label' => 'Submit']],
                ['name' => 'reset', 'type' => 'Reset', 'options' => ['label' => 'Reset']],
                ['name' => 'more', 'type' => 'Button', 'options' => ['label' => 'Button']],
                ['name' => 'delete', 'type' => 'Submit', 'options' => ['label' => 'Submit, other class', 'attr' => ['class' => 'btn-danger']]],
            ],
            'bundleTypes' => [
                ['name' => 'logo', 'type' => 'FileUpload', 'options' => ['label' => 'FileUpload', 'hint' => 'JPG, PNG or SVG, 2 MB at most.', 'max_size' => 2097152, 'required' => false]],
                ['name' => 'photo', 'type' => 'FileUpload', 'options' => ['help' => 'The script shows the picked image in the circle.', 'label' => 'FileUpload, avatar', 'variant' => 'avatar', 'required' => false]],
                ['name' => 'extension', 'type' => 'Datalist', 'data' => 'powermail', 'options' => ['help' => 'Type to see the suggestions: news, powermail, solr, container or mask. Any other word is valid, too.', 'label' => 'Datalist', 'required' => false, 'choices' => ['news', 'powermail', 'solr', 'container', 'mask']]],
                ['name' => 'organization', 'type' => 'RemoteDatalist', 'options' => ['help' => 'Type at least 3 letters, such as "typo3" or "example": the results come from the search of the styleguide. Pick one to see it below.', 'label' => 'RemoteDatalist', 'required' => false, 'source_url' => $searchUrl, 'search_placeholder' => 'Enter any term to search for title, VAT ID, or domain of all organizations.']],
                ['name' => 'targetOrganization', 'type' => 'RemoteDatalist', 'data' => '1f0c5a8e-3b7d-4e2a-9c61-7d2b8e4f0a13', 'options' => ['help' => 'An organization is picked: the cross clears it.', 'label' => 'RemoteDatalist, picked', 'required' => false, 'source_url' => $searchUrl, 'preview_value' => 'TYPO3 GmbH - info@typo3.com - DE815428935', 'search_placeholder' => 'Enter any term to search for title, VAT ID, or domain of all organizations.']],
                ['name' => 'cancel', 'type' => 'LinkButton', 'options' => ['label' => 'LinkButton', 'url' => '#']],
            ],
            'symfonyStates' => [
                ['name' => 'required', 'type' => 'Text', 'options' => ['label' => 'Required']],
                ['name' => 'optional', 'type' => 'Text', 'options' => ['label' => 'Optional', 'required' => false]],
                ['name' => 'help', 'type' => 'Text', 'options' => ['label' => 'With help', 'help' => 'Shown below the field.']],
                ['name' => 'disabled', 'type' => 'Text', 'data' => 'Locked', 'options' => ['label' => 'Disabled', 'disabled' => true]],
                ['name' => 'invalid', 'type' => 'Text', 'error' => 'This value should not be blank.', 'options' => ['label' => 'Invalid', 'help' => 'Shown below the error.']],
                ['name' => 'invalidMoney', 'type' => 'Money', 'data' => 0, 'error' => 'The amount must be greater than 0.', 'options' => ['label' => 'Invalid money', 'currency' => 'EUR']],
                ['name' => 'invalidPercent', 'type' => 'Percent', 'data' => 1.2, 'error' => 'The share must be 100 % at most.', 'options' => ['label' => 'Invalid percent']],
                ['name' => 'invalidChoice', 'type' => 'Choice', 'error' => 'Please choose a country.', 'options' => ['label' => 'Invalid choice', 'placeholder' => 'Choose a country', 'choices' => ['Germany' => 'DE', 'Austria' => 'AT']]],
                ['name' => 'invalidExpanded', 'type' => 'Choice', 'error' => 'Please choose a role.', 'options' => ['label' => 'Invalid choice, expanded', 'expanded' => true, 'choices' => ['Administrator' => 'admin', 'Member' => 'member']]],
                ['name' => 'invalidDate', 'type' => 'Date', 'data' => '2026-03-12', 'error' => 'The date must be in the future.', 'options' => ['label' => 'Invalid date, choice', 'widget' => 'choice', 'input' => 'string', 'years' => [2026, 2027]]],
                ['name' => 'invalidTime', 'type' => 'Time', 'data' => '09:30:00', 'error' => 'The time must be in the future.', 'options' => ['label' => 'Invalid time, choice', 'widget' => 'choice', 'input' => 'string']],
                ['name' => 'invalidCheckbox', 'type' => 'Checkbox', 'error' => 'Please accept the terms.', 'options' => ['label' => 'Invalid checkbox']],
                ['name' => 'invalidFile', 'type' => 'File', 'error' => 'Please choose a PDF file.', 'options' => ['label' => 'Invalid file']],
                ['name' => 'disabledMoney', 'type' => 'Money', 'data' => 250, 'options' => ['label' => 'Disabled money', 'currency' => 'EUR', 'disabled' => true]],
                ['name' => 'disabledChoice', 'type' => 'Choice', 'data' => 'member', 'options' => ['label' => 'Disabled choice, expanded', 'disabled' => true, 'expanded' => true, 'choices' => ['Administrator' => 'admin', 'Member' => 'member']]],
                ['name' => 'disabledCheckbox', 'type' => 'Checkbox', 'data' => true, 'options' => ['label' => 'Disabled checkbox', 'disabled' => true]],
            ],
            'examDate' => '2026-03-12',
            'examStart' => '2026-03-12T09:30:00',
            'bar' => [
                'updated' => 'Updated 14:32',
                'views' => [
                    ['label' => 'Issues', 'active' => true],
                    ['label' => 'Reviews', 'active' => false],
                ],
                'sorts' => ['Last update', 'Priority', 'Number'],
            ],
            'frames' => [
                [
                    'id' => 'description',
                    'label' => 'Description',
                    'hint' => 'A short summary of the change and which part of the Core it affects.',
                    'lines' => ['The method :php:`PageRepository->getMenu()` now returns the pages', 'in the order of the page tree.'],
                ],
                [
                    'id' => 'migration',
                    'label' => 'Migration',
                    'hint' => 'How to cope with the change, ideally with code examples before and after.',
                    'lines' => [],
                ],
            ],
        ];
    }
}
