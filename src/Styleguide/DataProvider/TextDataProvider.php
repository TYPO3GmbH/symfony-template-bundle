<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class TextDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'text';
    }

    public function getData(): array
    {
        return [
            'headlines' => [
                1 => 'TYPO3 14.0 release notes',
                2 => 'What is new for integrators',
                3 => 'Backend improvements',
                4 => 'Changes to the DataHandler',
                5 => 'Migration of existing code',
                6 => 'Further reading',
            ],
            'comment' => "Done:\n- the list view\n- the inline editing\n\nPatch set 4 is rebased onto main.",
        ];
    }
}
