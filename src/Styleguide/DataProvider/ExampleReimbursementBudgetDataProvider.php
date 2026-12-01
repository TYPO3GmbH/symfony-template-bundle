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
 * One budget in the Reimbursement Tool as an admin sees it: its funds, the
 * number of reimbursements per state, purposes, owners, board members,
 * reports and documents.
 */
final class ExampleReimbursementBudgetDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/reimbursement-budget';
    }

    public function getData(): array
    {
        return [
            'budget' => [
                'id' => 12,
                'number' => 12,
                'name' => 'Content Team',
                'year' => 2026,
                'active' => true,
                'hasAgreement' => true,
                'budget' => 15000.00,
                'allocated' => 12500.00,
                'spent' => 11520.75,
                'reimbursements' => ['open' => 2, 'approved' => 1, 'reimbursed' => 14, 'declined' => 1],
                'contributionRewards' => 3,
                'purposes' => [
                    ['id' => 81, 'name' => 'Sprint Berlin', 'date' => '2026-12-31', 'estimatedCost' => 4000.00, 'actualCost' => 2615.40],
                    ['id' => 82, 'name' => 'Documentation workshops', 'date' => '2026-12-31', 'estimatedCost' => 3500.00, 'actualCost' => 3480.00],
                    ['id' => 83, 'name' => 'Contribution rewards 2026', 'date' => '2026-12-31', 'estimatedCost' => 5000.00, 'actualCost' => 5425.35],
                ],
                'owners' => ['jdoe' => 'Jane Doe', 'lberger' => 'Lukas Berger'],
                'responsibleBoardMembers' => ['msvensson' => 'Mira Svensson'],
                'reports' => [
                    ['id' => 211, 'periodStart' => '2026-01-01', 'periodEnd' => '2026-06-30', 'handInDate' => '2026-07-31', 'uploadedBy' => 'Jane Doe', 'uploadedAt' => '2026-07-28 14:20', 'approved' => false, 'publicReportUrl' => 'https://typo3.org/article/content-team-report-h1-2026', 'hasFile' => true],
                    ['id' => 212, 'periodStart' => '2026-07-01', 'periodEnd' => '2026-12-31', 'handInDate' => '2027-01-31', 'uploadedBy' => null, 'uploadedAt' => null, 'approved' => false, 'publicReportUrl' => null, 'hasFile' => false],
                ],
                'documents' => [
                    ['id' => 9, 'name' => 'Sprint planning Berlin', 'uploadedBy' => 'Lukas Berger', 'uploadedAt' => '2026-09-02 10:05'],
                ],
            ],
        ];
    }
}
