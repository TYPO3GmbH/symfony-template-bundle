<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;
use T3G\Bundle\TemplateBundle\ThemeConstants;

final class CardDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'card';
    }

    public function getData(): array
    {
        return [
            'colors' => ThemeConstants::getThemeColors(),
            'cards' => [
                [
                    'title' => 'Extension compatibility for TYPO3 14.0',
                    'text' => 'Extension authors can now check their code against the 14.0 sprint release. The upgrade guide lists every breaking change that affects extensions, together with the matching Rector rule.',
                ],
                [
                    'title' => 'Faster indexing in Indexed Search',
                    'text' => 'Pages are now indexed in smaller batches, so the scheduler task no longer runs into the PHP memory limit on large installations.',
                ],
            ],
        ];
    }
}
