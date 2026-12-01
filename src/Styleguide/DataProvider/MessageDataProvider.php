<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class MessageDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'message';
    }

    public function getData(): array
    {
        return [
            'comments' => [
                ['type' => 'success', 'createdAt' => 'Dec 1, 2026, 10:42', 'user' => 'Jane Doe', 'title' => 'Reimbursement marked as paid', 'text' => 'This reimbursement was marked as paid by the owner'],
                ['type' => 'success', 'createdAt' => 'Nov 28, 2026, 16:05', 'user' => 'Lukas Berger', 'title' => 'Reimbursement approved', 'text' => 'This reimbursement was approved'],
                ['type' => 'warning', 'createdAt' => 'Nov 27, 2026, 09:13', 'user' => 'Lukas Berger', 'title' => 'Reimbursement return for re-review', 'text' => 'The budget owner has returned this reimbursement to you for re-review with the reason: The receipt of the hotel is missing.'],
                ['type' => 'info', 'createdAt' => 'Nov 26, 2026, 14:30', 'user' => 'Jane Doe', 'title' => 'Expense added', 'text' => 'The expense "Hotel Berlin" was added'],
                ['type' => 'danger', 'createdAt' => 'Nov 25, 2026, 11:02', 'user' => 'Mira Svensson', 'title' => 'Reimbursement declined', 'text' => 'This reimbursement was declined for the following reason: Travel costs are covered by the event.'],
                ['type' => 'info', 'createdAt' => 'Nov 24, 2026, 08:55', 'user' => 'Jane Doe', 'title' => 'Reimbursement created', 'text' => 'The reimbursement was created'],
            ],
        ];
    }
}
