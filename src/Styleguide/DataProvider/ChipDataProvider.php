<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ChipDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'chip';
    }

    public function getData(): array
    {
        return [
            'states' => [
                ['label' => 'New', 'count' => 12, 'active' => true, 'closed' => false],
                ['label' => 'Under Review', 'count' => 4, 'active' => false, 'closed' => false],
                ['label' => 'Accepted', 'count' => 7, 'active' => false, 'closed' => false],
                ['label' => 'Needs Feedback', 'count' => 3, 'active' => true, 'closed' => false],
                ['label' => 'Closed', 'count' => 128, 'active' => false, 'closed' => true],
            ],
            'interests' => [
                ['label' => 'My interests', 'count' => 3, 'active' => false],
                ['label' => 'Documentation', 'count' => null, 'active' => true],
                ['label' => 'Fluid', 'count' => null, 'active' => false],
                ['label' => 'Page tree', 'count' => null, 'active' => false],
                ['label' => 'Everything', 'count' => null, 'active' => false],
            ],
            'trackers' => ['Bug', 'Feature', 'Task', 'Story', 'Epic'],
            'facts' => [
                ['label' => '1 hour', 'time' => true],
                ['label' => 'PHP, Twig', 'time' => false],
            ],
            'versions' => [
                ['value' => '12.4', 'checked' => false],
                ['value' => '13.4', 'checked' => true],
                ['value' => '14.0', 'checked' => true],
                ['value' => 'main', 'checked' => false],
            ],
            'categories' => [
                ['value' => 'backend', 'label' => 'Backend', 'checked' => true],
                ['value' => 'frontend', 'label' => 'Frontend', 'checked' => false],
                ['value' => 'indexed-search', 'label' => 'Indexed Search', 'checked' => false],
                ['value' => 'datahandler', 'label' => 'DataHandler', 'checked' => false],
            ],
            'trackerChoices' => [
                ['value' => 'bug', 'label' => 'Bug', 'checked' => true],
                ['value' => 'feature', 'label' => 'Feature', 'checked' => true],
                ['value' => 'task', 'label' => 'Task', 'checked' => false],
                ['value' => 'story', 'label' => 'Story', 'checked' => false],
                ['value' => 'epic', 'label' => 'Epic', 'checked' => false],
            ],
            'statusChoices' => [
                ['value' => 'new', 'label' => 'New', 'checked' => false],
                ['value' => 'accepted', 'label' => 'Accepted', 'checked' => false],
                ['value' => 'resolved', 'label' => 'Resolved', 'checked' => false],
                ['value' => 'closed', 'label' => 'Closed', 'checked' => true],
                ['value' => 'rejected', 'label' => 'Rejected', 'checked' => true],
            ],
            'statusSummary' => 'The board hides issues that are Closed or Rejected.',
        ];
    }
}
