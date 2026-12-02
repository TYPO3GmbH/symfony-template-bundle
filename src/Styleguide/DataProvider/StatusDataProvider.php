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

final class StatusDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'status';
    }

    public function getData(): array
    {
        return [
            'colors' => ThemeConstants::getStatusColors(),
            'tones' => ['neutral', 'info', 'teal', 'success', 'warning', 'orange', 'danger', 'purple', 'dark'],
            'issueStates' => [
                ['label' => 'New', 'tone' => 'danger'],
                ['label' => 'Accepted', 'tone' => 'teal'],
                ['label' => 'In Progress', 'tone' => 'info'],
                ['label' => 'Under Review', 'tone' => 'warning'],
                ['label' => 'Needs Feedback', 'tone' => 'purple'],
                ['label' => 'On Hold', 'tone' => 'neutral'],
                ['label' => 'Postponed', 'tone' => 'neutral'],
                ['label' => 'Resolved', 'tone' => 'success'],
                ['label' => 'Closed', 'tone' => 'dark'],
                ['label' => 'Rejected', 'tone' => 'neutral'],
            ],
            'gerritStates' => [
                ['label' => 'Ready', 'tone' => 'info'],
                ['label' => 'Work in progress', 'tone' => 'warning'],
                ['label' => 'Merged', 'tone' => 'success'],
                ['label' => 'Abandoned', 'tone' => 'neutral'],
                ['label' => 'Merge conflict', 'tone' => 'danger'],
            ],
            'votes' => [
                ['label' => 'CR +2', 'tone' => 'success', 'solid' => true],
                ['label' => 'CR +1', 'tone' => 'success', 'solid' => false],
                ['label' => 'CR 0', 'tone' => 'neutral', 'solid' => false],
                ['label' => 'CR -1', 'tone' => 'danger', 'solid' => false],
                ['label' => 'CR -2', 'tone' => 'danger', 'solid' => true],
            ],
            'marks' => [
                ['label' => 'Regression', 'tone' => 'orange'],
                ['label' => 'Good first issue', 'tone' => 'success'],
                ['label' => 'Security', 'tone' => 'danger'],
            ],
            'sizes' => [
                ['label' => 'Easy', 'tone' => 'success', 'solid' => false],
                ['label' => 'Normal', 'tone' => 'info', 'solid' => false],
                ['label' => 'Hard', 'tone' => 'warning', 'solid' => false],
                ['label' => 'Expert', 'tone' => 'orange', 'solid' => false],
                ['label' => 'Nightmare', 'tone' => 'danger', 'solid' => true],
                ['label' => 'Impossible', 'tone' => 'dark', 'solid' => true],
            ],
            'activities' => [
                ['label' => 'Fresh', 'tone' => 'success'],
                ['label' => 'Quiet', 'tone' => 'info'],
                ['label' => 'Stale', 'tone' => 'warning'],
                ['label' => 'Orphaned', 'tone' => 'danger'],
            ],
            'runs' => [
                ['label' => 'Running', 'tone' => 'info'],
                ['label' => 'Success', 'tone' => 'success'],
                ['label' => 'Warning', 'tone' => 'warning'],
                ['label' => 'Failed', 'tone' => 'danger'],
                ['label' => 'Cancelled', 'tone' => 'neutral'],
            ],
            'notedRuns' => [
                ['label' => 'Failed', 'tone' => 'danger', 'note' => 'exit 1', 'block' => false],
                ['label' => 'Interrupted', 'tone' => 'purple', 'note' => 'paused by mmuster', 'block' => true],
            ],
        ];
    }
}
