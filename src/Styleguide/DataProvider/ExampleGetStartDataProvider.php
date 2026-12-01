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
        return [
            'versions' => [
                [
                    'title' => 'TYPO3 14 LTS',
                    'major' => 14,
                    'badge' => 'stable',
                    'badgeTone' => 'success',
                    'hint' => 'recommended for new projects',
                    'text' => 'This is the stable version with long-term support (LTS). We provide free maintenance bug fixes until October 2028 and security updates until April 2029.',
                    'features' => ['Fully modernized backend UI', 'QR codes and short links', 'Easier page creation and content workflows', 'Guided translation workflow'],
                    'requirements' => ['PHP 8.2 - 8.5', 'MariaDB 10.4.3+, MySQL 8.0+ or SQLite', 'Modern browsers'],
                    'freeUntil' => '2029-04-30',
                    'eltsUntil' => '2032-04-30',
                    'latest' => '14.0.2',
                    'released' => '2026-11-18',
                    'primary' => true,
                ],
                [
                    'title' => 'TYPO3 13 LTS',
                    'major' => 13,
                    'badge' => 'stable',
                    'badgeTone' => 'warning',
                    'hint' => 'use for existing projects',
                    'text' => 'This is the stable version with long-term support (LTS). We provide free maintenance bug fixes until October 2026 and security updates until April 2027.',
                    'features' => ['Frontend rendering presets', 'Improved search, redirects and workspaces', 'Simplified external system integration', 'Top-modern image rendering'],
                    'requirements' => ['PHP 8.2 - 8.4', 'MariaDB 10.4.3+ or MySQL 8.0+', 'Modern browsers'],
                    'freeUntil' => '2027-04-30',
                    'eltsUntil' => '2030-04-30',
                    'latest' => '13.4.22',
                    'released' => '2026-11-04',
                    'primary' => false,
                ],
                [
                    'title' => 'TYPO3 12 LTS',
                    'major' => 12,
                    'badge' => 'old stable',
                    'badgeTone' => 'danger',
                    'hint' => 'use for existing projects',
                    'text' => 'This is the old stable version with long-term support (LTS). We provide free security updates until April 2026.',
                    'features' => ['Increased performance', 'Improved backend usability', 'Top-modern dependent libraries', 'Many improvements for developers'],
                    'requirements' => ['PHP 8.1 - 8.3', 'MariaDB 10.4.3+ or MySQL 8.0+', 'Modern browsers'],
                    'freeUntil' => '2026-04-30',
                    'eltsUntil' => '2029-04-30',
                    'latest' => '12.4.37',
                    'released' => '2026-10-14',
                    'primary' => false,
                ],
            ],
            'eltsVersions' => [
                ['title' => 'TYPO3 11 ELTS', 'major' => 11, 'freeUntil' => '2024-10-31', 'eltsUntil' => '2027-10-31', 'latest' => '11.5.50', 'released' => '2026-09-23'],
                ['title' => 'TYPO3 10 ELTS', 'major' => 10, 'freeUntil' => '2023-04-30', 'eltsUntil' => '2026-04-30', 'latest' => '10.4.54', 'released' => '2026-03-11'],
            ],
            'tryOptions' => [
                ['title' => 'AWS Marketplace', 'text' => 'Ready-to-use machine images with TYPO3 pre-installed and pre-configured. A root login via SSH and an administrator account allow unrestricted access to the server and TYPO3.', 'action' => 'Go to AWS Marketplace'],
                ['title' => 'GitLab template', 'text' => 'Start a TYPO3 project using the official GitLab template. It includes a preconfigured TYPO3 setup with GitLab CI/CD for easy deployment and development.', 'action' => 'View the GitLab template'],
            ],
        ];
    }
}
