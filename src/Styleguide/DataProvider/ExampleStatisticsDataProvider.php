<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

/**
 * The statistics of Forger: the open issues and changes, the key figures,
 * the waits, what came in and went out, the new contributors, the events
 * over time, per weekday and hour and over the year, and what was closed
 * per year. The figures are those of the last 7 days to Dec 1, 2026, the
 * names of the new contributors are made up. Every derived value (the
 * points of the lines, the changes and their tones, the shares, the heat
 * levels) is computed here, the way Forger computes it.
 */
final class ExampleStatisticsDataProvider implements DemoDataProviderInterface
{
    private const string FORGE = '#eb6834';
    private const string GERRIT = '#2a78d6';
    private const array KINDS = ['merged' => '#008300', 'closed' => '#6250d6'];
    private const array YEARS = ['#184f95', '#3987e5', '#86b6ef'];
    private const array MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    private const array WEEKDAYS = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    private const string COMPARED = 'vs. previous 7 days';
    private const int TICKS = 6;
    private const int LEVELS = 7;
    private const int WEEKS = 54;
    private const int COLLAPSED_ROWS = 6;

    public static function getKey(): string
    {
        return 'example/statistics';
    }

    public function getData(): array
    {
        $data = $this->data();
        $statistics = $data['statistics'];
        $buckets = $statistics['buckets'];

        return [
            'window' => [
                'label' => 'Nov 25, 2026 – Dec 1, 2026',
                'compared' => self::COMPARED,
                'ranges' => [
                    ['label' => '7 d', 'title' => 'The last 7 days', 'active' => true],
                    ['label' => '30 d', 'title' => 'The last 30 days', 'active' => false],
                    ['label' => '6 m', 'title' => 'The last 6 months', 'active' => false],
                    ['label' => '1 y', 'title' => 'The last year', 'active' => false],
                    ['label' => 'All', 'title' => 'Since the first year of Forge', 'active' => false],
                ],
                'from' => '2026-11-25',
                'to' => '2026-12-01',
            ],
            'open' => [
                $this->open('Open issues', $statistics['openIssues'], self::FORGE, $buckets),
                $this->open('Open changes', $statistics['openChanges'], self::GERRIT, $buckets, $statistics['openChangesInProgress']),
            ],
            'tiles' => $this->tiles($statistics),
            'waits' => [
                ...array_map(fn (array $duration): array => $this->duration($duration), $statistics['durations']),
                $this->reviewQueue($statistics['reviewQueue']),
            ],
            'flows' => [
                $this->flow('Issues in and out', $statistics['flows'][0], $buckets),
                $this->flow('Changes in and out', $statistics['flows'][1], $buckets),
            ],
            'newcomers' => $this->newcomers($data['newcomers']),
            'timeline' => $this->timeline($statistics['events'], $buckets),
            'crews' => array_map(fn (array $crew): array => $this->crew($crew), $statistics['crews']),
            'hours' => $this->hours($data['weekHours']),
            'year' => $this->year($data['firstDay'], $data['days']),
            'closed' => [
                $this->closed('Closed issues per year', 'By the day they first closed, summed up month by month', $data['closedYears']['issues']),
                $this->closed('Closed changes per year', 'Merged or abandoned, summed up month by month', $data['closedYears']['changes']),
            ],
        ];
    }

    /**
     * A stock over the window: the line from its lowest to its highest
     * value, a point in the middle of each day, and a dashed part.
     */
    private function open(string $label, array $trend, string $color, array $buckets, ?array $part = null): array
    {
        $values = $trend['values'];
        $parts = $part['values'] ?? [];
        $lowest = min([...$values, ...$parts]);
        $highest = max([...$values, ...$parts]);
        $difference = $trend['count'] - $trend['previous'];
        $step = max(1, (int)ceil(count($buckets) / self::TICKS));
        $line = $this->points($values, $lowest, $highest);
        $points = [];
        foreach ($buckets as $index => $bucket) {
            $title = $this->dayLabel($bucket) . ': ' . number_format($values[$index]) . ' open';
            if ($part !== null) {
                $title .= ', ' . number_format($parts[$index]) . ' of them work in progress';
            }
            $points[] = ['title' => $title, 'tick' => $index % $step === 0 ? $this->dayTick($bucket) : null];
        }

        return [
            'label' => $label,
            'color' => $color,
            'value' => number_format($trend['count']),
            'delta' => $this->delta($this->signed($difference, '-'), $difference, 'less', number_format($trend['previous']) . ' open on Nov 25'),
            'since' => 'since Nov 25',
            'part' => $part === null ? null : number_format($part['count']) . ' of them work in progress',
            'axis' => [number_format($highest), number_format($lowest)],
            'line' => implode(' ', $line),
            'area' => sprintf('%s,100 %s %s,100', explode(',', $line[0])[0], implode(' ', $line), explode(',', $line[count($line) - 1])[0]),
            'partLine' => $part === null ? null : implode(' ', $this->points($parts, $lowest, $highest)),
            'points' => $points,
        ];
    }

