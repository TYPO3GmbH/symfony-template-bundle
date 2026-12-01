<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class AggregationDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'aggregation';
    }

    public function getData(): array
    {
        return [
            'authors' => [
                ['name' => 'Benni Mack', 'key' => 'benni', 'count' => 53],
                ['name' => 'Sybille Peters', 'key' => 'sybille', 'count' => 42],
                ['name' => 'Lina Wolf', 'key' => 'lina', 'count' => 41],
                ['name' => 'Oliver Hader', 'key' => 'oliver', 'count' => 36],
            ],
            'peopleJson' => json_encode([
                ['name' => 'Benni Mack', 'key' => 'benni', 'count' => 53],
                ['name' => 'Benjamin Franzke', 'key' => 'franzke', 'count' => 36],
                ['name' => 'Sybille Peters', 'key' => 'sybille', 'count' => 42],
                ['name' => 'Lina Wolf', 'key' => 'lina', 'count' => 41],
                ['name' => 'Oliver Hader', 'key' => 'oliver', 'count' => 36],
                ['name' => 'Oli Bartsch', 'key' => 'oli', 'count' => 30],
            ], JSON_THROW_ON_ERROR),
            'paths' => ['typo3/sysext/backend/Classes/Controller', 'typo3/sysext/core/Documentation/Changelog'],
            'today' => date('Y-m-d'),
            'categories' => [
                ['label' => 'AdminPanel', 'count' => 11],
                ['label' => 'Authentication', 'count' => 21],
                ['label' => 'Backend API', 'count' => 48],
                ['label' => 'Backend JavaScript', 'count' => 23],
                ['label' => 'Backend User Interface', 'count' => 279],
                ['label' => 'CLI', 'count' => 9],
                ['label' => 'Caching', 'count' => 17],
                ['label' => 'Categorization API', 'count' => 3],
                ['label' => 'Code Cleanup', 'count' => 5],
                ['label' => 'Content Rendering', 'count' => 11],
                ['label' => 'Content Security Policy', 'count' => 12],
                ['label' => 'Dashboard', 'count' => 10],
                ['label' => 'DataHandler aka TCEmain', 'count' => 62],
                ['label' => 'Database API (Doctrine DBAL)', 'count' => 42],
                ['label' => 'Documentation', 'count' => 6],
                ['label' => 'Extbase', 'count' => 73],
                ['label' => 'Extbase + l10n', 'count' => 17],
                ['label' => 'Extension Manager', 'count' => 11],
                ['label' => 'File Abstraction Layer (FAL)', 'count' => 46],
                ['label' => 'Fluid', 'count' => 15],
                ['label' => 'Fluid Styled Content', 'count' => 3],
                ['label' => 'Form Framework', 'count' => 54],
                ['label' => 'FormEngine aka TCEforms', 'count' => 64],
                ['label' => 'Frontend', 'count' => 35],
                ['label' => 'Image Cropping', 'count' => 6],
                ['label' => 'Image Generation / GIFBUILDER', 'count' => 4],
                ['label' => 'Import/Export (T3D)', 'count' => 9],
                ['label' => 'Indexed Search', 'count' => 1],
                ['label' => 'Install Tool', 'count' => 27],
                ['label' => 'Language Manager (backend)', 'count' => 2],
                ['label' => 'Link Handling & Redirect Handling', 'count' => 25],
                ['label' => 'Linkvalidator', 'count' => 18],
                ['label' => 'Localization', 'count' => 72],
                ['label' => 'Locking / Session Handling', 'count' => 2],
                ['label' => 'Logging', 'count' => 8],
                ['label' => 'Mailer API', 'count' => 7],
                ['label' => 'Miscellaneous', 'count' => 2],
                ['label' => 'Pagetree', 'count' => 10],
                ['label' => 'Performance', 'count' => 16],
                ['label' => 'RTE (rtehtmlarea + ckeditor)', 'count' => 16],
                ['label' => 'Reports', 'count' => 4],
                ['label' => 'SEO', 'count' => 9],
                ['label' => 'Security', 'count' => 21],
                ['label' => 'Site Handling, Site Sets & Routing', 'count' => 87],
                ['label' => 'System/Bootstrap/Configuration', 'count' => 12],
                ['label' => 'Tests', 'count' => 5],
                ['label' => 'Themes', 'count' => 15],
                ['label' => 'TypoScript', 'count' => 22],
                ['label' => 'WebHooks - Incoming = Reactions + Outgoing', 'count' => 3],
                ['label' => 'Without category', 'count' => 204],
                ['label' => 'Workspaces', 'count' => 60],
                ['label' => 'composer / dependencies / third-party', 'count' => 4],
                ['label' => 'felogin', 'count' => 9],
                ['label' => 'scheduler', 'count' => 6],
            ],
            'aggregations' => [
                [
                    'title' => 'Version',
                    'entries' => [
                        ['label' => '14.0', 'count' => 18],
                        ['label' => '13.4', 'count' => 142],
                        ['label' => '12.4', 'count' => 96],
                    ],
                ],
                [
                    'title' => 'Category',
                    'entries' => [
                        ['label' => 'Backend', 'count' => 64],
                        ['label' => 'Frontend', 'count' => 37],
                        ['label' => 'Indexed Search', 'count' => 9],
                        ['label' => 'DataHandler', 'count' => 21],
                    ],
                ],
                [
                    'title' => 'Tracker',
                    'entries' => [
                        ['label' => 'Bug', 'count' => 112],
                        ['label' => 'Feature', 'count' => 31],
                        ['label' => 'Task', 'count' => 54],
                    ],
                ],
            ],
        ];
    }
}
