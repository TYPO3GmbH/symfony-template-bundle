<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class DialogDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'dialog';
    }

    public function getData(): array
    {
        return [
            'search' => [
                'label' => 'Search reviews and issues',
                'help' => 'Words find the open ones, a number the issue and the change with it.',
            ],
            'previews' => SearchFieldDataProvider::PREVIEWS,
            'confirm' => [
                'title' => 'Delete the sprint "Code Sprint 2026"?',
                'text' => 'The sprint and its board are gone for good.',
            ],
            'confirmTone' => [
                'title' => 'Run "forger:sync:gerrit" now?',
                'text' => 'The job is queued and starts within a minute.',
                'action' => 'Run now',
            ],
            'modal' => [
                'title' => 'Rotate access token',
                'label' => 'Production',
                'text' => 'Rotating issues a new access token and immediately invalidates the current one. Every installation still using the current access token loses access until it is updated with the new one. This cannot be undone.',
            ],
        ];
    }
}
