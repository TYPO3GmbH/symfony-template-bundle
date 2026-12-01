<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleGetStartDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/get-start';
    }

    public function getData(): array
    {
        // The start page of get.typo3.org as of 2026-12-01
        return [
            'versions' => [
                [
                    'title' => 'TYPO3 14 LTS',
                    'major' => 14,
                    'badge' => 'stable',
                    'badgeTone' => 'success',
                    'hint' => 'recommended for new projects',
                    'text' => 'This is the stable version with long-term support (LTS). We provide free maintenance bug fixes until December 2027 and security updates until June 2029.',
                    'features' => ['Fully Modernized Backend UI', 'QR Codes & Short Links', 'Easier Page Creation and Content Workflows', 'Default Theme: Camino', 'Guided Translation Workflow'],
                    'requirements' => ['PHP 8.2, 8.3, 8.4, 8.5', 'MariaDB 10.4.3+ / MySQL 8.0.17+ / PostgreSQL 10.0+ / SQLite 3.8.3+', 'Modern browsers'],
                    'freeUntil' => '2029-06-30',
                    'eltsUntil' => '2032-06-30',
                    'latest' => '14.3.12',
                    'released' => '2026-11-17',
                    'primary' => true,
                ],
                [
                    'title' => 'TYPO3 13 LTS',
                    'major' => 13,
                    'badge' => 'old stable',
                    'badgeTone' => 'danger',
                    'hint' => 'use for existing projects',
                    'text' => 'This is the old stable version with long-term support (LTS). We provide free security updates until December 2027.',
                    'features' => ['Frontend rendering presets', 'Improved search, redirects and workspaces', 'Simplified external system integration', 'Top-modern image rendering'],
                    'requirements' => ['PHP 8.2, 8.3, 8.4, 8.5', 'MariaDB 10.4.3+ / MySQL 8.0.17+ / PostgreSQL 10.0+ / SQLite 3.8.3+', 'Modern browsers'],
                    'freeUntil' => '2027-12-31',
                    'eltsUntil' => '2030-12-31',
                    'latest' => '13.4.40',
                    'released' => '2026-11-17',
                    'primary' => false,
                ],
            ],
            'eltsVersions' => [
                ['title' => 'TYPO3 12 ELTS', 'major' => '12', 'freeUntil' => '2026-04-30', 'eltsUntil' => '2030-04-30', 'latest' => '12.4.52 ELTS', 'released' => '2026-11-17'],
                ['title' => 'TYPO3 11 ELTS', 'major' => '11', 'freeUntil' => '2024-10-31', 'eltsUntil' => '2028-10-31', 'latest' => '11.5.57 ELTS', 'released' => '2026-11-17'],
                ['title' => 'TYPO3 10 ELTS', 'major' => '10', 'freeUntil' => '2023-04-30', 'eltsUntil' => '2027-04-30', 'latest' => '10.4.63 ELTS', 'released' => '2026-11-17'],
            ],
            'tryOptions' => [
                [
                    'image' => 'AWS',
                    'paragraphs' => ['Ready-to-use machine images with TYPO3 pre-installed and pre-configured. A "root" login via SSH and an administrator account to the TYPO3 backend allow unrestricted access to the server and TYPO3. All current TYPO3 LTS-releases are available.'],
                    'action' => 'Go to AWS Marketplace',
                ],
                [
                    'image' => 'GitLab',
                    'paragraphs' => ['Start a TYPO3 project using the official GitLab template. It includes a preconfigured TYPO3 setup with GitLab CI/CD for easy deployment and development.'],
                    'gitlab' => true,
                    'learnMore' => 'Learn more about this template',
                    'action' => 'View the GitLab Template',
                ],
            ],
        ];
    }
}
