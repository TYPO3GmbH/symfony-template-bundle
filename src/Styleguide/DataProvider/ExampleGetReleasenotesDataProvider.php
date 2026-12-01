<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleGetReleasenotesDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/get-releasenotes';
    }

    public function getData(): array
    {
        return [
            'current' => [
                'release' => '9.5.10',
                'date' => '04.11.2028',
            ],
            'versionGroups' => [
                '10' => ['10.0.5', '10.0.4', '10.0.3', '10.0.2', '10.0.1', '10.0.0'],
                '9' => ['9.5.10', '9.5.5', '9.5.0', '9.3.2', '9.2.8', '9.2.3', '9.1.6', '9.1.4', '9.1.1', '9.0.11', '9.0.9', '9.0.7'],
                '8' => ['8.7.16 ELTS', '8.6.11', '8.6.9', '8.5.8', '8.5.6', '8.4.7', '8.4.2', '8.3.14 ELTS', '8.3.3', '8.2.17 ELTS', '8.2.12 ELTS', '8.2.1', '8.1.5', '8.0.15 ELTS', '8.0.13 ELTS', '8.0.10', '8.0.4', '8.0.0'],
                '7' => ['7.6.12 ELTS', '7.6.9', '7.6.5', '7.5.7', '7.5.3', '7.5.0', '7.4.17 ELTS', '7.4.1', '7.3.23 ELTS', '7.3.22 ELTS', '7.3.14 ELTS', '7.2.19 ELTS', '7.2.18 ELTS', '7.2.16 ELTS', '7.1.21 ELTS', '7.1.20 ELTS', '7.1.15 ELTS', '7.1.13 ELTS', '7.1.8', '7.1.6', '7.0.11', '7.0.10', '7.0.4', '7.0.2'],
                '6.2' => ['6.2.23 ELTS', '6.2.22 ELTS', '6.2.21 ELTS', '6.2.20 ELTS', '6.2.19 ELTS', '6.2.18 ELTS', '6.2.17 ELTS', '6.2.16 ELTS', '6.2.15 ELTS', '6.2.14 ELTS', '6.2.13 ELTS', '6.2.12 ELTS', '6.2.11', '6.2.10', '6.2.9', '6.2.8', '6.2.7', '6.2.6', '6.2.5', '6.2.4', '6.2.3', '6.2.2', '6.2.1', '6.2.0'],
                '4.5' => ['4.5.23 ELTS', '4.5.22 ELTS', '4.5.21 ELTS', '4.5.20 ELTS', '4.5.19 ELTS', '4.5.18 ELTS', '4.5.17 ELTS', '4.5.16 ELTS', '4.5.15 ELTS', '4.5.14 ELTS', '4.5.13 ELTS', '4.5.12 ELTS', '4.5.11', '4.5.10', '4.5.9', '4.5.8', '4.5.7', '4.5.6', '4.5.5', '4.5.4', '4.5.3', '4.5.2', '4.5.1', '4.5.0'],
            ],
            'news' => [
                'text' => 'Dolore a unde itaque odio. Id cupiditate ipsum nulla et qui officiis. Voluptatem sint rem asperiores sed accusamus. Reiciendis qui quibusdam qui sequi autem. Officia nesciunt asperiores facilis est quia. Asperiores est aspernatur dolorem ut quidem ut fugiat. Asperiores et quia suscipit alias voluptatem.',
                'action' => 'Read TYPO3 9.5.10 Release News',
            ],
            'checksums' => [
                'SHA256' => [
                    'tar' => '8c99011238486dc7ef2dfc3fc4dbaa8762a5b28655c4f4cc214c9ff7e648309a',
                    'zip' => '8c99011238486dc7ef2dfc3fc4dbaa8762a5b28655c4f4cc214c9ff7e648309a',
                ],
            ],
            'baseUrl' => 'https://get.typo3.org.ddev.site',
            'upgrading' => 'Eius distinctio minima unde culpa.',
            'changes' => [
                ['type' => 'release', 'date' => '2019-10-30', 'hash' => '7254d67918', 'subject' => 'Atque expedita voluptates optio.', 'author' => 'Oren Ebert'],
                ['type' => 'task', 'date' => '2019-10-30', 'hash' => '7254d67918', 'subject' => 'Dolorum voluptatum laudantium quas harum repellendus et.', 'author' => 'Arnold Adams'],
                ['type' => 'task', 'date' => '2019-10-30', 'hash' => '7254d67918', 'subject' => 'Earum autem a adipisci.', 'author' => 'Sedrick Breitenberg'],
                ['type' => 'feature', 'date' => '2019-10-30', 'hash' => '7254d67918', 'subject' => 'Est est perspiciatis optio tempore similique sit molestiae commodi.', 'author' => 'Emie Jaskolski'],
                ['type' => 'bugfix', 'date' => '2019-10-30', 'hash' => '7254d67918', 'subject' => 'Unde ab sint.', 'author' => 'Miss Alessandra Orn III'],
                ['type' => 'task', 'date' => '2019-10-30', 'hash' => '7254d67918', 'subject' => 'Error veniam animi sint voluptates.', 'author' => 'Janae Douglas V'],
                ['type' => 'feature', 'date' => '2019-10-30', 'hash' => '7254d67918', 'subject' => 'Qui repellendus numquam rem.', 'author' => 'Paula Moore'],
                ['type' => 'bugfix', 'date' => '2019-10-30', 'hash' => '7254d67918', 'subject' => 'Ut perferendis sed id repellendus quia.', 'author' => 'Antonetta Rau'],
                ['type' => 'task', 'date' => '2019-10-30', 'hash' => '7254d67918', 'subject' => 'Non nobis vitae illum nulla est laudantium ut.', 'author' => 'Yasmine Crona'],
                ['type' => 'task', 'date' => '2019-10-30', 'hash' => '7254d67918', 'subject' => 'Ut accusamus sunt ducimus.', 'author' => 'Eden Feil'],
                ['type' => 'feature', 'date' => '2019-10-30', 'hash' => '7254d67918', 'subject' => 'Officiis dolorum ducimus voluptates distinctio quibusdam aliquid perspiciatis non molestias dignissimos voluptas.', 'author' => 'Mr. Ibrahim Jakubowski MD'],
                ['type' => 'feature', 'date' => '2019-10-30', 'hash' => '7254d67918', 'subject' => 'Maiores et reiciendis quo.', 'author' => 'Dr. Okey Tremblay'],
                ['type' => 'feature', 'date' => '2019-10-30', 'hash' => '7254d67918', 'subject' => 'Ullam doloremque corporis rem architecto ea inventore.', 'author' => 'Wayne Hills'],
                ['type' => 'bugfix', 'date' => '2019-10-30', 'hash' => '7254d67918', 'subject' => 'Nulla alias natus quas dolor dolores.', 'author' => 'Kaelyn Jenkins'],
                ['type' => 'task', 'date' => '2019-10-30', 'hash' => '7254d67918', 'subject' => 'Eum hic sint nesciunt et fugiat ullam.', 'author' => 'Christian Feest MD'],
            ],
        ];
    }
}
