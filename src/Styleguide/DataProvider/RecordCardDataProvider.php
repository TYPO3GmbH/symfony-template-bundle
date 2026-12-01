<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class RecordCardDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'recordcard';
    }

    public function getData(): array
    {
        return [
            'cards' => [
                [
                    'label' => 'Lift stored documents and write the activity stream', 'command' => 'app:import:backfill',
                    'status' => 'Overdue', 'tone' => 'danger', 'state' => 'danger',
                    'facts' => [['label' => 'Last start', 'value' => '2 min ago'], ['label' => 'Last success', 'value' => '1 h 12 min ago'], ['label' => 'Schedule', 'value' => 'every 5 minutes'], ['label' => 'Failed', 'value' => '14 of 500']],
                ],
                [
                    'label' => 'Update Forge issues', 'command' => 'app:import:forge',
                    'status' => 'Success with warnings', 'tone' => 'warning', 'state' => 'selected',
                    'facts' => [['label' => 'Last start', 'value' => '2 min ago'], ['label' => 'Last success', 'value' => '2 min ago'], ['label' => 'Schedule', 'value' => 'every 5 minutes'], ['label' => 'Failed', 'value' => '2 of 500']],
                ],
                [
                    'label' => 'Find missing backports', 'command' => 'app:backports',
                    'status' => 'Success', 'tone' => 'success', 'state' => null,
                    'facts' => [['label' => 'Last start', 'value' => '2 min ago'], ['label' => 'Last success', 'value' => '2 min ago'], ['label' => 'Schedule', 'value' => 'every 5 minutes'], ['label' => 'Failed', 'value' => '0 of 500']],
                ],
            ],
            'running' => [
                'label' => 'Update Gerrit changes', 'command' => 'app:import:review',
                'facts' => [['label' => 'Started', 'value' => '11 min ago at 10:31'], ['label' => 'Heartbeat', 'value' => '9 s ago'], ['label' => 'Documents', 'value' => '7,412'], ['label' => 'Warnings', 'value' => '0']],
            ],
        ];
    }
}
