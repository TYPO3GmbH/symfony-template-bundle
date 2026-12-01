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
                    'title' => 'TYPO3 10',
                    'major' => 10,
                    'badge' => 'next-gen',
                    'badgeTone' => 'success',
                    'hint' => 'recommended for new projects',
                    'text' => 'We support each TYPO3 sprint release until the next minor version is published. Once released in May 2026, the long-term support version of TYPO3 10 will receive bug fixes until May 2025, and we will provide security updates until December 2026.',
                    'roadmapText' => 'We encourage users and agencies to install and use the sprint releases until the LTS release is available. Further details about the releases and planned release dates are available in the',
                    'features' => ['Dashboard for editors', 'Additional security features for editors and website users', 'Improved site setup and URL handling'],
                    'alert' => [
                        'title' => 'PHP 8.x support',
                        'text' => 'Please note that TYPO3 v10 LTS (incl. the upcoming ELTS releases) does not support PHP v8.x. Upgrade your TYPO3 installation to v11 or v12, or discuss options to receive extended support for PHP v7.4 after its official end of support time in November 2022 with your hosting provider.',
                    ],
                    'requirements' => ['PHP 7.2, 7.3, 7.4', 'MariaDB 10.0+ / Microsoft SQL Server / MySQL 5.5+ / PostgreSQL / SQLite', 'Modern browsers'],
                    'latest' => '10.0.5',
                    'released' => '2027-08-04',
                    'primary' => true,
                ],
                [
                    'title' => 'TYPO3 9 LTS',
                    'major' => 9,
                    'badge' => 'stable',
                    'badgeTone' => 'warning',
                    'hint' => 'use for existing projects',
                    'text' => 'This is the stable version with long-term support (LTS). We provide free maintenance bug fixes until November 2027 and security updates until May 2029.',
                    'features' => ['Native URL Routing', 'SEO out of the box', 'Easier and faster site building'],
                    'requirements' => ['PHP 7.2, 7.3, 7.4', 'MariaDB 10.0+ / Microsoft SQL Server / MySQL 5.5+ / PostgreSQL / SQLite', 'Internet Explorer 11 and later'],
                    'freeUntil' => '2029-05-03',
                    'eltsUntil' => '2032-05-03',
                    'latest' => '9.5.10',
                    'released' => '2028-11-04',
                    'primary' => false,
                ],
                [
                    'title' => 'TYPO3 8 LTS',
                    'major' => 8,
                    'badge' => 'old stable',
                    'badgeTone' => 'danger',
                    'hint' => 'use for existing projects',
                    'text' => 'This is the old stable version with long-term support (LTS). We provide free security updates until May 2028.',
                    'features' => ['Migration to Doctrine DBAL', 'Improved image cropping', 'New rich text editor'],
                    'requirements' => ['PHP 7.2, 7.3, 7.4', 'MariaDB 10.0+ / Microsoft SQL Server / MySQL 5.5+ / PostgreSQL / SQLite', 'Internet Explorer 11 and later'],
                    'freeUntil' => '2028-05-03',
                    'eltsUntil' => '2031-05-03',
                    'latest' => '8.7.16',
                    'released' => '2029-05-04',
                    'primary' => false,
                ],
            ],
            'eltsVersions' => [
                ['title' => 'TYPO3 6.2', 'major' => '6.2', 'freeUntil' => '2026-05-03', 'eltsUntil' => '2030-05-03', 'latest' => '6.2.23 ELTS', 'released' => '2029-02-04'],
            ],
            'tryOptions' => [
                [
                    'paragraphs' => ['Ready-to-use machine images with TYPO3 pre-installed and pre-configured. A "root" login via SSH and an administrator account to the TYPO3 backend allow unrestricted access to the server and TYPO3. All current TYPO3 LTS-releases are available.'],
                    'action' => 'Go to AWS Marketplace',
                ],
                [
                    'paragraphs' => ['Start a TYPO3 project using the official GitLab template. It includes a preconfigured TYPO3 setup with GitLab CI/CD for easy deployment and development.'],
                    'gitlab' => true,
                    'learnMore' => 'Learn more about this template',
                    'action' => 'View the GitLab Template',
                ],
            ],
        ];
    }
}
