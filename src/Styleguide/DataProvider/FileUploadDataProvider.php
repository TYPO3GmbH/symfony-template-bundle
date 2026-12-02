<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class FileUploadDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'fileupload';
    }

    public function getData(): array
    {
        return [
            'accept' => 'image/jpeg,image/png,image/svg+xml',
            'maxSize' => 2097152,
            'hint' => 'JPG, PNG or SVG, 2 MB at most.',
            'logo' => ['label' => 'Logo', 'current' => 'typo3-soul.svg'],
            'avatar' => ['label' => 'Photo', 'current' => null],
            'states' => [
                ['label' => 'Contract', 'id' => 'plain', 'help' => 'PDF, 5 MB at most.'],
                ['label' => 'Invoice, invalid', 'id' => 'invalid', 'invalid' => 'Please choose a PDF file.'],
                ['label' => 'Certificate, disabled', 'id' => 'disabled', 'disabled' => true],
            ],
        ];
    }
}
