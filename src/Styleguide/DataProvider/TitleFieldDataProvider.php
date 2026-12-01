<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class TitleFieldDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'titlefield';
    }

    public function getData(): array
    {
        return [
            'name' => 'Sprint 2026-48',
            'summary' => '24% done · 12 of 50 issues',
            'placeholder' => 'Name of the board',
            'error' => 'The name was not saved.',
        ];
    }
}
