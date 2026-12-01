<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleExamScheduleDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/exam-schedule';
    }

    public function getData(): array
    {
        return [
            'choices' => [
                [
                    'icon' => 'actions-globe',
                    'title' => 'Online',
                    'lead' => 'Take your exam online, anytime, anywhere',
                    'text' => 'Take your certification exam from the comfort of your home or office. All you need is a stable internet connection and a quiet environment. You choose the time: fully flexible, fully official.',
                    'action' => 'Schedule Online Exam',
                    'disabled' => false,
                    'note' => null,
                ],
                [
                    'icon' => 'actions-calendar',
                    'title' => 'At an Event',
                    'lead' => 'Take your exam at a TYPO3 event',
                    'text' => 'Join the TYPO3 community and take your certification exam in person at a TYPO3 event. Choose from a list of upcoming events across Europe. Great atmosphere, face-to-face interaction, and support from the TYPO3 team.',
                    'action' => 'Schedule Exam at an Event',
                    'disabled' => true,
                    'note' => "Currently, there is no event available for scheduling. If you wish to schedule for an upcoming event, please contact the event's organizers.",
                ],
            ],
        ];
    }
}
