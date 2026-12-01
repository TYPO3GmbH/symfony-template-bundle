<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class IconPickerDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'iconpicker';
    }

    public function getData(): array
    {
        return [
            'current' => 'actions-rocket',
            'icons' => [
                'actions-accessibility', 'actions-alarm', 'actions-archive', 'actions-bolt', 'actions-book',
                'actions-brand-github', 'actions-debug', 'actions-calendar', 'actions-chart-bar', 'actions-check-circle',
                'actions-clock', 'actions-cloud', 'actions-code', 'actions-code-pull-request', 'actions-cog',
                'actions-database', 'actions-document', 'actions-exclamation-triangle', 'actions-eye', 'actions-filter',
                'actions-flag', 'actions-folder', 'actions-globe', 'actions-heart', 'actions-history',
                'actions-image', 'actions-key', 'actions-translate', 'actions-lightbulb', 'actions-link',
                'actions-lock', 'actions-map', 'actions-bullhorn', 'actions-rocket', 'actions-search',
                'actions-shield', 'actions-star', 'actions-tag', 'actions-user', 'actions-users',
            ],
        ];
    }
}
