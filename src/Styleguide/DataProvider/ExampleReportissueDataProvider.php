<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleReportissueDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/reportissue';
    }

    public function getData(): array
    {
        return [
            'query' => 'Image crop fails in the file list',
            'kind' => 'bug',
            'kinds' => [
                ['value' => 'bug', 'label' => 'Something is broken', 'text' => 'A bug in the TYPO3 Core', 'icon' => 'actions-debug'],
                ['value' => 'feature', 'label' => 'An idea for something new', 'text' => 'A feature or an improvement', 'icon' => 'actions-lightbulb'],
            ],
            'steps' => ['Describe it', 'Check known issues', 'Report it in Forge'],
            'current' => 2,
            'total' => 7,
            'matches' => [
                ['id' => '105432', 'subject' => 'Image crop fails in the file list for files with spaces', 'category' => 'Filelist', 'tracker' => 'Bug', 'tracker_tone' => 'bug', 'tone' => 'teal', 'status' => 'Accepted', 'author' => 'Jane Doe', 'updated' => '2 days ago', 'version' => '13.4'],
                ['id' => '104877', 'subject' => 'Cropping an image in the file list throws an exception', 'category' => 'Backend', 'tracker' => 'Bug', 'tracker_tone' => 'bug', 'tone' => 'info', 'status' => 'In Progress', 'author' => 'Lukas Berger', 'updated' => '1 week ago', 'version' => '12.4'],
                ['id' => '103210', 'subject' => 'Image editor loses the crop area after a rotation', 'category' => 'Filelist', 'tracker' => 'Bug', 'tracker_tone' => 'bug', 'tone' => 'purple', 'status' => 'Needs Feedback', 'author' => 'Mira Svensson', 'updated' => '3 weeks ago', 'version' => '13.4'],
            ],
            'checklist' => [
                'The TYPO3 and PHP version',
                'The steps to reproduce it',
                'What you expected, and what happened',
                'A screenshot or the error message',
            ],
        ];
    }
}
