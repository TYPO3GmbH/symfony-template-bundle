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
        $categories = [
            ['name' => 'Backend API', 'count' => 212],
            ['name' => 'Backend JavaScript', 'count' => 87],
            ['name' => 'Backend User Interface', 'count' => 431],
            ['name' => 'Caching', 'count' => 64],
            ['name' => 'DataHandler aka TCEmain', 'count' => 158],
            ['name' => 'Fluid', 'count' => 93],
            ['name' => 'Form Framework', 'count' => 120],
            ['name' => 'Frontend', 'count' => 176],
            ['name' => 'Indexed Search', 'count' => 71],
            ['name' => 'Page Tree', 'count' => 58],
        ];

        return [
            'categoriesJson' => json_encode($categories, JSON_THROW_ON_ERROR),
            'placeholder' => 'Issue or change number, or search words',
            'filters' => [
                ['name' => 'year', 'label' => 'Year', 'options' => ['All years', '2026', '2025', '2024']],
                ['name' => 'orderBy', 'label' => 'Sort', 'options' => ['Newest first', 'Oldest first', 'Highest amount']],
            ],
            'query' => 'indexed search',
            'option' => 'Include closed',
            'optionTitle' => 'Also merged and abandoned changes, and resolved, closed and rejected issues',
        ];
    }
}
