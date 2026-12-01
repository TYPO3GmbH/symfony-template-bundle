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
 * A reimbursement in the Reimbursement Tool as its owner sees it after the
 * budget owner returned it: a draft again, with its expenses and history
 * (newest first). An expense with "kiloMeters" is a kilometer expense.
 */
final class ExampleReimbursementViewDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/reimbursement-view';
    }

    public function getData(): array
    {
        return [
            'reimbursement' => [
                'id' => 1174,
                'description' => 'Content Team sprint in Berlin',
                'budget' => '#12 Content Team',
                'budgetConditions' => 'Only travel and accommodation costs of the sprint participants are covered. Please hand in your reimbursement within four weeks after the sprint.',
                'purpose' => 'Sprint Berlin',
                'ownerRealName' => 'Jane Doe',
                'paymentMethod' => ['typeString' => 'Bank transfer (IBAN)', 'iban' => 'DE89370400440532013000', 'bic' => 'COBADEFFXXX'],
                'address' => "Jane Doe\nMusterstraße 12\n10115 Berlin\nGermany",
                'expenses' => [
                    ['id' => 3301, 'name' => 'Train Düsseldorf – Berlin', 'kiloMeters' => null, 'currency' => 'EUR', 'amount' => 129.90, 'amountInEuro' => 129.90, 'expenseDate' => '2026-11-18'],
                    ['id' => 3302, 'name' => 'Hotel Berlin', 'kiloMeters' => null, 'currency' => 'EUR', 'amount' => 387.00, 'amountInEuro' => 387.00, 'expenseDate' => '2026-11-21'],
                    ['id' => 3303, 'name' => 'Drive to the train station', 'kiloMeters' => 46, 'currency' => 'EUR', 'amount' => 13.80, 'amountInEuro' => 13.80, 'expenseDate' => '2026-11-18'],
                    ['id' => 3304, 'name' => 'Co-working day pass', 'kiloMeters' => null, 'currency' => 'CHF', 'amount' => 118.00, 'amountInEuro' => 124.40, 'expenseDate' => '2026-11-20'],
                ],
                'total' => 655.10,
                'comments' => [
                    ['type' => 'warning', 'createdAt' => '2026-11-27 09:13', 'user' => 'Lukas Berger', 'title' => 'Reimbursement return for re-review', 'text' => 'The budget owner has returned this reimbursement to you for re-review with the reason: The receipt of the hotel is missing.'],
                    ['type' => 'success', 'createdAt' => '2026-11-25 17:02', 'user' => 'Jane Doe', 'title' => 'Reimbursement submitted', 'text' => 'This reimbursement was submitted by the owner'],
                    ['type' => 'info', 'createdAt' => '2026-11-25 16:58', 'user' => 'Jane Doe', 'title' => 'Expense added', 'text' => 'The expense "Co-working day pass" was added'],
                    ['type' => 'info', 'createdAt' => '2026-11-24 08:55', 'user' => 'Jane Doe', 'title' => 'Reimbursement created', 'text' => 'The reimbursement was created'],
                ],
            ],
        ];
    }
}
