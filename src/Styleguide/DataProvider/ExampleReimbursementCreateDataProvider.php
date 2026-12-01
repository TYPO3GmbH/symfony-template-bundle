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
 * The page of the Reimbursement Tool that starts a new reimbursement: the
 * types of reimbursement as the application names and describes them.
 */
final class ExampleReimbursementCreateDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/reimbursement-create';
    }

    public function getData(): array
    {
        return [
            'options' => [
                'reimbursement' => ['label' => 'Regular Reimbursement', 'description' => 'Hand in expenses you paid in advance.'],
                'direct_reimbursement' => ['label' => 'Direct Reimbursement', 'description' => 'Hand in expenses that need to be paid by the backoffice directly.'],
            ],
        ];
    }
}
