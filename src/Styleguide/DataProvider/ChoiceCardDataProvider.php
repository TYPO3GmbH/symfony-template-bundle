<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ChoiceCardDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'choicecard';
    }

    public function getData(): array
    {
        return [
            'choices' => [
                ['value' => 'everybody', 'icon' => 'actions-users', 'title' => 'Everybody', 'text' => 'Anyone who opens the board, also without a login.'],
                ['value' => 'restricted', 'icon' => 'actions-lock', 'title' => 'Restricted', 'text' => 'Only the people you pick, the managers and the admins.'],
            ],
            'types' => [
                ['icon' => 'actions-list', 'title' => 'Sprint board', 'text' => 'Issues of one sprint in columns.'],
                ['icon' => 'actions-chart-bar', 'title' => 'Release board', 'text' => 'Issues grouped by TYPO3 version, 13.4 or 14.0.'],
            ],
        ];
    }
}
