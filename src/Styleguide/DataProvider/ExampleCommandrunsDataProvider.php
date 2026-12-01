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
 * The command runs of an application: what the jobs of its schedule did and
 * do. Shaped like the variables of the page in Forger, with arrays for its
 * objects. Times are local times as text, "now" is the moment the page was
 * rendered; a status is its value ("success", "running", ...), the page
 * gives it its label and tone.
 */
final class ExampleCommandrunsDataProvider implements DemoDataProviderInterface
{
    private const string NOW = '2026-11-30 10:42:20';

    public static function getKey(): string
    {
        return 'example/commandruns';
    }

    public function getData(): array
    {
        $steps = [
            'app:import:forge' => [
                'Import the issues changed since the last run',
                'Compare the issues with Forge',
                'Load issues of an older import again',
                'Find possible duplicates among the open issues',
            ],
            'app:import:review' => [
                'Find the changes updated since the last run',
                'Load the updated changes from Gerrit',
                'Load the open changes the updated ones affect',
                'Compare a part of the Gerrit changes with the index',
                'Load the changes the index lacks',
                'Load changes of an older import again',
            ],
            'app:import:users' => [
                'Lift the users to the current form',
                'Give each account on Gerrit to its username',
                'Take the users of the issues over',
                'Take the names of Gerrit over from the activity',
                'Ask for the accounts the admins requested',
                'Load the users from Forge',
                'Look up the users without an email in Gerrit',
                'Drop the links the sources joined',
            ],
            'app:import:backfill' => ['Lift the stored documents'],
            'app:backports' => [],
            'app:import:releases' => ['Load the releases from get.typo3.org'],
        ];

        $review = $this->run(4812, 'app:import:review', '2026-11-30 10:31:04', 'running', 676, 7412, 0, [
            'heartbeatAt' => '2026-11-30 10:42:11',
            'progressPerMinute' => 742.5,
            'phaseEndsAt' => '2026-11-30 10:56:07',
            'steps' => [
                ['name' => 'Find the changes updated since the last run', 'state' => 'done', 'current' => 17840, 'total' => null, 'percent' => null, 'seconds' => 38, 'waiting' => null],
                ['name' => 'Load the updated changes from Gerrit', 'state' => 'current', 'current' => 7500, 'total' => 17840, 'percent' => 42, 'seconds' => 629, 'waiting' => null],
                ['name' => 'Load the open changes the updated ones affect', 'state' => 'upcoming', 'current' => null, 'total' => null, 'percent' => null, 'seconds' => 0, 'waiting' => null],
                ['name' => 'Compare a part of the Gerrit changes with the index', 'state' => 'upcoming', 'current' => null, 'total' => null, 'percent' => null, 'seconds' => 0, 'waiting' => null],
                ['name' => 'Load the changes the index lacks', 'state' => 'upcoming', 'current' => null, 'total' => null, 'percent' => null, 'seconds' => 0, 'waiting' => null],
                ['name' => 'Load changes of an older import again', 'state' => 'upcoming', 'current' => null, 'total' => null, 'percent' => null, 'seconds' => 0, 'waiting' => null],
            ],
            'log' => [
                ['at' => '2026-11-30 10:31:42', 'level' => 'info', 'message' => '17,840 changes were updated since 2026-11-29 22:14, the last run that got through: the import goes on where it stopped.', 'step' => 'Find the changes updated since the last run'],
                ['at' => '2026-11-30 10:36:15', 'level' => 'notice', 'message' => 'Gerrit answered 429 Too Many Requests, waited 30 s and asked again.', 'step' => 'Load the updated changes from Gerrit'],
            ],
        ]);
        $users = $this->run(4815, 'app:import:users', '2026-11-30 10:40:02', 'running', 133, 1263, 0, [
            'heartbeatAt' => '2026-11-30 10:42:15',
            'steps' => [
                ['name' => 'Lift the users to the current form', 'state' => 'done', 'current' => 0, 'total' => null, 'percent' => null, 'seconds' => 2, 'waiting' => null],
                ['name' => 'Give each account on Gerrit to its username', 'state' => 'done', 'current' => 3, 'total' => null, 'percent' => null, 'seconds' => 4, 'waiting' => null],
                ['name' => 'Take the users of the issues over', 'state' => 'done', 'current' => 18, 'total' => null, 'percent' => null, 'seconds' => 11, 'waiting' => null],
                ['name' => 'Take the names of Gerrit over from the activity', 'state' => 'done', 'current' => 42, 'total' => null, 'percent' => null, 'seconds' => 6, 'waiting' => null],
                ['name' => 'Ask for the accounts the admins requested', 'state' => 'skipped', 'current' => null, 'total' => null, 'percent' => null, 'seconds' => 0, 'waiting' => null],
                ['name' => 'Load the users from Forge', 'state' => 'current', 'current' => 1200, 'total' => 5890, 'percent' => 20, 'seconds' => 110, 'waiting' => 'Forge allows no more requests for now, goes on at 10:43'],
                ['name' => 'Look up the users without an email in Gerrit', 'state' => 'upcoming', 'current' => null, 'total' => null, 'percent' => null, 'seconds' => 0, 'waiting' => null],
                ['name' => 'Drop the links the sources joined', 'state' => 'upcoming', 'current' => null, 'total' => null, 'percent' => null, 'seconds' => 0, 'waiting' => null],
            ],
            'log' => [
                ['at' => '2026-11-30 10:40:19', 'level' => 'info', 'message' => 'Took 18 users of the issues over, 3 of them new.', 'step' => 'Take the users of the issues over'],
                ['at' => '2026-11-30 10:41:46', 'level' => 'notice', 'message' => 'Forge allows 1,200 requests in 10 minutes: waits until 10:43.', 'step' => 'Load the users from Forge'],
            ],
        ]);

        $forgeLog = [
            ['at' => '2026-11-30 10:40:09', 'level' => 'info', 'message' => '214 issues were changed since 10:35.', 'step' => 'Import the issues changed since the last run'],
        ];
        $skipped = [
            [105432, 'Forge answered 500 Internal Server Error for /issues/105432.json.'],
            [105419, 'Forge answered 500 Internal Server Error for /issues/105419.json.'],
            [104987, 'The journal 512334 has no user.'],
            [105402, 'Forge answered 500 Internal Server Error for /issues/105402.json.'],
            [103876, 'The custom field 4 holds "13.0" which is no TYPO3 version of the list.'],
            [105388, 'Forge answered 500 Internal Server Error for /issues/105388.json.'],
            [105371, 'Forge answered 500 Internal Server Error for /issues/105371.json.'],
            [102244, 'The journal 498120 has no user.'],
            [105360, 'Forge answered 500 Internal Server Error for /issues/105360.json.'],
            [105355, 'Forge answered 500 Internal Server Error for /issues/105355.json.'],
            [105349, 'Forge answered 500 Internal Server Error for /issues/105349.json.'],
            [105341, 'Forge answered 500 Internal Server Error for /issues/105341.json.'],
            [105338, 'Forge answered 500 Internal Server Error for /issues/105338.json.'],
            [105333, 'Forge answered 500 Internal Server Error for /issues/105333.json.'],
        ];
        foreach ($skipped as $position => [$id, $message]) {
            $forgeLog[] = ['at' => sprintf('2026-11-30 10:40:%02d', 12 + $position * 3), 'level' => 'warning', 'message' => $message, 'item' => ['type' => 'issue', 'id' => (string) $id], 'step' => 'Import the issues changed since the last run'];
        }
        $forgeLog[] = ['at' => '2026-11-30 10:41:02', 'level' => 'info', 'message' => 'Compared 500 issues with Forge, 2 were outdated.', 'step' => 'Compare the issues with Forge'];
        $forgeLog[] = ['at' => '2026-11-30 10:41:06', 'level' => 'warning', 'message' => 'Gerrit does not know the change.', 'item' => ['type' => 'change', 'id' => '91877'], 'step' => 'Find possible duplicates among the open issues'];

        $backfillException = [
            'class' => 'Elastic\\Elasticsearch\\Exception\\ClientResponseException',
            'message' => '400 Bad Request: {"error":{"type":"mapper_parsing_exception","reason":"failed to parse field [activity.at] of type [date] in document with id \'change-90412\'"}}',
            'location' => 'vendor/elasticsearch/elasticsearch/src/Response/Elasticsearch.php:65',
            'trace' => [
                'vendor/elasticsearch/elasticsearch/src/Client.php:182 Elastic\\Elasticsearch\\Response\\Elasticsearch->setResponse()',
                'vendor/elasticsearch/elasticsearch/src/Traits/ClientEndpointsTrait.php:62 Elastic\\Elasticsearch\\Client->sendRequest()',
                'src/Elasticsearch/BulkWriter.php:88 Elastic\\Elasticsearch\\Client->bulk()',
                'src/Import/Backfill/SchemaBackfill.php:141 App\\Elasticsearch\\BulkWriter->flush()',
                'src/Command/SchemaBackfillCommand.php:74 App\\Import\\Backfill\\SchemaBackfill->run()',
            ],
        ];

        $runs = [
            $users,
            $this->run(4814, 'app:import:backfill', '2026-11-30 10:40:01', 'failed', 48, 1250, 0, [
                'exitCode' => 1,
                'error' => '400 Bad Request: mapper_parsing_exception, failed to parse field [activity.at] of type [date] in document with id \'change-90412\'',
                'errorType' => 'ClientResponseException',
                'log' => [
                    ['at' => '2026-11-30 10:40:03', 'level' => 'info', 'message' => '3,912 documents of version 4 wait to be lifted.', 'step' => 'Lift the stored documents'],
                    ['at' => '2026-11-30 10:40:49', 'level' => 'error', 'message' => 'The bulk request failed: 400 Bad Request.', 'step' => 'Lift the stored documents', 'exception' => $backfillException],
                ],
            ]),
            $this->run(4813, 'app:import:forge', '2026-11-30 10:40:01', 'warning', 66, 214, 15, ['log' => $forgeLog]),
            $this->run(4811, 'app:backports', '2026-11-30 10:40:00', 'success', 12, 3, 0),
            $this->run(4810, 'app:import:review', '2026-11-30 10:40:00', 'locked', 0, 0, 0),
            $this->run(4809, 'app:import:users', '2026-11-30 10:35:02', 'success', 214, 46, 0, [
                'log' => [
                    ['at' => '2026-11-30 10:35:21', 'level' => 'info', 'message' => 'Took 12 users of the issues over, 1 of them new.', 'step' => 'Take the users of the issues over'],
                    ['at' => '2026-11-30 10:36:40', 'level' => 'notice', 'message' => 'Forge allows 1,200 requests in 10 minutes: waited 40 s.', 'step' => 'Load the users from Forge'],
                    ['at' => '2026-11-30 10:38:30', 'level' => 'info', 'message' => 'Looked up 9 users without an email in Gerrit, found 4.', 'step' => 'Look up the users without an email in Gerrit'],
                ],
            ]),
            $this->run(4808, 'app:import:forge', '2026-11-30 10:35:01', 'success', 52, 188, 0, [
                'log' => [
                    ['at' => '2026-11-30 10:35:08', 'level' => 'info', 'message' => '188 issues were changed since 10:30.', 'step' => 'Import the issues changed since the last run'],
                    ['at' => '2026-11-30 10:35:51', 'level' => 'info', 'message' => 'Compared 500 issues with Forge, none was outdated.', 'step' => 'Compare the issues with Forge'],
                ],
            ]),
            $this->run(4807, 'app:import:backfill', '2026-11-30 10:35:01', 'aborted', 92, 2500, 0, ['heartbeatAt' => '2026-11-30 10:36:33']),
            $this->run(4806, 'app:backports', '2026-11-30 10:35:00', 'success', 11, 0, 0),
            $this->run(4805, 'app:import:review', '2026-11-30 10:35:00', 'locked', 0, 0, 0),
            $review,
            $this->run(4803, 'app:import:users', '2026-11-30 10:30:02', 'interrupted', 71, 12, 0, [
                'exitCode' => 0,
                'reason' => 'Interrupted: paused by mmuster',
            ]),
            $this->run(4802, 'app:import:backfill', '2026-11-30 10:30:01', 'failed', 51, 1250, 0, [
                'exitCode' => 1,
                'errorType' => 'ClientResponseException',
                'error' => "400 Bad Request: {\"error\":{\"root_cause\":[{\"type\":\"mapper_parsing_exception\",\"reason\":\"failed to parse field [activity.at] of type [date] in document with id 'change-90412'. Preview of field's value: '2026-13-01T00:00:00+00:00'\"}],\"type\":\"mapper_parsing_exception\",\"reason\":\"failed to parse field [activity.at] of type [date] in document with id 'change-90412'\",\"caused_by\":{\"type\":\"illegal_argument_exception\",\"reason\":\"failed to parse date field [2026-13-01T00:00:00+00:00] with format [strict_date_optional_time||epoch_millis]\"}},\"status\":400}\n  at vendor/elasticsearch/elasticsearch/src/Response/Elasticsearch.php:65",
            ]),
            $this->run(4801, 'app:import:forge', '2026-11-30 10:30:01', 'success', 49, 171, 0),
            $this->run(4800, 'app:import:review', '2026-11-30 10:30:00', 'cancelled', 64, 380, 0, [
                'exitCode' => 0,
                'reason' => 'Cancelled by mmuster',
            ]),
        ];

        $overviews = [
            // Overdue first: needs attention
            $this->overview(
                'app:import:backfill',
                $runs[1],
                '2026-11-30 09:30:01',
                14,
                500,
                'every 5 minutes',
                '2026-11-30 10:45:00',
                true,
                $this->history('2026-11-30 10:40:01', 300, 'ssssssssssssssssfffffffffaffaf', [1250, 3912])
            ),
            $this->overview(
                'app:import:forge',
                $runs[2],
                '2026-11-30 10:40:01',
                2,
                500,
                'every 5 minutes',
                '2026-11-30 10:45:00',
                false,
                $this->history('2026-11-30 10:40:01', 300, 'sswsssssssfssssswssssssssssssw', [214, 171])
            ),
            $this->overview(
                'app:import:review',
                $runs[4],
                '2026-11-30 10:25:00',
                1,
                500,
                'every 5 minutes',
                '2026-11-30 10:45:00',
                false,
                array_merge(
                    $this->history('2026-11-30 10:30:00', 300, 'ssssssssssssssssssssssssssc', [96, 412]),
                    [
                        ['startedAt' => '2026-11-30 10:31:04', 'status' => 'running', 'documents' => 7412],
                        ['startedAt' => '2026-11-30 10:35:00', 'status' => 'locked', 'documents' => 0],
                        ['startedAt' => '2026-11-30 10:40:00', 'status' => 'locked', 'documents' => 0],
                    ],
                )
            ),
            $this->overview(
                'app:import:users',
                $users,
                '2026-11-30 10:35:02',
                0,
                500,
                'every 5 minutes',
                '2026-11-30 10:45:00',
                false,
                $this->history('2026-11-30 10:40:02', 300, 'sssssssssssssssssssssssssssisr', [12, 64])
            ),
            $this->overview(
                'app:backports',
                $runs[3],
                '2026-11-30 10:40:00',
                0,
                500,
                'every 5 minutes',
                '2026-11-30 10:45:00',
                false,
                $this->history('2026-11-30 10:40:00', 300, 'ssssssssssssssssssssssssssssss', [0, 4])
            ),
            $this->overview(
                'app:import:releases',
                $this->run(4721, 'app:import:releases', '2026-11-30 09:00:04', 'success', 8, 0, 0),
                '2026-11-30 09:00:04',
                0,
                336,
                'every 60 minutes',
                '2026-11-30 11:00:00',
                false,
                $this->history('2026-11-30 09:00:04', 3600, 'ssssssssssssssssssssssssssssss', [0, 2])
            ),
        ];

        return [
            'now' => self::NOW,
            'retention' => '14 days',
            'maxRunsPerJob' => 500,
            'heartbeatTimeout' => 900,
            'refreshSeconds' => 15,
            'labels' => [
                'app:import:forge' => 'Update Forge issues',
                'app:import:review' => 'Update Gerrit changes',
                'app:import:users' => 'Update users',
                'app:import:backfill' => 'Lift stored documents and write the activity stream',
                'app:backports' => 'Find missing backports',
                'app:import:releases' => 'Update releases',
            ],
            'steps' => $steps,
            'usualDurations' => [
                'app:import:backfill' => 41,
                'app:import:forge' => 66,
                'app:import:review' => 252,
                'app:import:users' => 214,
                'app:backports' => 12,
                'app:import:releases' => 8,
            ],
            'pauseAll' => null,
            'pauses' => [
                'app:import:releases' => ['pausedBy' => 'mmuster', 'reason' => 'paused by mmuster', 'pausedAt' => '2026-11-30 09:15:40'],
            ],
            'queued' => [
                ['job' => 'app:backports', 'queuedBy' => 'Run now by mmuster', 'queuedAt' => '2026-11-30 10:41:50'],
            ],
            'queuedJobs' => ['app:backports'],
            'runningJobs' => ['app:import:review', 'app:import:users'],
            'blockedBy' => [],
            'next' => [
                ['job' => 'app:backports', 'at' => '2026-11-30 10:45:00', 'schedule' => 'every 5 minutes'],
                ['job' => 'app:import:backfill', 'at' => '2026-11-30 10:45:00', 'schedule' => 'every 5 minutes'],
                ['job' => 'app:import:forge', 'at' => '2026-11-30 10:45:00', 'schedule' => 'every 5 minutes'],
                ['job' => 'app:import:review', 'at' => '2026-11-30 10:45:00', 'schedule' => 'every 5 minutes'],
                ['job' => 'app:import:users', 'at' => '2026-11-30 10:45:00', 'schedule' => 'every 5 minutes'],
                ['job' => 'app:import:releases', 'at' => '2026-11-30 11:00:00', 'schedule' => 'every 60 minutes'],
            ],
            'jobs' => $overviews,
            'overdue' => array_values(array_filter($overviews, static fn (array $overview): bool => $overview['overdue'])),
            'running' => [$review, $users],
            'failedRuns' => array_sum(array_column($overviews, 'failures')),
            'job' => null,
            'problemsOnly' => false,
            'runs' => $runs,
            'limit' => 50,
            'maxLimit' => 500,
        ];
    }

