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
 * The payment methods of a user in the Reimbursement Tool. "type" is the
 * type of the application: 1 IBAN, 2 Paypal, 3 custom.
 */
final class ExampleReimbursementPaymentMethodsDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/reimbursement-payment-methods';
    }

    public function getData(): array
    {
        return [
            'paymentMethods' => [
                ['id' => 41, 'type' => 1, 'typeString' => 'Bank transfer (IBAN)', 'iban' => 'DE89370400440532013000', 'prefered' => true],
                ['id' => 57, 'type' => 2, 'typeString' => 'Paypal', 'paypalEmail' => 'jane.doe@example.com', 'prefered' => false],
                ['id' => 63, 'type' => 3, 'typeString' => 'Custom payment method', 'bankName' => 'Equity Bank Kenya', 'accountNumber' => '0180293746512', 'accountHolder' => 'Jane Doe', 'prefered' => false],
            ],
        ];
    }
}
