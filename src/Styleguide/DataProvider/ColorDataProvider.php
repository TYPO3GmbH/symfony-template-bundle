<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ColorDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'color';
    }

    public function getData(): array
    {
        return [
            'tones' => ['neutral', 'info', 'teal', 'success', 'warning', 'orange', 'danger', 'purple', 'dark'],
            'palette' => [
                [
                    'title' => 'Roles',
                    'description' => 'What a color is for: text from the strongest to the lightest, links, grounds, lines and the color of a state.',
                    'tokens' => ['--text', '--text-muted', '--text-faint', '--link', '--link-hover', '--surface', '--surface-2', '--surface-3', '--line', '--line-strong', '--line-overlay', '--active', '--on-active', '--active-hover', '--active-strong', '--active-line', '--active-soft', '--active-soft-hover', '--checked'],
                ],
                [
                    'title' => 'Theme colors',
                    'description' => 'The colors of buttons, alerts and badges, as Bootstrap sets them.',
                    'tokens' => ['--bs-primary', '--bs-secondary', '--bs-success', '--bs-info', '--bs-warning', '--bs-danger', '--bs-notice', '--bs-default', '--bs-lighter', '--bs-light', '--bs-dark', '--bs-darker'],
                ],
                [
                    'title' => 'Grays',
                    'description' => 'From white to black in steps of ten percent.',
                    'tokens' => ['--bs-white', '--bs-gray-100', '--bs-gray-200', '--bs-gray-300', '--bs-gray-400', '--bs-gray-500', '--bs-gray-600', '--bs-gray-700', '--bs-gray-800', '--bs-gray-900', '--bs-black'],
                ],
                [
                    'title' => 'Charts',
                    'description' => 'The colors of the data of charts: one per series, and three steps of blue for a sequence.',
                    'tokens' => ['--chart-1', '--chart-2', '--chart-3', '--chart-4', '--chart-5', '--chart-6', '--chart-7', '--chart-8', '--chart-seq-1', '--chart-seq-2', '--chart-seq-3'],
                ],
            ],
            'groups' => [
                [
                    'title' => 'Brand',
                    'description' => 'The orange of the brand and the dark neutral beside it. Orange is the same combination under the name of its color.',
                    'colors' => ['primary', 'orange', 'secondary'],
                ],
                [
                    'title' => 'Neutrals',
                    'description' => 'White and the grays, from the lightest to the darkest.',
                    'colors' => ['white', 'lighter', 'stone', 'light', 'dark', 'darker'],
                ],
                [
                    'title' => 'Strong colors',
                    'description' => 'The colors of typo3.com as a fill, with white text and white links.',
                    'colors' => ['blue', 'red', 'green', 'violet'],
                ],
                [
                    'title' => 'Soft colors',
                    'description' => 'The same colors as a tint, with dark text and links in a dark accent of the color.',
                    'colors' => ['orange-soft', 'blue-soft', 'red-soft', 'green-soft', 'violet-soft'],
                ],
            ],
        ];
    }
}
