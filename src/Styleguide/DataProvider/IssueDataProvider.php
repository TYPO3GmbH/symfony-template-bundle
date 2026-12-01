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

final class IssueDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'issue';
    }

    public function getData(): array
    {
        return [
            'colors' => ThemeConstants::getIssueColors(),
            'issues' => [
                ['id' => 105432, 'title' => 'Form Framework: Finisher options are lost when duplicating a form', 'category' => 'Form Framework', 'status' => 'New', 'statusClass' => 'danger', 'color' => 'bug', 'assignee' => 'Lukas Berger', 'author' => 'Jane Doe', 'created' => '2 weeks ago', 'updated' => '3 hours ago'],
                ['id' => 104871, 'title' => 'Add dark mode support to the backend color scheme', 'category' => 'Backend', 'status' => 'In Progress', 'statusClass' => 'info', 'color' => 'feature', 'assignee' => 'Mira Svensson', 'author' => 'Jane Doe', 'created' => '3 months ago', 'updated' => 'yesterday'],
            ],
        ];
    }
}
