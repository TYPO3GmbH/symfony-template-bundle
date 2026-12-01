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
 * The dashboard of the Reimbursement Tool for a budget owner: reimbursements
 * to review, contribution rewards to redeem and the own reimbursements.
 * "status" is the state of the application: 0 draft, 1 submitted,
 * 2 approved, 3 paid, 4 declined.
 */
final class ExampleReimbursementDashboardDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/reimbursement-dashboard';
    }

    public function getData(): array
    {
        return [
            'reimbursementsToApprove' => [
                ['id' => 1187, 'description' => 'Travel to the Content Team sprint in Berlin', 'amount' => 412.80, 'submittedBy' => 'Mira Svensson', 'submittedAt' => '2026-11-27 09:13'],
                ['id' => 1192, 'description' => 'Hotel for the Content Team sprint', 'amount' => 598.00, 'submittedBy' => 'Lukas Berger', 'submittedAt' => '2026-11-29 18:40'],
            ],
            'rewards' => [
                ['name' => 'Documentation rewrite of the Form Framework', 'amount' => 500.00, 'budget' => 'Content Team', 'purpose' => 'Contribution rewards 2026', 'validUntil' => '2026-12-31 23:59'],
            ],
            'reimbursements' => [
                ['id' => 1201, 'description' => 'Train tickets to the TYPO3 Developer Days', 'status' => 1, 'amount' => 238.40],
                ['id' => 1174, 'description' => 'Content Team sprint in Berlin', 'status' => 0, 'amount' => 655.10],
                ['id' => 1150, 'description' => 'Meetup catering October', 'status' => 2, 'amount' => 186.25],
            ],
        ];
    }
}
