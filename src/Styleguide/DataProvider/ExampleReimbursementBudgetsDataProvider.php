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
 * The budgets of a year in the Reimbursement Tool as an admin sees them,
 * with the state of their reports: "approved", "uploaded" or "open" (the
 * application shows a report that is late like an open one).
 */
final class ExampleReimbursementBudgetsDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/reimbursement-budgets';
    }

    public function getData(): array
    {
        return [
            'currentYear' => 2026,
            'years' => [2027, 2026, 2025, 2024],
            'budgetOwners' => ['Jane Doe', 'Lukas Berger', 'Mira Svensson', 'Tomás Rojas'],
            'organizations' => ['TYPO3 Association', 'TYPO3 GmbH'],
            'budgets' => [
                [
                    'id' => 3,
                    'number' => 3,
                    'name' => 'Core Development',
                    'owners' => ['Tomás Rojas'],
                    'reports' => [['state' => 'approved', 'periodStart' => '2026-01-01', 'periodEnd' => '2026-06-30'], ['state' => 'open', 'periodStart' => '2026-07-01', 'periodEnd' => '2026-12-31']],
                    'budget' => 60000.00,
                    'allocated' => 54000.00,
                    'spent' => 41250.00,
                    'spentPercentage' => 76.39,
                ],
                [
                    'id' => 12,
                    'number' => 12,
                    'name' => 'Content Team',
                    'owners' => ['Jane Doe', 'Lukas Berger'],
                    'reports' => [['state' => 'uploaded', 'periodStart' => '2026-01-01', 'periodEnd' => '2026-06-30'], ['state' => 'open', 'periodStart' => '2026-07-01', 'periodEnd' => '2026-12-31']],
                    'budget' => 15000.00,
                    'allocated' => 12500.00,
                    'spent' => 11520.75,
                    'spentPercentage' => 92.17,
                ],
                [
                    'id' => 17,
                    'number' => 17,
                    'name' => 'Events and Meetups',
                    'owners' => ['Mira Svensson'],
                    'reports' => [['state' => 'open', 'periodStart' => '2026-01-01', 'periodEnd' => '2026-06-30']],
                    'budget' => 8000.00,
                    'allocated' => 8000.00,
                    'spent' => 8640.20,
                    'spentPercentage' => 108.00,
                ],
                [
                    'id' => 21,
                    'number' => 21,
                    'name' => 'Accessibility Initiative',
                    'owners' => [],
                    'reports' => [],
                    'budget' => 5000.00,
                    'allocated' => 0.00,
                    'spent' => 0.00,
                    'spentPercentage' => 0.00,
                ],
            ],
            'total' => ['budget' => 88000.00, 'allocated' => 74500.00, 'spent' => 61410.95, 'spentPercentage' => 82.43],
        ];
    }
}