    /**
     * A run as the list shows it. What a run has only at times (its steps,
     * its log, its error) comes with $more.
     *
     * @param array<string, mixed> $more
     *
     * @return array<string, mixed>
     */
    private function run(int $id, string $job, string $startedAt, string $status, int $duration, int $documents, int $warnings, array $more = []): array
    {
        return array_merge([
            'id' => $id,
            'job' => $job,
            'host' => 'forger-worker-1',
            'pid' => 20000 + $id,
            'startedAt' => $startedAt,
            'heartbeatAt' => date('Y-m-d H:i:s', (int) strtotime($startedAt) + $duration),
            'status' => $status,
            'duration' => $duration,
            'documents' => $documents,
            'warnings' => $warnings,
            'exitCode' => 'success' === $status || 'warning' === $status ? 0 : null,
            'error' => null,
            'errorType' => null,
            'reason' => null,
            'legacyWarnings' => [],
            'moreWarnings' => 0,
            'log' => [],
            'steps' => [],
            'progressPerMinute' => null,
            'phaseEndsAt' => null,
            'stopping' => false,
            'stopReason' => null,
        ], $more);
    }

    /**
     * A job of the schedule with its latest runs.
     *
     * @param array<string, mixed>       $lastRun
     * @param list<array<string, mixed>> $history
     *
     * @return array<string, mixed>
     */
    private function overview(string $job, array $lastRun, string $lastSuccess, int $failures, int $runs, string $schedule, string $nextRun, bool $overdue, array $history): array
    {
        return [
            'job' => $job,
            'lastRun' => ['startedAt' => $lastRun['startedAt'], 'status' => $lastRun['status']],
            'lastSuccess' => $lastSuccess,
            'failures' => $failures,
            'runs' => $runs,
            'schedule' => $schedule,
            'nextRun' => $nextRun,
            'overdue' => $overdue,
            'needsAttention' => $overdue || in_array($lastRun['status'], ['failed', 'aborted'], true),
            'history' => $history,
        ];
    }

    /**
     * The latest runs of a job, oldest first: one letter per run (s success,
     * w warning, f failed, a aborted, l locked, i interrupted, c cancelled,
     * r running), the last one started at $last, the others every $interval
     * seconds before it. The documents of a run lie between the two numbers.
     *
     * @param array{int, int} $documents
     *
     * @return list<array{startedAt: string, status: string, documents: int}>
     */
    private function history(string $last, int $interval, string $pattern, array $documents): array
    {
        $statuses = ['s' => 'success', 'w' => 'warning', 'f' => 'failed', 'a' => 'aborted', 'l' => 'locked', 'i' => 'interrupted', 'c' => 'cancelled', 'r' => 'running'];
        $count = strlen($pattern);
        $history = [];
        foreach (str_split($pattern) as $position => $letter) {
            $status = $statuses[$letter];
            $history[] = [
                'startedAt' => date('Y-m-d H:i:s', (int) strtotime($last) - ($count - 1 - $position) * $interval),
                'status' => $status,
                'documents' => 'locked' === $status ? 0 : $documents[0] + ($position * 37) % max(1, $documents[1] - $documents[0] + 1),
            ];
        }

        return $history;
    }
}
