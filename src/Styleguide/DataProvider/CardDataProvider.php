<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;
use T3G\Bundle\TemplateBundle\ThemeConstants;

final class CardDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'card';
    }

    public function getData(): array
    {
        return [
            'colors' => ThemeConstants::getThemeColors(),
            'backgrounds' => [
                ['color' => 'orange', 'label' => 'Orange', 'title' => 'Accessibility note', 'text' => 'Orange may only be used for large text such as headings and buttons, not for body text or small <a href="#">links</a>.', 'action' => 'Discover more'],
                ['color' => 'orange-light', 'label' => 'Orange Light', 'title' => 'Did you know?', 'text' => 'More than <a href="#">500,000 websites</a> are powered by <strong>TYPO3</strong> worldwide.', 'action' => 'Explore stories'],
                ['color' => 'blue', 'label' => 'Blue', 'title' => 'Customer Success', 'text' => 'Cities and municipalities rely on <strong>TYPO3</strong> for secure <a href="#">digital services</a>.', 'action' => 'Read case study'],
                ['color' => 'blue-light', 'label' => 'Blue Light', 'title' => 'Quick Tip', 'text' => 'Automate <a href="#">recurring tasks</a> with the <strong>TYPO3</strong> Scheduler.', 'action' => 'Learn more'],
                ['color' => 'red', 'label' => 'Red', 'title' => 'Important Update', 'text' => 'Extended Support ensures your <strong>TYPO3</strong> stays secure beyond standard <a href="#">support</a>.', 'action' => 'Discover more'],
                ['color' => 'red-light', 'label' => 'Red Light', 'title' => 'Community Spirit', 'text' => 'Contributions from thousands of users drive <a href="#">TYPO3 forward</a>.', 'action' => 'Get involved'],
                ['color' => 'green', 'label' => 'Green', 'title' => 'Sustainable Choice', 'text' => '<strong>TYPO3</strong> <a href="#">enables long-term projects</a> with low total cost of ownership.', 'action' => 'Learn more'],
                ['color' => 'green-light', 'label' => 'Green Light', 'title' => 'Collaboration', 'text' => 'Agencies, enterprises, and <a href="#">institutions</a> work together in the <strong>TYPO3</strong> ecosystem.', 'action' => 'Find partners'],
                ['color' => 'violet', 'label' => 'Violet', 'title' => 'Innovation', 'text' => '<strong>TYPO3</strong> provides endless <a href="#">flexibility</a> for digital experiences.', 'action' => 'Discover possibilities'],
                ['color' => 'violet-light', 'label' => 'Violet Light', 'title' => 'Knowledge Hub', 'text' => 'Access training materials, <a href="#">guides</a>, and certification options.', 'action' => 'Start learning'],
                ['color' => 'white', 'label' => 'White', 'title' => 'Simple & Clear', 'text' => 'A white background gives your content maximum <a href="#">focus</a>.', 'action' => 'Read more'],
                ['color' => 'stone', 'label' => 'Stone', 'title' => 'Background Info', 'text' => '<strong>TYPO3</strong> is maintained by an active open-source <a href="#">community</a>.', 'action' => 'See community'],
                ['color' => 'secondary', 'label' => 'Secondary', 'title' => 'Spotlight', 'text' => '<strong>TYPO3</strong> is trusted by leading organizations <a href="#">worldwide</a>.', 'action' => 'Explore references'],
                ['color' => 'white', 'gradient' => true, 'label' => 'Gradient', 'title' => 'TYPO3 in Action', 'text' => 'Create <a href="#">seamless digital experiences</a> with <strong>TYPO3</strong> across industries.', 'action' => 'See use cases'],
            ],
            'cards' => [
                [
                    'title' => 'Extension compatibility for TYPO3 14.0',
                    'text' => 'Extension authors can now check their code against the 14.0 sprint release. The upgrade guide lists every breaking change that affects extensions, together with the matching Rector rule.',
                ],
                [
                    'title' => 'Faster indexing in Indexed Search',
                    'text' => 'Pages are now indexed in smaller batches, so the scheduler task no longer runs into the PHP memory limit on large installations.',
                ],
            ],
        ];
    }
}