    /**
     * @return list<string>
     */
    private function points(array $values, int|float $lowest, int|float $highest): array
    {
        $range = ($highest - $lowest) ?: 1;
        $points = [];
        foreach ($values as $index => $value) {
            if ($value === null) {
                continue;
            }
            $points[] = sprintf('%.2f,%.2f', (($index + .5) / count($values)) * 100, 100 - (($value - $lowest) / $range) * 100);
        }

        return $points;
    }

    /**
     * The people active, then the figures of Forge and of Gerrit, each with
     * its sparkline. The last bit of the line is dashed: the day is not over.
     */
    private function tiles(array $statistics): array
    {
        $people = $statistics['people'];
        $tiles = [[
            'label' => 'People active',
            'color' => null,
            'title' => 'The people with activity',
            'value' => number_format($people['count']),
            'delta' => $this->change($people['count'], $people['previous'], 'more', number_format($people['previous']) . ' ' . self::COMPARED),
            'sparkline' => null,
        ]];
        foreach ($statistics['figures'] as $figure) {
            $color = $figure['source'] === 'forge' ? self::FORGE : self::GERRIT;
            $tiles[] = [
                'label' => $figure['label'],
                'color' => $color,
                'source' => $figure['source'] === 'forge' ? 'Forge' : 'Gerrit',
                'title' => $figure['description'] . ': show them',
                'value' => number_format($figure['count']),
                'delta' => $this->change($figure['count'], $figure['previous'], $figure['better'], number_format($figure['previous']) . ' ' . self::COMPARED),
                'sparkline' => $this->sparkline($figure['values'], $color),
            ];
        }

        return $tiles;
    }

    private function sparkline(array $values, string $color): array
    {
        $max = max(1, ...$values);
        $min = min(0, ...$values);
        $step = 100 / (count($values) - 1);
        $points = [];
        foreach ($values as $index => $value) {
            $points[] = sprintf('%.2f,%.2f', $index * $step, 28 - (($value - $min) / (($max - $min) ?: 1)) * 26);
        }
        $soFar = implode(' ', array_slice($points, -2));
        $run = array_slice($points, 0, -1);
        $line = implode(' ', $run);

        return [
            'color' => $color,
            'line' => $line,
            'area' => sprintf('%s,30 %s %s,30', explode(',', $run[0])[0], $line, explode(',', $run[count($run) - 1])[0]),
            'soFar' => $soFar,
        ];
    }

    /**
     * How long work waits: the median, its change, a bar per band, split by
     * the kinds that ended the waits where there are several.
     */
    private function duration(array $duration): array
    {
        $kinds = [];
        foreach ($duration['bands'] as $band) {
            foreach ($band['kinds'] as $kind) {
                $kinds[$kind['key']] = ['label' => $kind['label'], 'color' => self::KINDS[$kind['key']]];
            }
        }

        return [
            'title' => $duration['label'],
            'description' => $duration['description'],
            'note' => 'Median of the ' . number_format($duration['count']) . ' that ended in the window',
            'value' => $this->formatDuration($duration['median']),
            'delta' => $this->change($duration['median'], $duration['previous'], $duration['better'], $this->formatDuration($duration['previous']) . ' ' . self::COMPARED),
            'legend' => count($kinds) < 2 ? [] : array_values($kinds),
            'bands' => $this->bands($duration['bands'], $duration['source'] === 'forge' ? self::FORGE : self::GERRIT),
        ];
    }

    private function reviewQueue(array $queue): array
    {
        $bands = array_map(static fn (array $band): array => [...$band, 'kinds' => []], $queue);

        return [
            'title' => 'Changes waiting for review',
            'description' => null,
            'note' => 'Open now, by their last activity, without work in progress',
            'value' => number_format(array_sum(array_column($queue, 'count'))),
            'delta' => null,
            'legend' => [],
            'bands' => $this->bands($bands, self::GERRIT),
        ];
    }

    private function bands(array $bands, string $color): array
    {
        $largest = max(1, ...array_column($bands, 'count'));

        return array_map(fn (array $band): array => [
            'label' => $band['label'],
            'count' => number_format($band['count']),
            'share' => round($band['count'] / $largest * 100, 4),
            'title' => $band['label'] . ': ' . number_format($band['count']) . ($band['kinds'] === [] ? '' : ' (' . implode(', ', array_map(static fn (array $kind): string => $kind['label'] . ' ' . number_format($kind['count']), $band['kinds'])) . ')'),
            'parts' => $band['count'] === 0 ? [] : ($band['kinds'] === []
                ? [['count' => 1, 'color' => $color]]
                : array_map(static fn (array $kind): array => ['count' => $kind['count'], 'color' => self::KINDS[$kind['key']]], $band['kinds'])),
        ], $bands);
    }

