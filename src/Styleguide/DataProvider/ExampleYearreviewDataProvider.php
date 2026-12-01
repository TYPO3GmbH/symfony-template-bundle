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
 * The year in review of a project: key figures with their change since the
 * year before, monthly charts, tables, a heatmap and the releases. Every
 * derived value (differences, tones, shares, heights, heat levels) is
 * computed here.
 */
final class ExampleYearreviewDataProvider implements DemoDataProviderInterface
{
    private const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

    public static function getKey(): string
    {
        return 'example/yearreview';
    }

    public function getData(): array
    {
        $year = 2026;

        return [
            'year' => $year,
            'before' => 'Jan 1 to Dec 1, 2025',
            'period' => 'Jan 1 to Dec 1, 2026',
            'years' => ['newer' => false, 'shown' => [2026, 2025, 2024, 2023, 2022], 'older' => true],
            'tiles' => [
                'changes' => [
                    $this->tile('Changes merged', 4812, 4390, 'Merged into main and the branches', true),
                    $this->tile('On main', 2236, 2051, 'Merged into the development branch', true),
                    $this->tile('Backports', 2576, 2339, 'The same fix in an older version', true),
                    $this->tile('Breaking changes', 41, 57, 'Changes with the tag "[!!!]"', null),
                ],
                'lines' => [
                    $this->tile('Lines added', 318440, 281905, 'In merged changes', null),
                    $this->tile('Lines removed', 274118, 302660, 'In merged changes', null),
                ],
                'reviews' => [
                    $this->tile('Reviews', 19764, 17212, 'Votes and comments on changes', true),
                    $this->tile('Median days to merge', 6, 8, 'From the first upload to the merge', false),
                ],
                'issues' => [
                    $this->tile('Issues created', 1893, 1744, 'New issues on the forge', null),
                    $this->tile('Issues resolved', 1672, 1530, 'Resolved or closed', true),
                    $this->tile('Comments', 14226, 13510, 'On issues', null),
                    $this->tile('Open at the end', 1180, 1291, 'Issues still open', false),
                ],
                'people' => [
                    $this->tile('Active people', 612, 587, 'With at least one event', true),
                    $this->tile('New people', 148, 131, 'Their first event was this year', true),
                    $this->tile('Merged a change', 203, 214, 'At least one change merged', true),
                ],
                'security' => [
                    $this->tile('Advisories', 7, 9, 'Security bulletins', false),
                    $this->tile('CVEs', 11, 12, 'Referenced by the advisories', false),
                ],
                'releases' => [
                    $this->tile('Releases', 38, 41, 'Sprint and patch releases', null),
                    $this->tile('With security fixes', 9, 11, 'Releases with an advisory', false),
                ],
            ],
            'changeMonths' => $this->months(
                [352, 389, 411, 398, 372, 405, 361, 347, 418, 436, 402, 121],
                [331, 352, 377, 365, 340, 371, 329, 318, 380, 391, 369, 367],
            ),
            'issueMonths' => $this->months(
                [152, 148, 171, 166, 158, 174, 149, 143, 172, 181, 161, 47],
                [139, 141, 158, 152, 149, 160, 138, 130, 158, 166, 151, 144],
            ),
            'typeRows' => $this->shares([
                ['label' => 'Bugfix', 'main' => 812, 'backports' => 1394],
                ['label' => 'Task', 'main' => 691, 'backports' => 702],
                ['label' => 'Feature', 'main' => 264, 'backports' => 88],
                ['label' => 'Documentation', 'main' => 198, 'backports' => 241],
                ['label' => 'Security', 'main' => 36, 'backports' => 79],
                ['label' => 'Without tag', 'main' => 235, 'backports' => 72],
            ]),
            'branches' => $this->shares([
                ['label' => 'main', 'total' => 2236],
                ['label' => '14.0', 'total' => 1104],
                ['label' => '13.4', 'total' => 872],
                ['label' => '12.4', 'total' => 546],
                ['label' => '11.5', 'total' => 54],
            ]),
            'issueTrackers' => $this->shares([
                ['label' => 'Bug', 'total' => 1124, 'previous' => 1068],
                ['label' => 'Task', 'total' => 402, 'previous' => 371],
                ['label' => 'Feature Request', 'total' => 213, 'previous' => 190],
                ['label' => 'Story', 'total' => 97, 'previous' => 81],
                ['label' => 'Epic', 'total' => 57, 'previous' => 34],
            ]),
            'mostActive' => $this->people(),
            'weekHours' => $this->weekHours(),
            'newcomers' => [
                ['label' => 'First comment', 'now' => 96, 'then' => 88],
                ['label' => 'First issue', 'now' => 51, 'then' => 44],
                ['label' => 'First change uploaded', 'now' => 72, 'then' => 63],
                ['label' => 'First change merged', 'now' => 38, 'then' => 41],
                ['label' => 'First review', 'now' => 27, 'then' => 22],
            ],
            'crews' => [
                ['label' => 'Changes merged', 'description' => 'The people who merged a change', 'people' => 203, 'carriers' => 14],
                ['label' => 'Reviews', 'description' => 'The people who voted or commented on a change', 'people' => 341, 'carriers' => 22],
                ['label' => 'Issue comments', 'description' => 'The people who commented on an issue', 'people' => 458, 'carriers' => 19],
            ],
            'advisories' => [
                ['id' => 'TYPO3-CORE-SA-2026-007', 'title' => 'Information disclosure in the backend user settings', 'branches' => '14.0, 13.4, 12.4', 'cves' => 'CVE-2026-31247', 'date' => 'Nov 12, 2026'],
                ['id' => 'TYPO3-CORE-SA-2026-006', 'title' => 'Cross-site scripting in the form framework', 'branches' => '14.0, 13.4', 'cves' => 'CVE-2026-27810, CVE-2026-27811', 'date' => 'Sep 23, 2026'],
                ['id' => 'TYPO3-CORE-SA-2026-005', 'title' => 'Broken access control in the file list', 'branches' => '13.4, 12.4', 'cves' => 'CVE-2026-22093', 'date' => 'Jul 8, 2026'],
                ['id' => 'TYPO3-CORE-SA-2026-004', 'title' => 'Denial of service in the indexed search', 'branches' => '14.0, 13.4, 12.4', 'cves' => 'CVE-2026-18754', 'date' => 'May 20, 2026'],
                ['id' => 'TYPO3-CORE-SA-2026-003', 'title' => 'Insecure deserialization in the extension manager', 'branches' => '12.4, 11.5', 'cves' => 'CVE-2026-14402', 'date' => 'Apr 2, 2026'],
            ],
            'releaseLegend' => [
                ['label' => 'Sprint', 'tone' => 'info'],
                ['label' => 'Patch', 'tone' => 'neutral'],
                ['label' => 'ELTS', 'tone' => 'purple'],
                ['label' => 'With security fixes', 'tone' => 'warning'],
            ],
            'releaseMajors' => $this->releaseMajors(),
        ];
    }

