<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleExamExaminationDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/exam-examination';
    }

    public function getData(): array
    {
        $questions = [
            [
                'number' => 1,
                'text' => 'Which TypoScript setting disables the page cache for the current page?',
                'hint' => 'Select all answers that apply.',
                'answers' => ['config.no_cache = 1', 'config.cache_period = 0', 'page.config.disableAllHeaderCode = 1', 'config.sendCacheHeaders = 0'],
                'checked' => [0],
            ],
            [
                'number' => 2,
                'text' => 'Which file types are allowed for the Fluid template of a page layout in a site package?',
                'hint' => 'Select all answers that apply.',
                'answers' => ['.html', '.fluid', '.tmpl', '.xml'],
                'checked' => [0, 1],
            ],
            [
                'number' => 3,
                'text' => 'Where is the base URL of a site defined in TYPO3 v13?',
                'hint' => 'Select one answer.',
                'answers' => ['In the site configuration', 'In the TypoScript constants', 'In the .htaccess file', 'In the extension configuration'],
                'checked' => [],
            ],
        ];

        return [
            'category' => ['name' => 'Site configuration', 'exam' => 'TYPO3 CMS Certified Integrator (TCCI)'],
            'step' => 3,
            'totalSteps' => 6,
            'answered' => 2,
            'inStep' => 8,
            'timer' => '42:10',
            'timerEnd' => (new \DateTimeImmutable('+42 minutes'))->format(\DATE_ATOM),
            'progress' => ['answered' => 19, 'total' => 40],
            'questions' => $questions,
        ];
    }
}
