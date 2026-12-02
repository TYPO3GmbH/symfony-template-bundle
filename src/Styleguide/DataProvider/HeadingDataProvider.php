<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class HeadingDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'heading';
    }

    public function getData(): array
    {
        return [
            'intro' => [
                'title' => 'Issues by category',
                'open' => 42,
                'categories' => 7,
            ],
            'bar' => [
                'title' => 'Sprint board',
                'summary' => 'The issues and changes of the current sprint.',
            ],
            'band' => [
                'eyebrow' => 'ELTS',
                'title' => 'Composer access tokens',
                'summary' => 'The tokens your build servers use to install ELTS releases.',
                'count' => '3 tokens are active.',
                'colors' => ['dark', 'dark', 'primary', 'green', 'blue-soft', 'lighter'],
                'heroColors' => ['dark', 'orange-soft'],
                'heroEyebrow' => 'Contribute',
                'alignments' => [
                    ['hero' => false, 'narrow' => false, 'align' => null, 'color' => 'blue-soft'],
                    ['hero' => false, 'narrow' => false, 'align' => 'is-top', 'color' => 'blue-soft'],
                    ['hero' => false, 'narrow' => false, 'align' => 'is-bottom', 'color' => 'blue-soft'],
                    ['hero' => false, 'narrow' => true, 'align' => null, 'color' => 'green-soft'],
                    ['hero' => false, 'narrow' => true, 'align' => 'is-center', 'color' => 'green-soft'],
                    ['hero' => false, 'narrow' => true, 'align' => 'is-end', 'color' => 'green-soft'],
                    ['hero' => true, 'narrow' => true, 'align' => null, 'color' => 'orange-soft'],
                    ['hero' => true, 'narrow' => true, 'align' => 'is-start', 'color' => 'orange-soft'],
                ],
                'gradients' => ['white', 'dark', 'blue', 'green-soft', 'orange-soft'],
                'images' => [
                    ['color' => 'dark', 'contained' => false, 'actions' => true, 'first' => false, 'reversed' => false],
                    ['color' => 'blue-soft', 'contained' => true, 'actions' => false, 'first' => false, 'reversed' => false],
                    ['color' => 'green', 'contained' => false, 'actions' => true, 'first' => true, 'reversed' => false],
                    ['color' => 'orange-soft', 'contained' => true, 'actions' => true, 'first' => true, 'reversed' => true],
                ],
            ],
            'sections' => [
                ['title' => 'Recently merged', 'lead' => 'The changes merged in the last seven days.', 'action' => null],
                ['title' => 'Open reviews', 'lead' => 'Changes for 13.4 that wait for a review.', 'action' => 'Show all'],
            ],
            'hero' => [
                'title' => 'Get involved in TYPO3',
                'lead' => 'Find an issue to work on, review a change or join a sprint.',
                'people' => ['Jane Doe', 'Lukas Berger', 'Mira Svensson', 'Tomas Novak', 'Aiko Tanaka', 'Noor Haddad', 'Priya Nair', 'Felix Wagner', 'Camille Laurent'],
            ],
            'introPerson' => [
                'name' => 'Jane Doe',
                'key' => 'jdoe',
            ],
            'introActions' => [
                'text' => 'The runs of the jobs of the schedule, of the last 14 days and at most 500 per job. A job is overdue when a planned run did not start, or three planned runs in a row did not succeed.',
                'action' => 'Pause all',
                'interval' => 15,
            ],
            'smallSections' => [
                ['title' => 'Next runs', 'text' => 'What starts next, below what runs now.'],
                ['title' => 'Latest runs', 'text' => 'The runs of all jobs, the latest first.', 'filters' => ['All runs', 'Problems only']],
            ],
        ];
    }
}
