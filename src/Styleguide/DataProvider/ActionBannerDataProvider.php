<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ActionBannerDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'actionbanner';
    }

    public function getData(): array
    {
        return [
            'invite' => [
                'icon' => 'actions-heart',
                'strong' => 'Your change could be next.',
                'text' => 'Test a small change, fix a good first issue or confirm a bug.',
                'action' => 'Get involved',
            ],
            'tones' => [
                ['tone' => 'info', 'icon' => 'actions-certificate', 'strong' => 'Get certified.', 'text' => 'Show what you know with a TYPO3 certification.', 'action' => 'See the exams'],
                ['tone' => 'success', 'icon' => 'actions-check-circle', 'strong' => 'Your membership is active.', 'text' => 'Thank you for supporting the TYPO3 Association.', 'action' => 'Download badge'],
                ['tone' => 'purple', 'icon' => 'actions-shield', 'strong' => 'Still on TYPO3 10?', 'text' => 'Extended Long Term Support keeps it secure.', 'action' => 'Buy ELTS'],
            ],
        ];
    }
}
