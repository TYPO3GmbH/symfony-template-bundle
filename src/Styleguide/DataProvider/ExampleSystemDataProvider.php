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
 * A system page: what an application runs on and whether its data is
 * complete. Results are status pills (label and tone), shares are computed
 * here as percentages.
 */
final class ExampleSystemDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/system';
    }

    public function getData(): array
    {
        $ok = ['label' => 'OK', 'tone' => 'success'];
        $attention = ['label' => 'Attention', 'tone' => 'warning'];

        $users = ['withLogin' => 4731, 'total' => 5890];
        $userShare = $users['withLogin'] / $users['total'];
        $sweepShare = 0.64;
        $forgeShare = 0.998;

        $pending = [
            $this->pendingCheck('Forge issues index', 'issues', 3, $attention, 18412, [
                ['label' => 'Version 3', 'documents' => 16980, 'state' => 'current'],
                ['label' => 'Version 2', 'documents' => 1204, 'state' => 'backfill'],
                ['label' => 'Version 1', 'documents' => 228, 'state' => 'import'],
            ], 'The index of the issues holds documents that an older import wrote. The backfill lifts those of version 2 without a request, the import loads those of version 1 again when it runs next.'),
            $this->pendingCheck('Gerrit changes index', 'changes', 5, $ok, 241907, [
                ['label' => 'Version 5', 'documents' => 241907, 'state' => 'current'],
            ], null),
        ];
        $outdated = 1432;
        $liftable = 1204;

        return [
            'overall' => $attention,
            'notOk' => ['Imports'],
            'sectionCount' => 6,
            'tiles' => [
                ['label' => 'Overall', 'result' => $attention, 'value' => '1 of 6', 'note' => 'Look at: Imports', 'anchor' => null, 'share' => null],
                ['label' => 'Setup', 'result' => $ok, 'value' => 'All set', 'note' => '8 settings', 'anchor' => 'system-setup', 'share' => null],
                ['label' => 'Elasticsearch', 'result' => $ok, 'value' => '8.15.2', 'note' => 'Green · 3 nodes', 'anchor' => 'system-elasticsearch', 'share' => null],
                ['label' => 'Indices', 'result' => $ok, 'value' => number_format(260319), 'note' => 'documents in 3 indices · 1.8 GB', 'anchor' => 'system-indices', 'share' => null],
                ['label' => 'Imports', 'result' => $attention, 'value' => number_format($outdated) . ' outdated', 'note' => number_format($outdated - $liftable) . ' wait for the imports · ' . number_format($liftable) . ' for the backfill · Gerrit round at 64 %', 'anchor' => 'system-imports', 'share' => null],
                ['label' => 'Users with a TYPO3 login', 'result' => $ok, 'value' => floor($userShare * 100) . ' %', 'note' => number_format($users['withLogin']) . ' of ' . number_format($users['total']) . ' people', 'anchor' => 'system-users', 'share' => round($userShare * 100, 1)],
            ],
            'setup' => [
                ['name' => 'ELASTICSEARCH_URL', 'usedFor' => 'The address of the search cluster', 'detail' => 'Set to a host in the private network.', 'problem' => null, 'action' => null, 'result' => $ok],
                ['name' => 'GERRIT_BASE_URL', 'usedFor' => 'Where the changes are loaded from', 'detail' => null, 'problem' => null, 'action' => null, 'result' => $ok],
                ['name' => 'FORGE_API_KEY', 'usedFor' => 'Reads the issues with the rights of a service user', 'detail' => 'The key was set 214 days ago.', 'problem' => null, 'action' => null, 'result' => $ok],
                ['name' => 'TYPO3_OAUTH_CLIENT_ID', 'usedFor' => 'Lets people sign in with their TYPO3 account', 'detail' => null, 'problem' => null, 'action' => ['label' => 'Open the client settings', 'url' => '#'], 'result' => $ok],
                ['name' => 'MAILER_DSN', 'usedFor' => 'Sends the notifications of the watch lists', 'detail' => null, 'problem' => null, 'action' => null, 'result' => $ok],
            ],
            'elasticsearch' => [
                'version' => '8.15.2',
                'supportedMajors' => '7 and 8',
                'minimumVersion' => '7.10',
                'versionResult' => $ok,
                'cluster' => 'forger-prod',
                'summary' => 'Green · 3 nodes · 0 unassigned shards',
                'healthResult' => $ok,
            ],
            'indices' => [
                ['alias' => 'forger_issue', 'index' => 'forger_issue_v3', 'documents' => number_format(18412), 'size' => '312 MB', 'result' => $ok, 'detail' => null],
                ['alias' => 'forger_change', 'index' => 'forger_change_v5', 'documents' => number_format(241907), 'size' => '1.4 GB', 'result' => $ok, 'detail' => null],
                ['alias' => 'forger_person', 'index' => 'forger_person_v2', 'documents' => '–', 'size' => '–', 'result' => $attention, 'detail' => 'The configuration has changed. Run app:elasticsearch:setup to rebuild the index.'],
            ],
            'versionLegend' => [
                ['label' => 'Current', 'color' => 'success'],
                ['label' => 'The backfill lifts them', 'color' => 'warning'],
                ['label' => 'The import loads them again', 'color' => 'danger'],
            ],
            'sweep' => [
                'result' => $attention,
                'figure' => floor($sweepShare * 100) . ' %',
                'share' => round($sweepShare * 100, 1),
                'facts' => [
                    ['Started', '30 Nov 2026, 22:10'],
                    ['Down to', '14 Mar 2024'],
                    ['Missing', number_format(37)],
                    ['Removed', number_format(2)],
                ],
                'last' => [
                    ['Started', '29 Nov 2026, 21:45'],
                    ['Finished', '30 Nov 2026, 22:05'],
                    ['Missing', number_format(0)],
                    ['Removed', number_format(1)],
                ],
                'hint' => 'Each run of "Update Gerrit changes" compares up to 10,000 changes with Gerrit, from the newest to the oldest. It loads those the index lacks and removes those Gerrit does not show. A round takes half an hour when the index is complete. The check is fine once a round found nothing to add or remove.',
            ],
            'forge' => [
                'result' => $ok,
                'figure' => floor($forgeShare * 100) . ' %',
                'share' => round($forgeShare * 100, 1),
                'facts' => [
                    ['Compared', '1 Dec 2026, 08:30'],
                    ['Alike since', '–'],
                    ['On Forge', number_format(18455)],
                    ['In the index', number_format(18412)],
                    ['Differ', number_format(43)],
                    ['Ranges compared', number_format(6)],
                    ['Missing, last run', number_format(12)],
                    ['Removed, last run', number_format(0)],
                ],
                'hint' => 'Each run of "Update Forge issues" that is up to date counts the issues on Forge and in the index. Where the numbers differ, it narrows down the ranges of numbers that differ, loads the issues the index lacks and removes those Forge does not show. The next runs go on until the numbers are alike.',
            ],
            'pending' => $pending,
            'users' => [
                'result' => $ok,
                'summary' => '4,731 of 5,890 people have a TYPO3 login',
                'reasons' => '1,159 have none: 802 never signed in, 357 have no email address that matches.',
                'emails' => '212 accounts share an email address with another one.',
                'hint' => 'People without a login cannot be linked to their TYPO3 account. Their activity still counts.',
                'withoutUsername' => '37 accounts of Forge and Gerrit without a username: ask their source or link them under People',
            ],
            'application' => [
                ['PHP', '8.4.3'],
                ['Symfony', '7.4.1'],
            ],
        ];
    }

    /**
     * An import check: the documents by the version that wrote them as a
     * bar (parts in percent) and as rows.
     *
     * @param array<string, string>                                                    $result
     * @param list<array{label: string, documents: int, state: string}> $versions
     *
     * @return array<string, mixed>
     */
    private function pendingCheck(string $label, string $noun, int $version, array $result, int $documents, array $versions, ?string $description): array
    {
        $matches = 0;
        $rows = [];
        $colors = ['current' => 'success', 'backfill' => 'warning', 'import' => 'danger'];
        $states = ['current' => 'current', 'backfill' => 'the backfill lifts them', 'import' => 'the import loads them again'];
        foreach ($versions as $row) {
            $matches += $row['state'] === 'current' ? 0 : $row['documents'];
            $rows[] = [
                'label' => $row['label'],
                'documents' => number_format($row['documents']),
                'width' => round($row['documents'] / $documents * 100, 2),
                'color' => $colors[$row['state']],
                'state' => $states[$row['state']],
            ];
        }

        return [
            'label' => $label,
            'result' => $result,
            'figure' => number_format($matches),
            'figureLabel' => 'of ' . number_format($documents) . ' ' . $noun . ' come from an import before version ' . $version,
            'versions' => $rows,
            'description' => $description,
        ];
    }
}
