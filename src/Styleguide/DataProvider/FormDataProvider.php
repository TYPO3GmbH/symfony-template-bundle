<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class FormDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'form';
    }

    public function getData(): array
    {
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
