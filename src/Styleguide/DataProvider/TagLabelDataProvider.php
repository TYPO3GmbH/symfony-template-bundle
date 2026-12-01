<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class TagLabelDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'taglabel';
    }

    public function getData(): array
    {
        return [
            'types' => [
                ['label' => 'Bug', 'modifier' => 'bug'],
                ['label' => 'BUGFIX', 'modifier' => 'bugfix'],
                ['label' => 'Feature', 'modifier' => 'feature'],
                ['label' => 'Task', 'modifier' => 'task'],
                ['label' => 'Story', 'modifier' => 'story'],
                ['label' => 'Epic', 'modifier' => 'epic'],
            ],
            'branches' => ['main', '14.0', '13.4', '12.4'],
            'tags' => ['Backend', 'Frontend', 'Indexed Search', 'DataHandler'],
            'issue' => [
                'number' => 105432,
                'title' => 'DataHandler loses the sorting of translated records',
                'type' => 'bug',
                'typeLabel' => 'Bug',
                'category' => 'DataHandler',
                'backports' => ['13.4', '12.4'],
            ],
        ];
    }
}
