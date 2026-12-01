<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class PdfDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'pdf';
    }

    public function getData(): array
    {
        return [
            'layouts' => [
                ['label' => 'GmbH', 'class' => 'GmbhLayoutPdf', 'default' => true],
                ['label' => 'Association', 'class' => 'AssociationLayoutPdf', 'default' => false],
            ],
            'recipient' => "Jane Doe\nExample Street 1\n12345 Sample City",
            'text' => '<p>Dear Jane, thank you for your support of TYPO3.</p>',
        ];
    }
}
