<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class NoticeDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'notice';
    }

    public function getData(): array
    {
        return [
            'overdue' => [
                ['job' => 'Import Forge issues', 'detail' => 'Last start 3 h ago · last success 9 h ago · planned every hour'],
                ['job' => 'Sync Gerrit changes', 'detail' => 'Last start 40 min ago · last success 5 h ago · planned every 15 min'],
                ['job' => 'Rebuild Indexed Search', 'detail' => 'Last start 1 d ago · last success 2 d ago · planned daily'],
            ],
            'errors' => [
                'Issue #105432 has no category, Backend was assumed.',
                'The assignee Lukas Berger is not a member of the team.',
            ],
            'members' => 3,
            'pausedSince' => '09:41',
            'pausedBy' => 'Mira Svensson',
        ];
    }
}
