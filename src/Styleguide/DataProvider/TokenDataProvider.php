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
            'fontSizes' => ['5xl', '4xl', '3xl', '2xl', 'xl', 'lg', 'md', 'base', 'sm', 'xs', '2xs', '3xs'],
            'headings' => ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'],
            'fontWeights' => ['regular', 'medium', 'semibold', 'bold'],
            'fontFamilies' => [
                ['token' => '--font', 'sample' => 'The quick brown fox jumps over the lazy dog'],
                ['token' => '--font-mono', 'sample' => 'const quick = "brown fox";'],
            ],
            'leadings' => ['--leading', '--leading-snug', '--leading-tight', '--leading-solid'],
            'durations' => [
                ['token' => '--duration-fast', 'use' => 'Hover and focus'],
                ['token' => '--duration', 'use' => 'What opens and closes'],
                ['token' => '--duration-slow', 'use' => 'Large parts that move'],
            ],
            'panel' => [
                ['token' => '--panel-bg', 'use' => 'The ground'],
                ['token' => '--panel-border-width', 'use' => 'The width of the border, one thin line'],
                ['token' => '--panel-border-color', 'use' => 'The color of the border'],
                ['token' => '--panel-radius', 'use' => 'The radius'],
                ['token' => '--panel-shadow', 'use' => 'The shadow'],
                ['token' => '--panel-shadow-hover', 'use' => 'The shadow of a panel that is a link, under the pointer'],
            ],
            'pill' => [
                ['token' => '--pill-radius', 'use' => 'The radius of a status pill and a badge: round ends'],
                ['token' => '--pill-weight', 'use' => 'The weight of their text'],
                ['token' => '--pill-padding-x', 'use' => 'The room left and right of the text'],
                ['token' => '--badge-primary', 'use' => 'The ground of a badge in a color; there is one for every theme color'],
                ['token' => '--badge-primary-text', 'use' => 'The text on it'],
            ],
            'focus' => [
                ['token' => '--focus-default', 'use' => 'The color of the focus where nothing else is set: a darker shade of the blue of the states'],
                ['token' => '--focus-color', 'use' => 'The color of the focus; a background or a button in a color sets its own'],
                ['token' => '--focus-width', 'use' => 'How thick the ring is'],
                ['token' => '--focus-offset', 'use' => 'Its distance from the element'],
                ['token' => '--focus-offset-inset', 'use' => 'The same inside an element that clips'],
                ['token' => '--focus-field-width', 'use' => 'How wide the soft ring of a field is'],
            ],
            'spaces' => ['0', '1', '1-5', '2', '2-5', '3', '3-5', '4', '5', '6', '8', '10', '12', '16'],
            'radii' => ['--radius-sm', '--radius-md', '--radius-lg', '--radius-full'],
            'shadows' => [
                ['token' => '--elev-1', 'use' => 'Cards'],
                ['token' => '--elev-2', 'use' => 'Panels and images'],
                ['token' => '--elev-3', 'use' => 'Dropdowns and menus'],
                ['token' => '--elev-4', 'use' => 'Dialogs'],
            ],
        ];
    }
}