    /**
     * A key figure: the value, its difference to the window before and the
     * tone of the arrow. $higherIsBetter is null when neither is better.
     *
     * @return array<string, mixed>
     */
    private function tile(string $label, int $value, int $previous, string $description, ?bool $higherIsBetter): array
    {
        $difference = $value - $previous;
        $tone = 'neutral';
        if ($difference !== 0 && $higherIsBetter !== null) {
            $tone = ($difference > 0) === $higherIsBetter ? 'better' : 'worse';
        }

        return [
            'label' => $label,
            'value' => $value,
            'previous' => $previous,
            'difference' => $difference,
            'tone' => $tone,
            'description' => $description,
        ];
    }

    /**
     * Twelve months of this year beside those of the year before, with the
     * heights of the bars in percent of the maximum. The last month of the
     * year is still open.
     *
     * @param list<int> $values
     * @param list<int> $previous
     *
     * @return array<string, mixed>
     */
    private function months(array $values, array $previous): array
    {
        $maximum = (int)(ceil(max(max($values), max($previous)) / 50) * 50);
        $months = [];
        foreach (self::MONTHS as $index => $month) {
            $months[] = [
                'month' => $month,
                'initial' => $month[0],
                'value' => $values[$index],
                'previous' => $previous[$index],
                'height' => round($values[$index] / $maximum * 100, 1),
                'previousHeight' => round($previous[$index] / $maximum * 100, 1),
                'soFar' => $index === 11,
                'title' => $month . ': ' . $values[$index] . ' in 2026, ' . $previous[$index] . ' in 2025',
            ];
        }

        return ['maximum' => $maximum, 'months' => $months];
    }

