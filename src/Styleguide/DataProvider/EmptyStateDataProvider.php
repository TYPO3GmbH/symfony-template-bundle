<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class EmptyStateDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'emptystate';
    }

    public function getData(): array
    {
        return [
            'empty' => [
                'title' => 'No issues found',
                'user' => 'Jane Doe',
                'button' => 'Add an interest',
            ],
            'plain' => 'All done',
            'inline' => [
                'title' => 'No reviews yet',
                'hint' => 'Changes for Indexed Search show up here as soon as someone pushes one.',
            ],
        ];
    }
}
