<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleReportissueDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/reportissue';
    }

    public function getData(): array
    {
        return [
            'query' => '',
            'kind' => 'bug',
            'kinds' => [
                ['value' => 'bug', 'label' => 'Something is broken', 'text' => '', 'icon' => 'actions-debug'],
                ['value' => 'feature', 'label' => 'An idea for something new', 'text' => '', 'icon' => 'actions-lightbulb'],
            ],
            'steps' => ['Describe it', 'Check known issues', 'Report it in Forge'],
            'current' => 1,
            'total' => 7,
            // The known issues only appear once a search was made.
            'matches' => [],
            'checklist' => [
                'The TYPO3 and PHP version',
                'The steps to reproduce it',
                'What you expected, and what happened',
                'A screenshot or the error message',
            ],
        ];
    }
}