    /**
     * What came in and went out per day, and the net change: up where more
     * came in, down where more went out.
     */
    private function flow(string $title, array $flow, array $buckets): array
    {
        $ins = $flow['incoming'];
        $outs = $flow['outgoing'];
        $nets = array_map(static fn (int $in, int $out): int => $in - $out, $ins, $outs);
        $up = max(0, ...$nets);
        $down = max(0, ...array_map(static fn (int $net): int => -$net, $nets));
        $net = array_sum($ins) - array_sum($outs);
        $step = max(1, (int)ceil(count($buckets) / self::TICKS));
        $bars = [];
        foreach ($buckets as $index => $bucket) {
            $value = $nets[$index];
            $soFar = $index === count($buckets) - 1;
            $bars[] = [
                'up' => $value > 0 ? round($value / $up * 100, 4) : null,
                'down' => $value < 0 ? round(-$value / ($down ?: 1) * 100, 4) : null,
                'soFar' => $soFar,
                'title' => $this->dayLabel($bucket) . ($soFar ? ', so far' : '') . "\nIn " . number_format($ins[$index]) . "\nOut " . number_format($outs[$index]) . "\nNet " . $this->signed($value),
                'tick' => $index % $step === 0 ? $this->dayTick($bucket) : null,
            ];
        }

        return [
            'title' => $title,
            'note' => 'Per day: up when more came in, down when more went out',
            'in' => number_format(array_sum($ins)),
            'out' => number_format(array_sum($outs)),
            'net' => [
                'text' => $this->signed($net),
                'tone' => $net < 0 ? 'better' : ($net > 0 ? 'worse' : 'neutral'),
                'icon' => $net > 0 ? 'actions-arrow-up' : ($net < 0 ? 'actions-arrow-down' : 'actions-minus'),
                'title' => $net < 0 ? number_format(-$net) . ' fewer open' : ($net > 0 ? number_format($net) . ' more open' : 'As many'),
            ],
            'up' => $up,
            'down' => $down,
            'axis' => [$up > 0 ? '+' . number_format($up) : '', $down > 0 ? '−' . number_format($down) : ''],
            'bars' => $bars,
        ];
    }

    private function newcomers(array $newcomers): array
    {
        return [
            'delta' => $this->change($newcomers['count'], $newcomers['previous'], 'more', number_format($newcomers['previous']) . ' in the time before'),
            'count' => $newcomers['count'],
            'totals' => array_map(static fn (array $milestone): array => ['label' => $milestone[0], 'count' => $milestone[1]], $newcomers['milestones']),
            'needHelp' => count(array_filter($newcomers['people'], static fn (array $person): bool => $person['needsHelp'])),
            'people' => $newcomers['people'],
            'more' => $newcomers['total'] - self::COLLAPSED_ROWS,
        ];
    }

    /**
     * The events per day as columns, the median of the whole days as a line
     * across them.
     */
    private function timeline(array $events, array $buckets): array
    {
        $top = max($events);
        // Without the day that is not over
        $sorted = array_slice($events, 0, -1);
        sort($sorted);
        $middle = intdiv(count($sorted), 2);
        $median = count($sorted) % 2 === 1 ? $sorted[$middle] : ($sorted[$middle - 1] + $sorted[$middle]) / 2;
        $step = max(1, (int)ceil(count($buckets) / self::TICKS));
        $bars = [];
        foreach ($buckets as $index => $bucket) {
            $soFar = $index === count($buckets) - 1;
            $bars[] = [
                'height' => round($events[$index] / $top * 100, 4),
                'soFar' => $soFar,
                'title' => $this->dayLabel($bucket) . ($soFar ? ', so far' : '') . ': ' . number_format($events[$index]),
                'tick' => $index % $step === 0 ? $this->dayTick($bucket) : null,
            ];
        }

        return [
            'top' => number_format($top),
            'median' => number_format(round($median)),
            'medianShare' => sprintf('%.4f', min(1, $median / $top)),
            'bars' => $bars,
        ];
    }

    /**
     * The fewest people who did half of the work, and the share of each.
     */
    private function crew(array $crew): array
    {
        $work = strtolower($crew['label']);
        $difference = $crew['carriers'] - $crew['previousCarriers'];

        return [
            'label' => $crew['label'],
            'title' => $crew['description'],
            'value' => number_format($crew['carriers']),
            'delta' => $crew['previousCarriers'] === 0 ? null : $this->delta(
                $this->signed($difference, '-'),
                $difference,
                'more',
                number_format($crew['previousCarriers']) . ' ' . self::COMPARED,
            ),
            'shares' => $crew['carrierShares'],
            'note' => sprintf('Half of the %s came from %s of %s %s', $work, number_format($crew['carriers']), number_format($crew['people']), $crew['people'] === 1 ? 'person' : 'people'),
        ];
    }

