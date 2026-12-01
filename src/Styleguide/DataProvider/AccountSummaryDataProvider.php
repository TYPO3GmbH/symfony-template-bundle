<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class AccountSummaryDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'accountsummary';
    }

    public function getData(): array
    {
        return [
            'account' => ['name' => 'Jane Doe', 'meta' => 'jane.doe · Member since 2019', 'badge' => 'Partner'],
            'organization' => ['name' => 'Example Webagentur GmbH', 'meta' => 'Organization · 12 members'],
        ];
    }
}
