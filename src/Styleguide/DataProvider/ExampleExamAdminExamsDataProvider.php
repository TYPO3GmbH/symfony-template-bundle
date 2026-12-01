<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleExamAdminExamsDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/exam-admin-exams';
    }

    public function getData(): array
    {
        $exam = static fn (string $name, string $id, bool $mock, bool $active, int $duration, int $required, int $released, int $categories): array => [
            'name' => $name,
            'id' => $id,
            'mock' => $mock,
            'active' => $active,
            'duration' => $duration,
            'required' => $required,
            'released' => $released,
            'categories' => $categories,
            'tooFew' => $released < $required,
        ];

        return [
            'versions' => [
                '13' => [
                    $exam('TYPO3 CMS Certified Integrator (TCCI)', '0f6c2a1e-5b7d-4e0a-9d33-7a1c2b4e8f10', false, true, 90, 40, 126, 6),
                    $exam('TYPO3 CMS Certified Integrator (TCCI) Mock', '4a9e83d2-1c64-4f5b-8e07-b3d5a6c9e211', true, true, 90, 40, 74, 6),
                    $exam('TYPO3 CMS Certified Developer (TCCD)', '8d12f7b0-3a45-49c6-a1e8-c60f9d27b3a4', false, true, 120, 60, 52, 8),
                ],
                '12' => [
                    $exam('TYPO3 CMS Certified Integrator (TCCI)', 'c3b70e95-6d28-4a1f-b5c9-1e4f8a0d7266', false, false, 90, 40, 118, 6),
                    $exam('TYPO3 CMS Certified Editor (TCCE)', 'e51a4c7d-92f0-4b38-8d6a-2f7c1b9e0a53', false, false, 60, 30, 88, 4),
                ],
            ],
        ];
    }
}