    /**
     * The events per weekday and hour in seven steps up to the busiest hour.
     */
    private function hours(array $weekHours): array
    {
        $max = max(0, ...array_merge(...$weekHours));
        $rows = [];
        foreach (self::WEEKDAYS as $weekday => $name) {
            $cells = [];
            foreach ($weekHours[$weekday] as $hour => $count) {
                $cells[] = [
                    'level' => $count === 0 || $max === 0 ? 0 : max(1, min(self::LEVELS, (int)ceil($count / $max * self::LEVELS))),
                    'count' => $count,
                    'title' => sprintf('%s %d:00–%d:00: %s', $name, $hour, $hour + 1, number_format($count)),
                ];
            }
            $rows[] = ['name' => $name, 'cells' => $cells];
        }

        return ['hours' => range(0, 23), 'rows' => $rows, 'levels' => range(0, self::LEVELS)];
    }

    /**
     * The days of the last 12 months: a column per week, Monday on top, the
     * level on the square root, so a few busy days do not leave all others
     * in the lightest step.
     */
    private function year(string $firstDay, array $counts): array
    {
        $first = new \DateTimeImmutable($firstDay, new \DateTimeZone('UTC'));
        $offset = ((int)$first->format('N')) - 1;
        $max = max($counts);
        $days = [];
        $months = [];
        $busiest = null;
        foreach ($counts as $index => $count) {
            $date = $first->modify('+' . $index . ' days');
            $week = intdiv($offset + $index, 7);
            $days[] = [
                'row' => ((int)$date->format('N')) + 1,
                'column' => $week + 2,
                'level' => $count === 0 || $max === 0 ? 0 : max(1, min(self::LEVELS, (int)ceil(sqrt($count / $max) * self::LEVELS))),
                'title' => $date->format('D, M j, Y') . ': ' . number_format($count),
            ];
            if ($index === 0 || $date->format('j') === '1') {
                $months[] = ['name' => $date->format('M'), 'week' => $week];
            }
            if ($busiest === null || $count > $busiest['count']) {
                $busiest = ['date' => $date, 'count' => $count];
            }
        }
        $last = intdiv($offset + count($counts) - 1, 7);
        $named = [];
        foreach ($months as $index => $month) {
            $next = $months[$index + 1]['week'] ?? $last + 3;
            if ($next - $month['week'] >= 2) {
                $named[] = ['name' => $month['name'], 'column' => $month['week'] + 2];
            }
        }

        return [
            'total' => number_format(array_sum($counts)),
            'active' => number_format(count(array_filter($counts))),
            'busiest' => $busiest['date']->format('D, M j, Y'),
            'busiestCount' => number_format($busiest['count']),
            'weeks' => self::WEEKS,
            'months' => $named,
            'weekdays' => [['name' => 'Mon', 'row' => 2], ['name' => 'Wed', 'row' => 4], ['name' => 'Fri', 'row' => 6]],
            'days' => $days,
            'levels' => range(0, self::LEVELS),
        ];
    }

    /**
     * The sums of the years month by month, a line per year. The current
     * year compares with the one before by the end of the last whole month.
     */
    private function closed(string $title, string $note, array $years): array
    {
        $current = $years[0];
        $before = $years[1];
        $month = 0;
        foreach ($current['closed'] as $index => $value) {
            if ($value !== null) {
                $month = $index;
            }
        }
        $whole = $month - 1;
        $highest = max(1, ...array_merge(...array_column($years, 'closed')));
        $lines = [];
        foreach ($years as $index => $year) {
            $lines[] = ['year' => $year['year'], 'color' => self::YEARS[$index], 'points' => implode(' ', $this->points($year['closed'], 0, $highest))];
        }
        $points = [];
        foreach (self::MONTHS as $index => $name) {
            $tip = ['By the end of ' . $name];
            foreach ($years as $year) {
                if (($year['closed'][$index] ?? null) !== null) {
                    $tip[] = $year['year'] . ': ' . number_format($year['closed'][$index]) . ($year['year'] === $current['year'] && $index === 11 ? ' so far' : '');
                }
            }
            $points[] = ['title' => implode("\n", $tip), 'tick' => $index % 2 === 0 ? $name : null];
        }

        return [
            'title' => $title,
            'note' => $note,
            'value' => number_format($current['closed'][$month]),
            'delta' => $this->change($current['closed'][$whole], $before['closed'][$whole], 'more', number_format($before['closed'][$whole]) . ' by the end of ' . self::MONTHS[$whole] . ' ' . $before['year']),
            'compared' => sprintf('vs. %d, by the end of %s', $before['year'], self::MONTHS[$whole]),
            'soFar' => sprintf('Closed in %d so far', $current['year']),
            'axis' => [number_format($highest), '0'],
            // The current year on top: drawn last
            'lines' => array_reverse($lines),
            'legend' => $lines,
            'points' => $points,
        ];
    }

