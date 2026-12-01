<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class IdentityDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'identity';
    }

    public function getData(): array
    {
        return [
            'people' => [
                ['name' => 'Jane Doe', 'key' => 'jane.doe'],
                ['name' => 'Lukas Berger', 'key' => 'lukas.berger@example.org'],
                ['name' => 'Mira Svensson', 'key' => 'msvensson'],
            ],
            'accounts' => [
                ['name' => 'Jane Doe', 'key' => 'jane.doe', 'did' => '1,284 events, last 2026', 'link' => null],
                ['name' => 'Lukas Berger', 'key' => 'forge:36415', 'did' => 'Not found (404)', 'link' => ['label' => 'forge:36415', 'title' => 'The user on Forge']],
                ['name' => 'Mira Svensson', 'key' => 'msvensson', 'did' => null, 'link' => ['label' => 'my.typo3.org', 'title' => 'The profile on my.typo3.org']],
            ],
            'ranking' => [
                ['place' => 1, 'move' => 2, 'name' => 'Lukas Berger', 'key' => 'lukas.berger', 'closed' => 48, 'merged' => 71, 'comments' => 312],
                ['place' => 2, 'move' => -1, 'name' => 'Mira Svensson', 'key' => 'msvensson', 'closed' => 52, 'merged' => 64, 'comments' => 405],
                ['place' => 3, 'move' => 0, 'name' => 'Jane Doe', 'key' => 'jane.doe', 'closed' => 37, 'merged' => 55, 'comments' => 198],
                ['place' => 4, 'move' => null, 'name' => 'Tomas Novak', 'key' => 'tnovak', 'closed' => 21, 'merged' => 33, 'comments' => 87],
                ['place' => 5, 'move' => -2, 'name' => 'Anna Keller', 'key' => 'akeller', 'closed' => 19, 'merged' => 28, 'comments' => 143],
            ],
            'matches' => [
                ['left' => 'Jane Doe', 'right' => 'Jane Doe', 'same' => true],
                ['left' => 'Lukas Berger', 'right' => 'L. Berger-Meyer', 'same' => false],
            ],
        ];
    }
}
