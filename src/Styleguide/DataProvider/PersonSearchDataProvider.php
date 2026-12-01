<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class PersonSearchDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'personsearch';
    }

    public function getData(): array
    {
        $people = [
            ['name' => 'Benni Mack', 'key' => 'benni', 'count' => 53],
            ['name' => 'Sybille Peters', 'key' => 'sybille', 'count' => 42],
            ['name' => 'Lina Wolf', 'key' => 'lina', 'count' => 41],
            ['name' => 'Oliver Hader', 'key' => 'oliver', 'count' => 36],
            ['name' => 'Benjamin Franzke', 'key' => 'franzke', 'count' => 36],
            ['name' => 'Ayke Halder', 'key' => 'ayke', 'count' => 34],
            ['name' => 'Oli Bartsch', 'key' => 'oli', 'count' => 30],
            ['name' => 'Stefan Bürk', 'key' => 'stefan', 'count' => 28],
            ['name' => 'Torben Hansen', 'key' => 'torben', 'count' => 24],
            ['name' => 'Wouter Wolters', 'key' => 'wouter', 'count' => 19],
        ];

        return [
            'people' => $people,
            'peopleJson' => json_encode($people, JSON_THROW_ON_ERROR),
            'results' => [
                ['name' => 'Benni Mack', 'before' => '', 'match' => 'Ben', 'after' => 'ni Mack', 'count' => 53, 'active' => true, 'selected' => false],
                ['name' => 'Benjamin Franzke', 'before' => '', 'match' => 'Ben', 'after' => 'jamin Franzke', 'count' => 36, 'active' => false, 'selected' => true],
            ],
            'picked' => [
                ['name' => 'Benni Mack', 'key' => 'benni'],
                ['name' => 'Lina Wolf', 'key' => 'lina'],
                ['name' => 'Oliver Hader', 'key' => 'oliver'],
            ],
        ];
    }
}
