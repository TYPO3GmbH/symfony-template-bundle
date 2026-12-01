<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

/**
 * The open issues per category and tracker, with sums computed here.
 */
final class ExampleBycategoryDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/bycategory';
    }

    public function getData(): array
    {
        $trackers = [
            ['label' => 'Bugs', 'dot' => 'bug'],
            ['label' => 'Features', 'dot' => 'feature'],
            ['label' => 'Tasks', 'dot' => 'task'],
            ['label' => 'Stories', 'dot' => 'story'],
            ['label' => 'Epics', 'dot' => 'epic'],
        ];

        // Bug, Feature, Task, Story, Epic, Other
        $source = [
            'Backend User Interface' => [127, 82, 54, 2, 14, 0],
            'Site Handling, Site Sets & Routing' => [46, 30, 11, 0, 0, 0],
            'Extbase' => [42, 22, 7, 0, 2, 0],
            'Localization' => [46, 10, 12, 2, 2, 0],
            'FormEngine aka TCEforms' => [41, 19, 4, 0, 0, 0],
            'DataHandler aka TCEmain' => [49, 8, 3, 0, 2, 0],
            'Workspaces' => [55, 5, 0, 0, 0, 0],
            'Form Framework' => [14, 29, 11, 0, 0, 0],
            'Backend API' => [19, 15, 12, 0, 2, 0],
            'File Abstraction Layer (FAL)' => [25, 15, 5, 1, 0, 0],
            'Database API (Doctrine DBAL)' => [22, 8, 9, 0, 3, 0],
            'Frontend' => [22, 10, 2, 1, 0, 0],
            'Install Tool' => [13, 11, 3, 0, 0, 0],
            'Link Handling & Redirect Handling' => [14, 9, 2, 0, 0, 0],
            'Backend JavaScript' => [13, 1, 8, 0, 1, 0],
            'TypoScript' => [13, 4, 5, 0, 0, 0],
            'Authentication' => [10, 4, 5, 0, 2, 0],
            'Security' => [1, 12, 7, 0, 1, 0],
            'Linkvalidator' => [5, 11, 2, 0, 0, 0],
            'Caching' => [12, 3, 2, 0, 0, 0],
            'Extbase + l10n' => [12, 0, 2, 2, 1, 0],
            'Performance' => [7, 1, 7, 0, 1, 0],
            'RTE (rtehtmlarea + ckeditor)' => [10, 2, 3, 0, 1, 0],
            'Fluid' => [8, 3, 4, 0, 0, 0],
            'Themes' => [4, 2, 7, 0, 2, 0],
            'Content Security Policy' => [7, 0, 5, 0, 0, 0],
            'System/Bootstrap/Configuration' => [5, 2, 4, 0, 1, 0],
            'AdminPanel' => [7, 3, 1, 0, 0, 0],
            'Content Rendering' => [4, 5, 1, 0, 1, 0],
            'Extension Manager' => [8, 0, 3, 0, 0, 0],
            'Dashboard' => [1, 8, 1, 0, 0, 0],
            'Pagetree' => [5, 5, 0, 0, 0, 0],
            'CLI' => [1, 7, 1, 0, 0, 0],
            'Import/Export (T3D)' => [6, 2, 0, 0, 1, 0],
            'SEO' => [7, 1, 1, 0, 0, 0],
            'felogin' => [3, 4, 1, 0, 1, 0],
            'Logging' => [2, 3, 3, 0, 0, 0],
            'Mailer API' => [1, 4, 2, 0, 0, 0],
            'Documentation' => [1, 0, 5, 0, 0, 0],
            'Image Cropping' => [4, 2, 0, 0, 0, 0],
            'scheduler' => [3, 3, 0, 0, 0, 0],
            'Code Cleanup' => [0, 1, 4, 0, 0, 0],
            'Tests' => [0, 0, 5, 0, 0, 0],
            'Image Generation / GIFBUILDER' => [1, 3, 0, 0, 0, 0],
            'Reports' => [2, 2, 0, 0, 0, 0],
            'composer / dependencies / third-party' => [2, 0, 2, 0, 0, 0],
            'Categorization API' => [1, 2, 0, 0, 0, 0],
            'Fluid Styled Content' => [0, 3, 0, 0, 0, 0],
            'WebHooks - Incoming = Reactions + Outgoing' => [1, 1, 1, 0, 0, 0],
            'Language Manager (backend)' => [2, 0, 0, 0, 0, 0],
            'Locking / Session Handling' => [1, 1, 0, 0, 0, 0],
            'Miscellaneous' => [1, 0, 0, 0, 1, 0],
            'Indexed Search' => [1, 0, 0, 0, 0, 0],
        ];
        $withoutCategory = [96, 35, 63, 1, 9, 0];

        $rows = [];
        $sums = array_fill(0, 6, 0);
        foreach ($source as $name => $counts) {
            $rows[] = $this->row($name, $counts);
        }
        foreach ([...array_values($source), $withoutCategory] as $counts) {
            foreach ($counts as $index => $count) {
                $sums[$index] += $count;
            }
        }

        return [
            'trackers' => $trackers,
            'rows' => $rows,
            'withoutCategory' => $this->row('Without category', $withoutCategory),
            'sums' => [
                'counts' => array_slice($sums, 0, 5),
                'other' => $sums[5],
                'total' => array_sum($sums),
            ],
            'categoryCount' => count($rows),
        ];
    }

    /**
     * @param list<int> $counts
     *
     * @return array<string, mixed>
     */
    private function row(string $name, array $counts): array
    {
        return [
            'name' => $name,
            'counts' => array_slice($counts, 0, 5),
            'other' => $counts[5],
            'total' => array_sum($counts),
        ];
    }
}
