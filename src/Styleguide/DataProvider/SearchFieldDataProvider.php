<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class SearchFieldDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'searchfield';
    }

    public function getData(): array
    {
        return [
            'placeholder' => 'Issue or change number, or search words',
            'query' => 'indexed search',
            'option' => 'Include closed',
            'optionTitle' => 'Also merged and abandoned changes, and resolved, closed and rejected issues',
        ];
    }
}