    /**
     * Adds the total and the share of the largest to each row.
     *
     * @param list<array<string, mixed>> $rows
     *
     * @return list<array<string, mixed>>
     */
    private function shares(array $rows): array
    {
        foreach ($rows as &$row) {
            $row['total'] ??= $row['main'] + $row['backports'];
        }
        unset($row);
        $maximum = max(array_column($rows, 'total'));
        foreach ($rows as &$row) {
            $row['share'] = round($row['total'] / $maximum * 100, 1);
        }

        return $rows;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function people(): array
    {
        $people = [
            ['Lukas Berger', 1840, 412, 388, 960, 38, 54, 61240],
            ['Mira Svensson', 1522, 301, 287, 744, 61, 129, 40118],
            ['Jane Doe', 1288, 264, 251, 590, 92, 91, 35877],
            ['Tomasz Nowak', 1105, 188, 176, 533, 74, 134, 22940],
            ['Anna Keller', 964, 143, 131, 402, 97, 191, 18302],
            ['Pablo Ortega', 871, 197, 184, 341, 28, 121, 27415],
            ['Sofia Rossi', 790, 112, 104, 366, 66, 142, 14120],
            ['Jonas Hartmann', 702, 98, 91, 307, 85, 121, 11893],
            ['Elena Petrova', 655, 121, 110, 242, 43, 139, 16730],
            ['David Chen', 598, 86, 79, 251, 52, 130, 9275],
        ];
        $maximum = $people[0][1];
        $rows = [];
        foreach ($people as $index => [$name, $events, $changes, $merged, $reviews, $issues, $comments, $lines]) {
            $rows[] = [
                'rank' => $index + 1,
                'name' => $name,
                'events' => $events,
                'share' => round($events / $maximum * 100, 1),
                'figures' => [$changes, $merged, $reviews, $issues, $comments],
                'lines' => $lines,
            ];
        }

        return $rows;
    }

    /**
     * The events per weekday and hour as seven heat levels (0 for none),
     * relative to the busiest cell.
     *
     * @return array<string, mixed>
     */
    private function weekHours(): array
    {
        $hourCurve = [2, 1, 1, 1, 1, 2, 4, 8, 14, 20, 24, 26, 22, 24, 27, 28, 26, 23, 19, 16, 14, 12, 8, 4];
        $weekdayCurve = [100, 108, 112, 105, 92, 34, 27];
        $names = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $counts = [];
        $maximum = 0;
        foreach ($names as $day => $name) {
            foreach ($hourCurve as $hour => $weight) {
                $count = (int)round($weight * $weekdayCurve[$day] / 10 + (($day * 5 + $hour * 3) % 7));
                $counts[$day][$hour] = $count;
                $maximum = max($maximum, $count);
            }
        }

        $rows = [];
        foreach ($names as $day => $name) {
            $cells = [];
            foreach ($counts[$day] as $hour => $count) {
                $cells[] = [
                    'count' => $count,
                    'level' => $count > 0 ? max(1, (int)ceil($count / $maximum * 7)) : 0,
                    'title' => substr($name, 0, 3) . ' ' . $hour . ':00–' . ($hour + 1) . ':00: ' . $count,
                ];
            }
            $rows[] = ['name' => $name, 'cells' => $cells];
        }

        return [
            'rows' => $rows,
            'hours' => range(0, 23),
            'levels' => range(0, 7),
            'busiest' => 'Wednesday from 15:00 to 16:00',
            'weekendShare' => 7,
            'timezone' => 'UTC',
        ];
    }

    /**
     * Where a day ("Apr 21") stands in the year, in percent.
     */
    private function positionInYear(string $date): float
    {
        $day = \DateTimeImmutable::createFromFormat('!M j Y', $date . ' 2026');

        return $day === false ? 0.0 : round((int)$day->format('z') / 365 * 100, 2);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function releaseMajors(): array
    {
        $majors = [
            ['major' => '14.0', 'badge' => null, 'minors' => [
                '14.0' => [['14.0.0', 'sprint', 'Apr 21', false], ['14.0.1', 'patch', 'May 20', true], ['14.0.2', 'patch', 'Jul 8', true], ['14.0.3', 'patch', 'Sep 23', true], ['14.0.4', 'patch', 'Nov 12', true]],
            ]],
            ['major' => '13.4', 'badge' => ['label' => 'LTS 13.4', 'tone' => 'success'], 'minors' => [
                '13.4' => [['13.4.9', 'patch', 'Jan 14', false], ['13.4.10', 'patch', 'Feb 18', false], ['13.4.11', 'patch', 'Mar 25', false], ['13.4.12', 'patch', 'May 20', true], ['13.4.13', 'patch', 'Jul 8', true], ['13.4.14', 'patch', 'Sep 23', true], ['13.4.15', 'patch', 'Nov 12', true]],
            ]],
            ['major' => '12.4', 'badge' => ['label' => 'LTS 12.4', 'tone' => 'success'], 'minors' => [
                '12.4' => [['12.4.27', 'patch', 'Jan 14', false], ['12.4.28', 'patch', 'Mar 25', false], ['12.4.29', 'patch', 'May 20', true], ['12.4.30', 'patch', 'Jul 8', true], ['12.4.31', 'patch', 'Sep 23', true], ['12.4.32', 'patch', 'Nov 12', true]],
            ]],
            ['major' => '11.5', 'badge' => ['label' => 'ELTS', 'tone' => 'purple'], 'minors' => [
                '11.5' => [['11.5.43', 'elts', 'Feb 4', false], ['11.5.44', 'elts', 'Apr 2', true], ['11.5.45', 'elts', 'Jul 8', true], ['11.5.46', 'elts', 'Nov 12', true]],
            ]],
        ];

        $result = [];
        foreach ($majors as $major) {
            $minors = [];
            $releases = $security = $elts = 0;
            $latest = null;
            foreach ($major['minors'] as $minor => $list) {
                $items = [];
                foreach ($list as [$version, $type, $date, $hasSecurity]) {
                    $isElts = $type === 'elts';
                    $tone = $hasSecurity ? 'warning' : ($isElts ? 'purple' : ($type === 'sprint' ? 'info' : 'neutral'));
                    $items[] = [
                        'version' => $version,
                        'tone' => $tone,
                        'type' => $isElts ? 'patch' : $type,
                        'elts' => $isElts,
                        'security' => $hasSecurity,
                        'position' => $this->positionInYear($date),
                        'title' => $version . ', ' . ($isElts ? 'ELTS' : ucfirst($type)) . ', ' . $date . ', 2026' . ($hasSecurity ? ', with security fixes' : ''),
                    ];
                    ++$releases;
                    $security += $hasSecurity ? 1 : 0;
                    $elts += $isElts ? 1 : 0;
                    $latest = ['version' => $version, 'date' => $date];
                }
                $minors[] = ['version' => $minor, 'releases' => $items];
            }
            $result[] = [
                'major' => $major['major'],
                'badge' => $major['badge'],
                'releaseCount' => $releases,
                'securityCount' => $security,
                'eltsCount' => $elts,
                'minors' => $minors,
                'latest' => $latest,
            ];
        }

        return $result;
    }
}
