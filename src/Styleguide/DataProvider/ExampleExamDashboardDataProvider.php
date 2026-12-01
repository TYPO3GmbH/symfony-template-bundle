<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleExamDashboardDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/exam-dashboard';
    }

    public function getData(): array
    {
        return [
            'groups' => [
                [
                    'title' => 'Current exams',
                    'exams' => [
                        [
                            'title' => 'TCCI',
                            'mock' => false,
                            'place' => 'Online',
                            'date' => 'Dec 3, 2026, 10:00 AM',
                            'relative' => 'in 2 days',
                            'action' => ['label' => 'Take Exam', 'tone' => 'primary'],
                            'status' => null,
                        ],
                    ],
                ],
                [
                    'title' => 'Upcoming exams',
                    'exams' => [
                        [
                            'title' => 'TCCD',
                            'mock' => false,
                            'place' => 'T3CON26 Berlin',
                            'date' => 'Feb 12, 2027, 2:00 PM',
                            'relative' => 'in 2 months',
                            'action' => null,
                            'status' => ['label' => 'Waiting for date', 'tone' => 'info'],
                        ],
                        [
                            'title' => 'TCCI',
                            'mock' => true,
                            'place' => 'Online',
                            'date' => 'Dec 20, 2026, 9:00 AM',
                            'relative' => 'in 19 days',
                            'action' => ['label' => 'Prepare your Exam', 'tone' => 'primary'],
                            'status' => null,
                        ],
                    ],
                ],
            ],
            'schedule' => [
                'bundle' => [
                    'title' => 'TYPO3 CMS Certification Bundle',
                    'usedOnline' => 1,
                    'maxOnline' => 3,
                    'available' => 'TCCI, TCCD, TCCE',
                    'passed' => 'TCCC',
                    'validUntil' => 'Jun 30, 2027',
                    'validityTone' => 'warning',
                    'canSchedule' => true,
                ],
                'accesses' => [
                    [
                        'title' => 'TCCE',
                        'validUntil' => 'Nov 15, 2027',
                        'validityTone' => 'success',
                        'blocked' => false,
                    ],
                    [
                        'title' => 'TCCD',
                        'validUntil' => 'Jan 20, 2027',
                        'validityTone' => 'danger',
                        'blocked' => true,
                    ],
                ],
            ],
            'events' => [
                [
                    'title' => 'T3CON26 Berlin',
                    'date' => 'Feb 12, 2027, 9:00 AM',
                    'address' => "Estrel Congress Center\nSonnenallee 225\n12057 Berlin",
                    'badge' => ['label' => 'Seats available', 'tone' => 'success'],
                ],
                [
                    'title' => 'TYPO3 Developer Days 2027',
                    'date' => 'Apr 22, 2027, 9:00 AM',
                    'address' => "Hotel Bergblick\nAlpenstrasse 4\n6020 Innsbruck",
                    'badge' => ['label' => 'Few seats left', 'tone' => 'warning'],
                ],
                [
                    'title' => 'TYPO3 Community Day Utrecht',
                    'date' => 'Jun 5, 2027, 10:00 AM',
                    'address' => "Jaarbeurs Utrecht\nJaarbeursplein 6\n3521 AL Utrecht",
                    'badge' => ['label' => 'Fully booked', 'tone' => 'danger'],
                ],
            ],
            'certifications' => [
                ['type' => 'tcci', 'title' => 'TYPO3 CMS Certified Integrator (TCCI)', 'state' => 'none', 'date' => null],
                ['type' => 'tccd', 'title' => 'TYPO3 CMS Certified Developer (TCCD)', 'state' => 'expired', 'date' => 'Mar 14, 2026'],
                ['type' => 'tcce', 'title' => 'TYPO3 CMS Certified Editor (TCCE)', 'state' => 'none', 'date' => null],
                ['type' => 'tccc', 'title' => 'TYPO3 CMS Certified Consultant (TCCC)', 'state' => 'active', 'date' => 'Sep 30, 2028'],
            ],
        ];
    }
}
