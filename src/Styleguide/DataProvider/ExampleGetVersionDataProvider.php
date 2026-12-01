<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleGetVersionDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/get-version';
    }

    public function getData(): array
    {
        $base = 'https://get.typo3.org.ddev.site';

        return [
            'current' => [
                'major' => 9,
                'constraint' => '^9.5',
                'release' => '9.5.10',
                'title' => 'TYPO3 9',
                'subtitle' => 'Aut commodi quos quas enim accusantium.[SUBTITLE]',
                'description' => 'Architecto molestias ipsum error id beatae sequi praesentium. Magnam tempora doloremque illum quia. Qui cumque quidem sapiente voluptas debitis nobis a.[DESCRIPTION]',
                'baseUrl' => $base,
                'packages' => [
                    'get.typo3.org.ddev.site/9.5.10/tar.gz',
                    'get.typo3.org.ddev.site/9.5.10/zip',
                    'get.typo3.org.ddev.site/9.5.10/tar.gz.sig - GPG signature',
                    'get.typo3.org.ddev.site/9.5.10/zip.sig - GPG signature',
                ],
                'ddevConfig' => "ddev config --project-type='typo3' --docroot='public' --php-version='7.4' --webserver-type='apache-fpm' --web-environment='TYPO3_CONTEXT=Development'",
            ],
            'activeVersions' => [
                ['version' => 10, 'title' => 'TYPO3 10'],
                ['version' => 9, 'title' => 'TYPO3 9'],
                ['version' => 8, 'title' => 'TYPO3 8'],
                ['version' => '6.2', 'title' => 'TYPO3 6.2'],
            ],
            'requirements' => [
                'Operating System' => ['Linux, Microsoft Windows or macOS (this also includes hosting on all common cloud environments)'],
                'Webserver' => ['Apache httpd, Nginx, Microsoft IIS, Caddy Server'],
                'Supported Browsers' => ['Chrome (latest)'],
                'Database' => ['MariaDB >= 10.0.0 <= 10.2.26', 'Microsoft SQL Server', 'MySQL >= 5.5 <= 5.7', 'PostgreSQL', 'SQLite'],
                'Hardware' => ['RAM >= 256 MB'],
                'PHP' => ['PHP >= 7.2 <= 7.4'],
            ],
            'checksums' => [
                'SHA256' => [
                    'tar' => '8c99011238486dc7ef2dfc3fc4dbaa8762a5b28655c4f4cc214c9ff7e648309a',
                    'zip' => '8c99011238486dc7ef2dfc3fc4dbaa8762a5b28655c4f4cc214c9ff7e648309a',
                ],
            ],
        ];
    }
}