    /**
     * The change to the time before in percent, grey below 5 %.
     */
    private function change(int|float $count, int|float|null $previous, string $better, string $title): ?array
    {
        if ($previous === null || $previous == 0) {
            return null;
        }
        $percent = (int)round(($count - $previous) / $previous * 100);
        $times = $count / $previous;
        $text = $times >= 10 ? '× ' . number_format(round($times)) : ($percent > 0 ? '+' . $percent . ' %' : $percent . ' %');

        return $this->delta($text, $percent, $better, $title, abs($percent) >= 5);
    }

    private function delta(string $text, int|float $difference, string $better, string $title, bool $noticeable = true): array
    {
        $improved = $better === 'more' ? $difference > 0 : $difference < 0;
        $neutral = $better === 'neither' || $difference == 0 || !$noticeable;
        $ways = ['more' => 'More is better', 'less' => 'Less is better', 'neither' => 'Neither better nor worse'];

        return [
            'text' => $text,
            'tone' => $neutral ? 'neutral' : ($improved ? 'better' : 'worse'),
            'icon' => $difference > 0 ? 'actions-arrow-up' : ($difference < 0 ? 'actions-arrow-down' : 'actions-minus'),
            'title' => $title . '. ' . $ways[$better] . '.',
        ];
    }

    private function signed(int $value, string $minus = '−'): string
    {
        return $value > 0 ? '+' . number_format($value) : ($value < 0 ? $minus . number_format(-$value) : '0');
    }

    /**
     * A wait as a reader reads it: minutes, hours, days.
     */
    private function formatDuration(int $seconds): string
    {
        if ($seconds < 3600) {
            return max(1, (int)round($seconds / 60)) . ' min';
        }
        if ($seconds < 48 * 3600) {
            return round($seconds / 3600) . ' h';
        }
        $days = $seconds / 86400;

        return ($days >= 10 || floor($days) == $days ? number_format(round($days)) : number_format($days, 1)) . ' days';
    }

    private function dayLabel(string $day): string
    {
        return (new \DateTimeImmutable($day))->format('D, M j');
    }

    private function dayTick(string $day): string
    {
        return (new \DateTimeImmutable($day))->format('M j');
    }

