<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ToastDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'toast';
    }

    public function getData(): array
    {
        return [
            'notes' => [
                ['tone' => 'info', 'text' => 'Search index is rebuilding in the background.'],
                ['tone' => 'success', 'text' => 'Issue #105432 was saved.'],
                ['tone' => 'danger', 'text' => 'The patch for #104981 could not be pushed to Gerrit.'],
            ],
        ];
    }
}
