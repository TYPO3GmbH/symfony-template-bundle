<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ActivityFeedDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'activityfeed';
    }

    public function getData(): array
    {
        $today = [
            $this->event('issue', 'actions-plus', 'Jane Doe', 'opened', 'Bug', 'Record list shows no pagination for translated records', 'Backend', '2026-12-01T10:42', '10:42', true),
            $this->event('change', 'actions-upload', 'Lukas Berger', 'uploaded patch set 3 to', 'Task', 'Migrate the search form to Fluid components', 'Indexed Search', '2026-12-01T09:15', '09:15', false, true),
            $this->event('issue', 'actions-comment', 'Mira Svensson', 'commented on', null, 'Copying a page with workspaces keeps the wrong language overlay', 'DataHandler', '2026-12-01T08:30', '08:30', false, true),
            $this->event('change', 'actions-check', 'Tomas Novak', 'merged', 'Bugfix', 'Fix the sitemap priority for hidden pages', 'Frontend', '2026-12-01T07:58', '07:58'),
        ];
        $yesterday = [
            $this->event('change', 'actions-approve', 'Anna Keller', 'voted +1 on', 'Feature', 'Add a content block for accessible image galleries', 'Frontend', '2026-11-30T17:20', '17:20'),
            $this->event('issue', 'actions-cog', 'TYPO3 Release Bot', 'changed the status of', null, 'Prepare the 13.4 release notes', 'Release', '2026-11-30T14:02', '14:02', false, false, true),
            $this->event('issue', 'actions-close', 'Jane Doe', 'closed', 'Task', 'Drop the deprecated TCA option in the file abstraction layer', 'Backend', '2026-11-30T11:45', '11:45'),
        ];

        return [
            'days' => [
                ['title' => 'Today', 'events' => $today],
                ['title' => 'Yesterday', 'events' => $yesterday],
            ],
            'states' => [
                $this->event('issue', 'actions-plus', 'Jane Doe', 'opened', null, 'A new event (.is-new)', 'Backend', '2026-12-01T10:42', 'just now', true) + ['state' => 'is-new'],
                $this->event('change', 'actions-comment', 'Lukas Berger', 'commented on', null, 'Since the last visit (.is-unseen)', 'Frontend', '2026-12-01T09:15', '09:15', false, true) + ['state' => 'is-unseen'],
                $this->event('issue', 'actions-cog', 'TYPO3 Release Bot', 'labelled', null, 'An automation (.is-bot)', 'Release', '2026-12-01T08:00', '08:00', false, false, true) + ['state' => 'is-bot'],
                $this->event('change', 'actions-check', 'Mira Svensson', 'merged', null, 'A plain event', 'DataHandler', '2026-12-01T07:20', '07:20') + ['state' => 'default'],
            ],
            'details' => [
                $this->event('change', 'actions-upload', 'Lukas Berger', 'uploaded patch set 3 to', 'Task', 'Migrate the search form to Fluid components', 'Indexed Search', '2026-12-01T09:15', '09:15') + ['branch' => 'main', 'details' => ['Indexed Search', '+412 −387 lines', '14 files', 'Resolves #104877']],
                $this->event('change', 'actions-check', 'Tomas Novak', 'merged', 'Bugfix', 'Fix the sitemap priority for hidden pages', 'Frontend', '2026-12-01T07:58', '07:58') + ['branch' => '13.4', 'details' => ['Frontend', 'Backport of #88102']],
            ],
            'rows' => [
                $this->event('issue', 'actions-plus', 'Jane Doe', 'opened', 'Bug', 'Record list shows no pagination for translated records', '#105432', '2026-12-01T10:42', '10:42', true) + ['note' => '#105432 in Backend'],
                $this->event('change', 'actions-upload', 'Lukas Berger', 'uploaded patch set 3 to', 'Task', 'Migrate the search form to Fluid components', '#88214', '2026-12-01T09:15', '09:15') + ['note' => 'Change #88214'],
                $this->event('issue', 'actions-comment', 'Mira Svensson', 'commented on', null, 'Copying a page with workspaces keeps the wrong language overlay', '#105298', '2026-12-01T08:30', '08:30') + ['note' => '#105298 in DataHandler'],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function event(string $channel, string $icon, string $who, string $what, ?string $tag, string $title, string $category, string $datetime, string $time, bool $new = false, bool $unseen = false, bool $bot = false): array
    {
        return compact('channel', 'icon', 'who', 'what', 'tag', 'title', 'category', 'datetime', 'time', 'new', 'unseen', 'bot');
    }
}
