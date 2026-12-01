<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ChangeSizeDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'changesize';
    }

    public function getData(): array
    {
        return [
            'changes' => [
                ['added' => 3, 'removed' => 1],
                ['added' => 128, 'removed' => 40],
                ['added' => 26327, 'removed' => 696],
            ],
        ];
    }
}
