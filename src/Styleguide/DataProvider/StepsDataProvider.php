<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class StepsDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'steps';
    }

    public function getData(): array
    {
        return [
            'steps' => [
                ['label' => 'Describe', 'state' => 'done'],
                ['label' => 'Check for duplicates', 'state' => 'current'],
                ['label' => 'Send', 'state' => null],
            ],
            'cards' => [
                ['icon' => 'actions-book', 'title' => 'Read the guides', 'text' => 'Learn how the TYPO3 core is developed before you start.', 'link' => 'To the guides'],
                ['icon' => 'actions-search', 'title' => 'Pick an issue', 'text' => 'Start with an issue marked as a good first issue.', 'link' => 'Find an issue'],
                ['icon' => 'actions-code', 'title' => 'Push a change', 'text' => 'Send your patch to Gerrit and add the issue number.', 'link' => 'Set up Gerrit'],
                ['icon' => 'actions-check', 'title' => 'Get it merged', 'text' => 'Reviewers test and vote until the change is merged.', 'link' => 'How reviews work'],
            ],
        ];
    }
}
