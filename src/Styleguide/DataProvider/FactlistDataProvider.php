<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class FactlistDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'factlist';
    }

    public function getData(): array
    {
        return [
            'facts' => [
                ['label' => 'Category', 'value' => 'Backend', 'url' => '#'],
                ['label' => 'Target version', 'value' => '14.0.0', 'url' => null],
                ['label' => 'Assignee', 'value' => 'Mira Svensson', 'url' => '#'],
                ['label' => 'Created', 'value' => '2026-03-14', 'url' => null],
            ],
            'status' => ['label' => 'In Progress', 'tone' => 'info'],
            'accounts' => [
                ['label' => 'TYPO3 account', 'link' => 'jdoe', 'text' => 'Jane Doe · last login here Nov 28, 2026', 'none' => null],
                ['label' => 'Forge', 'link' => 'forge:36415', 'text' => 'Jane Doe · 1,284 events, 2014–2026', 'none' => null],
                ['label' => 'Gerrit', 'link' => null, 'text' => null, 'none' => 'No account'],
            ],
            'tags' => ['cache', 'page tree', 'multi-language'],
            'links' => [
                ['label' => 'Forge issue #105432', 'url' => '#'],
                ['label' => 'Review 91234 on Gerrit', 'url' => '#'],
            ],
            'tiles' => [
                ['label' => 'Releases', 'text' => 'Every eight weeks a new minor version.'],
                ['label' => 'Support', 'text' => 'Three years for every LTS version.'],
                ['label' => 'Security', 'text' => 'Fixes for all supported versions.'],
            ],
            'smallFacts' => [
                ['label' => 'Last start', 'value' => '2 min ago'],
                ['label' => 'Last success', 'value' => '1 h 12 min ago'],
                ['label' => 'Schedule', 'value' => 'every 5 minutes', 'note' => 'next Mon 10:45'],
                ['label' => 'Failed', 'value' => '14 of 500'],
            ],
            'fitFacts' => [
                ['label' => 'Started', 'value' => '11 min ago', 'note' => 'at 10:31'],
                ['label' => 'Heartbeat', 'value' => '9 s ago'],
                ['label' => 'Documents', 'value' => '7,412'],
                ['label' => 'Warnings', 'value' => '0'],
            ],
        ];
    }
}