    /**
     * The figures as Forger's API sends them.
     */
    private function data(): array
    {
        return
        [
        'statistics' => [
            'people' => [
                'count' => 75,
                'previous' => 58,
                'values' => [35, 29, 33, 27, 21, 26, 18],
                'better' => 'more',
            ],
            'figures' => [
                [
                    'label' => 'Issues created',
                    'description' => 'New issues on Forge',
                    'count' => 110,
                    'previous' => 63,
                    'values' => [44, 17, 14, 8, 7, 16, 4],
                    'source' => 'forge',
                    'better' => 'neither',
                ],
                [
                    'label' => 'Issues resolved',
                    'description' => 'Issues fixed: their status went to "Resolved"',
                    'count' => 150,
                    'previous' => 85,
                    'values' => [37, 25, 14, 39, 17, 13, 5],
                    'source' => 'forge',
                    'better' => 'more',
                ],
                [
                    'label' => 'Closed or rejected',
                    'description' => 'Issues closed or rejected without a fix',
                    'count' => 62,
                    'previous' => 41,
                    'values' => [7, 24, 9, 13, 6, 1, 2],
                    'source' => 'forge',
                    'better' => 'neither',
                ],
                [
                    'label' => 'Issue comments',
                    'description' => 'Comments on Forge issues',
                    'count' => 20,
                    'previous' => 24,
                    'values' => [1, 5, 3, 3, 4, 1, 3],
                    'source' => 'forge',
                    'better' => 'more',
                ],
                [
                    'label' => 'New changes',
                    'description' => 'Changes pushed to Gerrit for the first time',
                    'count' => 199,
                    'previous' => 118,
                    'values' => [55, 34, 22, 41, 24, 15, 8],
                    'source' => 'gerrit',
                    'better' => 'more',
                ],
                [
                    'label' => 'Patch sets',
                    'description' => 'New patch sets of changes, the reworks',
                    'count' => 416,
                    'previous' => 199,
                    'values' => [85, 88, 83, 96, 30, 20, 14],
                    'source' => 'gerrit',
                    'better' => 'neither',
                ],
                [
                    'label' => 'Reviews',
                    'description' => 'Votes and comments in Gerrit',
                    'count' => 715,
                    'previous' => 393,
                    'values' => [142, 120, 112, 159, 93, 61, 28],
                    'source' => 'gerrit',
                    'better' => 'more',
                ],
                [
                    'label' => 'Merged',
                    'description' => 'Changes merged in Gerrit',
                    'count' => 230,
                    'previous' => 126,
                    'values' => [60, 38, 19, 57, 31, 18, 7],
                    'source' => 'gerrit',
                    'better' => 'more',
                ],
                [
                    'label' => 'Abandoned',
                    'description' => 'Changes abandoned in Gerrit',
                    'count' => 20,
                    'previous' => 3,
                    'values' => [3, 2, 4, 6, 0, 4, 1],
                    'source' => 'gerrit',
                    'better' => 'neither',
                ],
            ],
            'openIssues' => [
                'count' => 1482,
                'previous' => 1565,
                'values' => [1571, 1543, 1537, 1496, 1481, 1484, 1482],
                'better' => 'less',
            ],
            'openChanges' => [
                'count' => 804,
                'previous' => 852,
                'values' => [844, 839, 839, 817, 810, 804, 804],
                'better' => 'less',
            ],
            'openChangesInProgress' => [
                'count' => 381,
                'previous' => 386,
                'values' => [392, 390, 390, 383, 384, 382, 381],
                'better' => 'less',
            ],
            'flows' => [
                [
                    'source' => 'forge',
                    'incoming' => [50, 21, 17, 11, 8, 17, 5],
                    'outgoing' => [44, 49, 23, 52, 23, 14, 7],
                ],
                [
                    'source' => 'gerrit',
                    'incoming' => [55, 35, 23, 41, 24, 16, 8],
                    'outgoing' => [63, 40, 23, 63, 31, 22, 8],
                ],
            ],
            'durations' => [
                [
                    'label' => 'Time to resolve',
                    'description' => 'From the report to resolved, without the issues closed or rejected',
                    'count' => 150,
                    'median' => 1577017,
                    'previous' => 2090309,
                    'bands' => [
                        [
                            'label' => 'Under 1 hour',
                            'count' => 5,
                            'kinds' => [],
                        ],
                        [
                            'label' => '1 hour to 1 day',
                            'count' => 28,
                            'kinds' => [],
                        ],
                        [
                            'label' => '1 to 7 days',
                            'count' => 24,
                            'kinds' => [],
                        ],
                        [
                            'label' => '1 to 4 weeks',
                            'count' => 24,
                            'kinds' => [],
                        ],
                        [
                            'label' => 'Over 4 weeks',
                            'count' => 69,
                            'kinds' => [],
                        ],
                    ],
                    'source' => 'forge',
                    'better' => 'less',
                ],
                [
                    'label' => 'Time to first review',
                    'description' => 'From the first patch set to the first vote or comment of another person',
                    'count' => 136,
                    'median' => 87402,
                    'previous' => 140725,
                    'bands' => [
                        [
                            'label' => 'Under 1 hour',
                            'count' => 29,
                            'kinds' => [],
                        ],
                        [
                            'label' => '1 hour to 1 day',
                            'count' => 39,
                            'kinds' => [],
                        ],
                        [
                            'label' => '1 to 7 days',
                            'count' => 21,
                            'kinds' => [],
                        ],
                        [
                            'label' => '1 to 4 weeks',
                            'count' => 19,
                            'kinds' => [],
                        ],
                        [
                            'label' => 'Over 4 weeks',
                            'count' => 28,
                            'kinds' => [],
                        ],
                    ],
                    'source' => 'gerrit',
                    'better' => 'less',
                ],
                [
                    'label' => 'Time to close',
                    'description' => 'From the first patch set until the change was merged or abandoned',
                    'count' => 250,
                    'median' => 86104,
                    'previous' => 116953,
                    'bands' => [
                        [
                            'label' => 'Under 1 hour',
                            'count' => 68,
                            'kinds' => [
                                ['key' => 'merged', 'label' => 'Merged', 'count' => 67],
                                ['key' => 'closed', 'label' => 'Abandoned', 'count' => 1],
                            ],
                        ],
                        [
                            'label' => '1 hour to 1 day',
                            'count' => 57,
                            'kinds' => [
                                ['key' => 'merged', 'label' => 'Merged', 'count' => 57],
                            ],
                        ],
                        [
                            'label' => '1 to 7 days',
                            'count' => 36,
                            'kinds' => [
                                ['key' => 'merged', 'label' => 'Merged', 'count' => 32],
                                ['key' => 'closed', 'label' => 'Abandoned', 'count' => 4],
                            ],
                        ],
                        [
                            'label' => '1 to 4 weeks',
                            'count' => 40,
                            'kinds' => [
                                ['key' => 'merged', 'label' => 'Merged', 'count' => 34],
                                ['key' => 'closed', 'label' => 'Abandoned', 'count' => 6],
                            ],
                        ],
                        [
                            'label' => 'Over 4 weeks',
                            'count' => 49,
                            'kinds' => [
                                ['key' => 'merged', 'label' => 'Merged', 'count' => 40],
                                ['key' => 'closed', 'label' => 'Abandoned', 'count' => 9],
                            ],
                        ],
                    ],
                    'source' => 'gerrit',
                    'better' => 'less',
                ],
            ],
            'reviewQueue' => [
                ['label' => 'Under 1 week', 'count' => 183],
                ['label' => '1 to 4 weeks', 'count' => 117],
                ['label' => '1 to 3 months', 'count' => 92],
                ['label' => '3 to 12 months', 'count' => 29],
                ['label' => 'Over 1 year', 'count' => 2],
            ],
            'crews' => [
                [
                    'label' => 'Merges',
                    'description' => 'Who merged changes in Gerrit',
                    'people' => 7,
                    'carriers' => 1,
                    'previousCarriers' => 2,
                    'carrierShares' => [51.7],
                ],
                [
                    'label' => 'Votes',
                    'description' => 'Who voted on changes in Gerrit, without the tools',
                    'people' => 28,
                    'carriers' => 2,
                    'previousCarriers' => 3,
                    'carrierShares' => [40.2, 20.6],
                ],
            ],
            'buckets' => [
                '2026-11-25',
                '2026-11-26',
                '2026-11-27',
                '2026-11-28',
                '2026-11-29',
                '2026-11-30',
                '2026-12-01',
            ],
            'events' => [544, 399, 312, 450, 228, 172, 82],
        ],
        'weekHours' => [
            [18, 19, 14, 8, 5, 9, 19, 159, 412, 614, 596, 585, 551, 527, 497, 553, 499, 535, 518, 422, 592, 628, 482, 269],
            [128, 95, 73, 50, 15, 22, 153, 302, 491, 687, 1560, 1229, 978, 1023, 1082, 1858, 673, 592, 519, 390, 423, 551, 447, 338],
            [131, 78, 23, 17, 18, 47, 103, 295, 665, 819, 754, 815, 711, 648, 768, 826, 704, 759, 512, 372, 453, 503, 458, 365],
            [130, 55, 36, 15, 3, 14, 60, 214, 458, 668, 719, 693, 593, 605, 645, 568, 581, 544, 697, 364, 477, 509, 574, 321],
            [172, 152, 50, 44, 14, 18, 77, 266, 557, 726, 855, 834, 738, 803, 689, 697, 745, 615, 533, 368, 443, 510, 403, 277],
            [135, 82, 41, 28, 17, 9, 39, 163, 206, 286, 334, 392, 334, 385, 241, 241, 182, 272, 199, 203, 213, 239, 191, 94],
            [78, 44, 33, 9, 3, 0, 34, 55, 95, 118, 193, 220, 269, 217, 191, 258, 246, 158, 243, 243, 217, 140, 113, 71],
        ],
        'firstDay' => '2025-12-02',
        'days' => [2254, 135, 86, 155, 75, 78, 119, 254, 197, 148, 190, 33, 19, 76, 122, 112, 236, 128, 58, 51, 49, 83, 130, 10, 31, 4, 17, 47, 51, 40, 24, 20, 8, 19, 104, 32, 40, 34, 96, 86, 17, 65, 199, 155, 144, 223, 59, 61, 269, 222, 200, 277, 451, 118, 150, 156, 163, 182, 146, 262, 35, 102, 149, 288, 333, 368, 432, 122, 86, 201, 247, 207, 306, 188, 116, 76, 143, 180, 259, 222, 357, 85, 70, 337, 365, 172, 199, 173, 72, 15, 147, 198, 353, 157, 229, 52, 31, 107, 228, 158, 176, 226, 69, 49, 271, 196, 277, 102, 160, 65, 88, 284, 301, 248, 229, 345, 121, 44, 397, 1123, 159, 192, 88, 39, 17, 47, 149, 259, 199, 101, 154, 117, 231, 266, 139, 199, 259, 57, 73, 339, 650, 381, 273, 81, 1, 11, 152, 92, 63, 69, 40, 180, 43, 147, 222, 114, 129, 112, 26, 34, 137, 77, 68, 33, 32, 30, 23, 37, 54, 49, 20, 30, 8, 12, 68, 74, 100, 240, 206, 168, 54, 138, 275, 298, 163, 151, 42, 45, 102, 242, 276, 134, 119, 6, 0, 40, 62, 42, 86, 106, 1, 6, 73, 46, 104, 81, 152, 27, 8, 114, 52, 162, 58, 147, 22, 34, 65, 82, 101, 63, 96, 17, 14, 48, 82, 106, 79, 176, 30, 30, 117, 207, 142, 204, 214, 60, 30, 121, 110, 182, 177, 120, 146, 74, 63, 99, 86, 504, 150, 74, 50, 219, 531, 204, 176, 126, 74, 49, 74, 43, 30, 45, 43, 13, 60, 140, 103, 145, 219, 115, 7, 10, 237, 314, 471, 263, 296, 12, 44, 212, 220, 159, 115, 96, 97, 65, 193, 251, 231, 130, 104, 124, 81, 45, 124, 288, 211, 342, 70, 40, 229, 255, 505, 240, 459, 101, 18, 182, 336, 394, 259, 486, 230, 97, 273, 182, 319, 385, 321, 321, 259, 421, 582, 274, 428, 567, 175, 224, 145, 101, 220, 105, 240, 147, 204, 117, 204, 210, 236, 465, 114, 43, 668, 376, 409, 254, 412, 281, 142, 109, 324, 412, 311, 156, 44, 36, 135, 304, 544, 399, 312, 450, 228, 172, 82],
        'closedYears' => [
            'issues' => [
                [
                    'year' => 2026,
                    'closed' => [194, 540, 854, 1119, 1259, 1416, 1577, 1797, 2242, 3022, 3855, 3861],
                ],
                [
                    'year' => 2025,
                    'closed' => [211, 424, 842, 1235, 1366, 1558, 1681, 1844, 2006, 2317, 2659, 2815],
                ],
                [
                    'year' => 2024,
                    'closed' => [262, 447, 677, 893, 1076, 1770, 2159, 2460, 2759, 3080, 3304, 3501],
                ],
            ],
            'changes' => [
                [
                    'year' => 2026,
                    'closed' => [257, 605, 955, 1258, 1501, 1800, 2092, 2411, 3057, 3881, 4696, 4704],
                ],
                [
                    'year' => 2025,
                    'closed' => [342, 687, 1114, 1505, 1753, 2026, 2239, 2483, 2720, 3163, 3578, 3800],
                ],
                [
                    'year' => 2024,
                    'closed' => [333, 628, 980, 1273, 1497, 1983, 2284, 2626, 2990, 3415, 3796, 4082],
                ],
            ],
        ],
        'newcomers' => [
            'count' => 6,
            'previous' => 2,
            'total' => 10,
            'milestones' => [
                ['First issues', 3],
                ['First changes', 3],
                ['First merges', 4],
            ],
            'people' => [
                [
                    'name' => 'Lea Brandt',
                    'what' => 'First issue #111592',
                    'kind' => 'issue',
                    'tag' => null,
                    'title' => 'DataHandler: Moving a content element puts its translations at the top of the page if the target element is not translated',
                    'status' => 'Waiting for a first answer',
                    'state' => 'waiting',
                    'time' => 'Nov 25 · open for 6 days',
                    'needsHelp' => true,
                ],
                [
                    'name' => 'Tobias Rehm',
                    'what' => 'First merge: change 98217',
                    'kind' => 'change',
                    'tag' => 'BUGFIX',
                    'title' => 'Let stacked notifications use the viewport height',
                    'status' => 'Merged',
                    'state' => 'merged',
                    'time' => 'Dec 1 · merged by Georg Ringer',
                    'needsHelp' => false,
                ],
                [
                    'name' => 'Mira Osten',
                    'what' => 'First merge: change 97163',
                    'kind' => 'change',
                    'tag' => 'BUGFIX',
                    'title' => 'Discard workspace version on history rollback',
                    'status' => 'Merged',
                    'state' => 'merged',
                    'time' => 'Nov 30 · merged by Georg Ringer',
                    'needsHelp' => false,
                ],
                [
                    'name' => 'Jonas Feld',
                    'what' => 'First merge: change 98092',
                    'kind' => 'change',
                    'tag' => 'TASK',
                    'title' => 'Change MFA deactivation confirmation text',
                    'status' => 'Merged',
                    'state' => 'merged',
                    'time' => 'Nov 30 · merged by Garvin Hicking',
                    'needsHelp' => false,
                ],
                [
                    'name' => 'Clara Wendt',
                    'what' => 'First merge: change 98097',
                    'kind' => 'change',
                    'tag' => 'BUGFIX',
                    'title' => 'Continue language pack update on transfer errors',
                    'status' => 'Merged',
                    'state' => 'merged',
                    'time' => 'Nov 29 · merged by Georg Ringer',
                    'needsHelp' => false,
                ],
                [
                    'name' => 'Felix Haber',
                    'what' => 'First issue #111643',
                    'kind' => 'issue',
                    'tag' => null,
                    'title' => 'Cache flush AJAX request is sent with Content-Type: text/plain, blocked by OWASP CRS rule 920420',
                    'status' => 'In review',
                    'state' => 'review',
                    'time' => 'Nov 27',
                    'needsHelp' => false,
                ],
            ],
        ],
    ];
    }
}
