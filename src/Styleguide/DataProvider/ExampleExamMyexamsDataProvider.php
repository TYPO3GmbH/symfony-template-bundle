<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleExamMyexamsDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/exam-myexams';
    }

    public function getData(): array
    {
        $card = static fn (string $title, string $status, string $tone, ?string $place, ?string $date, ?string $relative, ?string $address, string $info = '90 min · 40 Questions', ?string $action = null): array => [
            'title' => $title,
            'info' => $info,
            'status' => $status,
            'tone' => $tone,
            'place' => $place,
            'date' => $date,
            'relative' => $relative,
            'address' => $address,
            'action' => $action,
        ];

        return [
            'upcoming' => [
                $card('TCCD', 'Waiting for date', 'info', 'T3CON26 Berlin', 'Feb 12, 2027, 2:00 PM', 'in 2 months', "Estrel Congress Center\nSonnenallee 225\n12057 Berlin", '120 min · 60 Questions'),
                $card('TCCE', 'Waiting for check-in', 'warning', 'Online', 'Dec 15, 2026, 11:00 AM', 'in 14 days', null, '60 min · 30 Questions'),
            ],
            'current' => [
                $card('TCCI', 'Starting', 'success', 'Online', 'Dec 1, 2026, 10:00 AM', 'now', null, '90 min · 40 Questions', 'Take'),
            ],
            'preparation' => [
                $card('TCCC', 'Scheduling', 'secondary', 'T3 Developer Days 2027', 'Apr 22, 2027, 9:00 AM', 'in 4 months', "Hotel Bergblick\nAlpenstrasse 4\n6020 Innsbruck", '75 min · 35 Questions'),
            ],
            'past' => [
                ['title' => 'TCCI', 'place' => 'Online', 'status' => 'Passed', 'tone' => 'success', 'date' => 'Mar 14, 2026, 9:30 AM', 'relative' => '8 months ago'],
                ['title' => 'TCCD', 'place' => 'T3CON25 Dresden', 'status' => 'Failed', 'tone' => 'danger', 'date' => 'Oct 9, 2025, 3:00 PM', 'relative' => '1 year ago'],
                ['title' => 'TCCE', 'place' => 'Online', 'status' => 'Passed', 'tone' => 'success', 'date' => 'May 2, 2025, 1:00 PM', 'relative' => '1 year ago'],
            ],
        ];
    }
}
