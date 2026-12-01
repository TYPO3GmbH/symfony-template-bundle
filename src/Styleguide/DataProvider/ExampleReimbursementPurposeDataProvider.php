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
 * One purpose of a budget in the Reimbursement Tool: the number of
 * reimbursements per state, its funds and the users it is limited to.
 */
final class ExampleReimbursementPurposeDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/reimbursement-purpose';
    }

    public function getData(): array
    {
        return [
            'purpose' => [
                'id' => 81,
                'name' => 'Sprint Berlin',
                'budget' => ['id' => 12, 'number' => 12, 'name' => 'Content Team'],
                'reimbursements' => ['open' => 2, 'approved' => 1, 'reimbursed' => 5, 'declined' => 0],
                'estimatedCost' => 4000.00,
                'transactions' => -2615.40,
                'users' => ['jdoe' => 'Jane Doe', 'lberger' => 'Lukas Berger', 'msvensson' => 'Mira Svensson'],
            ],
        ];
    }
}
