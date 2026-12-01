<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class UserDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'user';
    }

    public function getData(): array
    {
        return [
            'users' => [
                ['name' => 'Jane Doe', 'url' => '#', 'role' => 'Author'],
                ['name' => 'Lukas Berger', 'url' => '#', 'role' => 'Reviewer'],
                ['name' => 'Mira Svensson', 'url' => null, 'role' => 'Assignee'],
            ],
        ];
    }
}
