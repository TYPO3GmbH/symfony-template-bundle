<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class TableDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'table';
    }

    public function getData(): array
    {
        return [
            'suggestions' => [
                ['account' => ['name' => 'Jane Doe', 'key' => 'forge:36415', 'did' => '1,284 events, last 2026'], 'person' => ['name' => 'Jane Doe', 'key' => 'jdoe'], 'same' => true],
                ['account' => ['name' => 'L. Berger-Meyer', 'key' => 'gerrit:1047', 'did' => '87 events, last 2025'], 'person' => ['name' => 'Lukas Berger', 'key' => 'lberger'], 'same' => false],
                ['account' => ['name' => 'Mira Svensson', 'key' => 'forge:52210', 'did' => 'no events'], 'person' => ['name' => 'Mira Svensson', 'key' => 'msvensson'], 'same' => true],
            ],
            'calendar' => $this->calendar(),
            'groups' => [
                ['label' => 'Forge', 'color' => 'var(--chart-2)', 'columns' => ['Issues', 'Notes']],
                ['label' => 'Gerrit', 'color' => 'var(--chart-1)', 'columns' => ['Changes', 'Reviews', 'Merged']],
                ['label' => 'Lines', 'columns' => ['Added', 'Removed']],
            ],
            'leaders' => [
                ['name' => 'Lina Wolf', 'events' => 679, 'counts' => [[412, 38], [96, 21, 112], [18402, 9310]]],
                ['name' => 'Jörg Velletti', 'events' => 499, 'counts' => [[287, 12], [51, 9, 140], [5120, 2210]]],
                ['name' => 'Benni Mack', 'events' => 487, 'counts' => [[251, 4], [19, 17, 196], [2210, 4870]]],
                ['name' => 'Mira Svensson', 'events' => 117, 'counts' => [[96, 21], [0, 0, 0], [0, 0]]],
            ],
            'trackers' => ['Bug', 'Feature', 'Task'],
            'categories' => [
                ['name' => 'Backend', 'counts' => [12, 4, 0], 'muted' => false],
                ['name' => 'Frontend', 'counts' => [7, 2, 1], 'muted' => false],
                ['name' => 'Indexed Search', 'counts' => [5, 0, 2], 'muted' => false],
                ['name' => 'Without category', 'counts' => [3, 0, 0], 'muted' => true],
            ],
            'dots' => [
                ['name' => 'bug', 'label' => 'Bug'],
                ['name' => 'feature', 'label' => 'Feature'],
                ['name' => 'task', 'label' => 'Task'],
                ['name' => 'story', 'label' => 'Story'],
                ['name' => 'epic', 'label' => 'Epic'],
                ['name' => null, 'label' => 'Other'],
            ],
            'months' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            'years' => [
                ['year' => 2025, 'values' => [41, 58, 77, 96, 130, 62], 'shades' => [1, 2, 3, 4, 5, 2]],
                ['year' => 2026, 'values' => [75, 30, 55, 128, 99, 24], 'shades' => [3, 1, 2, 5, 4, 1]],
            ],
            'week' => [
                'hours' => range(0, 23),
                'levels' => range(0, 7),
                'days' => [
                    ['name' => 'Mon', 'levels' => [1, 1, 1, 1, 1, 1, 2, 3, 4, 4, 3, 4, 4, 3, 3, 4, 4, 2, 3, 3, 3, 2, 1, 1]],
                    ['name' => 'Tue', 'levels' => [1, 1, 1, 1, 1, 2, 2, 3, 7, 5, 4, 5, 3, 3, 4, 3, 3, 2, 2, 3, 3, 2, 1, 1]],
                    ['name' => 'Wed', 'levels' => [1, 1, 1, 1, 1, 1, 2, 3, 4, 4, 4, 4, 3, 4, 4, 4, 3, 2, 2, 3, 3, 2, 1, 1]],
                    ['name' => 'Thu', 'levels' => [1, 1, 1, 1, 1, 1, 2, 3, 4, 3, 3, 3, 3, 3, 3, 3, 3, 2, 2, 3, 3, 3, 2, 1]],
                    ['name' => 'Fri', 'levels' => [1, 1, 1, 1, 1, 2, 2, 3, 4, 4, 4, 4, 4, 4, 3, 3, 2, 2, 2, 2, 2, 2, 1, 1]],
                    ['name' => 'Sat', 'levels' => [1, 1, 1, 1, 1, 1, 1, 2, 2, 2, 2, 2, 2, 2, 1, 2, 1, 1, 2, 1, 1, 1, 1, 1]],
                    ['name' => 'Sun', 'levels' => [1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 2, 2, 1, 1, 2, 1, 1, 2, 1, 1, 1, 1, 1, 1]],
                ],
            ],
            'rows' => [
                ['month' => 'January', 'opened' => 52, 'closed' => 41],
                ['month' => 'February', 'opened' => 47, 'closed' => 50],
                ['month' => 'March', 'opened' => 63, 'closed' => null],
                ['month' => 'April', 'opened' => 58, 'closed' => 61],
                ['month' => 'May', 'opened' => 71, 'closed' => 66],
                ['month' => 'June', 'opened' => 44, 'closed' => 49],
                ['month' => 'July', 'opened' => 39, 'closed' => 52],
                ['month' => 'August', 'opened' => 56, 'closed' => 47],
            ],
            'days' => $this->days(),
            'listRuns' => [
                ['started' => '2026-11-30 10:40:01', 'label' => 'Lift stored documents', 'job' => 'app:import:backfill', 'status' => 'Failed', 'tone' => 'danger', 'exit' => 1, 'duration' => '48 s', 'documents' => '1,250', 'folded' => false, 'detail' => ['The bulk request failed: 400 Bad Request.']],
                ['started' => '2026-11-30 10:35:02', 'label' => 'Update users', 'job' => 'app:import:users', 'status' => 'Success', 'tone' => 'success', 'duration' => '3 min', 'documents' => '46', 'folded' => true, 'detail' => ['Took 12 users of the issues over.', 'Forge allows 1,200 requests in 10 minutes: waited 40 s.', 'Looked up 9 users without an email in Gerrit.']],
                ['started' => '2026-11-30 10:30:02', 'label' => 'Update users', 'job' => 'app:import:users', 'status' => 'Interrupted', 'tone' => 'purple', 'reason' => 'paused by mmuster', 'duration' => '1 min', 'documents' => '12', 'folded' => false, 'detail' => []],
            ],
        ];
    }

    /**
     * The days of half a year from Monday, 1 June 2026: busy on weekdays,
     * quiet on weekends and in the first weeks of August. A day takes its
     * place in the grid by its weekday (row) and its week (column), its
     * level on the square root of its share of the busiest day.
     *
     * @return array<string, mixed>
     */
    private function calendar(): array
    {
        $first = new \DateTimeImmutable('2026-06-01');
        $weekdays = [148, 171, 163, 152, 129, 41, 23];
        $counts = [];
        for ($index = 0; $index < 26 * 7; ++$index) {
            $week = intdiv($index, 7);
            $holiday = $week >= 9 && $week <= 10 ? .35 : 1;
            $counts[] = (int)round($weekdays[$index % 7] * $holiday * (.6 + (($index * 37) % 17) / 20));
        }
        $counts[2] = 0;
        $max = max($counts);
        $days = [];
        $months = [];
        foreach ($counts as $index => $count) {
            $date = $first->modify('+' . $index . ' days');
            $week = intdiv($index, 7);
            $days[] = [
                'row' => $index % 7 + 2,
                'column' => $week + 2,
                'level' => 0 === $count ? 0 : max(1, min(7, (int)ceil(sqrt($count / $max) * 7))),
                'title' => $date->format('D, M j, Y') . ': ' . number_format($count),
            ];
            if ('1' === $date->format('j')) {
                $months[] = ['name' => $date->format('M'), 'column' => $week + 2];
            }
        }

        return [
            'weeks' => 26,
            'total' => number_format(array_sum($counts)),
            'active' => count(array_filter($counts)),
            'months' => $months,
            'weekdays' => [['name' => 'Mon', 'row' => 2], ['name' => 'Wed', 'row' => 4], ['name' => 'Fri', 'row' => 6]],
            'days' => $days,
            'levels' => range(0, 7),
        ];
    }

    /**
     * Changes and issues per day of November 2026, the latest first.
     *
     * @return list<array{day: string, changes: int, issues: int}>
     */
    private function days(): array
    {
        $counts = [
            [13, 6], [17, 8], [15, 5], [1, 0], [3, 1], [19, 9], [21, 7], [16, 6], [24, 10], [18, 4],
            [5, 2], [2, 1], [20, 8], [23, 11], [14, 6], [17, 7], [22, 9], [6, 1], [3, 0], [25, 12],
            [21, 8], [19, 5], [18, 9], [27, 13], [7, 2], [1, 0], [24, 9], [29, 11], [20, 6], [8, 3],
        ];
        $days = [];
        foreach ($counts as $index => [$changes, $issues]) {
            $days[] = ['day' => \sprintf('Nov %d', $index + 1), 'changes' => $changes, 'issues' => $issues];
        }

        return array_reverse($days);
    }
}
