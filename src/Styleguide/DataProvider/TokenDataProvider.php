<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class TokenDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'token';
    }

    public function getData(): array
    {
        return [
            'sample' => 'The quick brown fox jumps over the lazy dog',
            'fontSizes' => ['4xl', '3xl', '2xl', 'xl', 'lg', 'md', 'base', 'sm', 'xs', '2xs', '3xs'],
            'headings' => ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'],
            'fontWeights' => ['normal', 'medium', 'semibold', 'bold'],
            'fontFamilies' => [
                ['token' => '--bs-font-sans-serif', 'sample' => 'The quick brown fox jumps over the lazy dog'],
                ['token' => '--bs-font-monospace', 'sample' => 'const quick = "brown fox";'],
            ],
            'radii' => ['--bs-border-radius-sm', '--bs-border-radius', '--bs-border-radius-lg', '--bs-border-radius-pill'],
            'shadows' => [
                ['token' => '--box-shadow-card', 'use' => 'Cards'],
                ['token' => '--bs-box-shadow-sm', 'use' => 'Panels and images'],
                ['token' => '--bs-box-shadow', 'use' => 'Dropdowns and menus'],
                ['token' => '--bs-box-shadow-lg', 'use' => 'Dialogs'],
            ],
        ];
    }
}
