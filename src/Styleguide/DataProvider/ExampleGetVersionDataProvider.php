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
        $base = 'https://get.typo3.org';

        return [
            'current' => [
                'major' => 13,
                'release' => '13.4.22',
                'title' => 'TYPO3 13 LTS',
                'subtitle' => 'Long term support until April 2027, extended support (ELTS) until April 2030',
                'description' => 'TYPO3 13.4.22 is a maintenance release with bug fixes and security-relevant improvements. All TYPO3 13 LTS users are advised to update.',
                'baseUrl' => $base,
                'packages' => [
                    'get.typo3.org/13.4.22/tar.gz',
                    'get.typo3.org/13.4.22/zip',
                    'get.typo3.org/13.4.22/tar.gz.sig - GPG signature',
                    'get.typo3.org/13.4.22/zip.sig - GPG signature',
                ],
            ],
            'activeVersions' => [
                ['version' => 14, 'title' => 'TYPO3 14 LTS'],
                ['version' => 13, 'title' => 'TYPO3 13 LTS'],
                ['version' => 12, 'title' => 'TYPO3 12 LTS'],
            ],
            'requirements' => [
                'Operating System' => 'Linux, Microsoft Windows or macOS (this also includes hosting on all common cloud environments)',
                'Webserver' => 'Apache httpd, Nginx, Microsoft IIS, Caddy Server',
                'PHP' => 'Version 8.2 - 8.4 with the extensions pdo, json, pcre, session, xml, filter, hash, mbstring, intl and zip',
                'PHP settings' => 'memory_limit >= 256M, max_execution_time >= 240s, max_input_vars >= 1500',
                'Database' => 'MariaDB 10.4.3 - 11.x, MySQL 8.0 - 8.4, PostgreSQL 10+ or SQLite 3.8.3+',
                'Supported browsers' => 'Current and previous version of Chrome, Edge, Firefox and Safari',
            ],
            'checksums' => [
                'SHA256' => [
                    'tar' => '9f2c4b7a1d85e03c6a4f9b21d7e8503c1fa6b94d2e07c8a35b1d4f6e90a27c38',
                    'zip' => '3be81d57a0c94f26e5d7b3a8c1f04e69d2a57b8c30e1f9a46d7b25c8e03f1a94',
                ],
                'SHA1' => [
                    'tar' => 'a41f7c09d3b5e826f1a07c4d9e35b82160fd7a3c',
                    'zip' => '5d90e2b7c1a48f36d0e95b7a21c8f4d63a0b9e17',
                ],
                'MD5' => [
                    'tar' => '7c3e91a05b2d48f6e10a9d7c5b3f2e84',
                    'zip' => 'e2a64f0b9d1c7385a4e6b0d29f13c75a',
                ],
            ],
        ];
    }
}
