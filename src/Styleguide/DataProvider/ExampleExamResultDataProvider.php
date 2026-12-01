<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleExamResultDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/exam-result';
    }

    public function getData(): array
    {
        return [
            'exam' => [
                'name' => 'TYPO3 CMS Certified Integrator (TCCI)',
                'place' => 'Online',
                'status' => 'Passed',
                'tone' => 'success',
                'date' => 'Mar 14, 2026, 9:30 AM',
                'relative' => '8 months ago',
                'message' => 'Congratulations, you have passed the exam!',
            ],
            'result' => [
                'total' => 40,
                'required' => 28,
                'correct' => 34,
                'categories' => [
                    ['name' => 'TypoScript and TSconfig', 'correct' => 8, 'total' => 8],
                    ['name' => 'Content elements', 'correct' => 7, 'total' => 8],
                    ['name' => 'Site configuration', 'correct' => 7, 'total' => 8],
                    ['name' => 'Templating with Fluid', 'correct' => 6, 'total' => 8],
                    ['name' => 'Backend users and permissions', 'correct' => 4, 'total' => 5],
                    ['name' => 'Extensions and updates', 'correct' => 2, 'total' => 3],
                ],
            ],
            'checks' => [
                [
                    'title' => 'Non-disclosure agreement (NDA)',
                    'ok' => true,
                    'text' => 'You have signed the NDA.',
                    'link' => 'View NDA',
                ],
                [
                    'title' => 'Rules',
                    'ok' => true,
                    'text' => 'You have accepted the rules.',
                    'link' => 'View Rules',
                ],
                [
                    'title' => 'Address',
                    'ok' => true,
                    'text' => "Jane Doe\nExample Street 12\n12345 Sample City",
                    'link' => 'Manage Address',
                ],
            ],
        ];
    }
}
