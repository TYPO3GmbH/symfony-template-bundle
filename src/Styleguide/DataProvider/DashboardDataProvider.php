<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class DashboardDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'dashboard';
    }

    public function getData(): array
    {
        return [
            'cards' => [
                ['icon' => 'actions-brand-typo3', 'title' => 'TYPO3 Core', 'text' => 'TYPO3 13.4.3 is out. Update your projects and read the release notes.'],
                ['icon' => 'actions-brand-x', 'title' => 'News', 'text' => 'The latest posts from the TYPO3 community.'],
                ['icon' => 'actions-brand-facebook', 'title' => 'Community', 'text' => 'Join the discussion with other integrators and developers.'],
                ['icon' => 'actions-brand-discord', 'title' => 'Discord', 'text' => 'Ask your question in the #typo3-cms channel and get help in minutes.'],
                ['icon' => 'actions-brand-slack', 'title' => 'Slack', 'text' => 'Over 8,000 members talk about TYPO3 in the community workspace.'],
            ],
            'spanCards' => [
                ['icon' => 'actions-brand-typo3', 'title' => 'Releases', 'paragraphs' => ['TYPO3 12.4.25 LTS and 13.4.3 were released.']],
                ['icon' => 'actions-brand-discord', 'title' => 'Discord', 'paragraphs' => ['Mira Svensson answered 14 questions this week.']],
                ['icon' => 'actions-brand-x', 'title' => 'Security', 'paragraphs' => ['Security bulletin TYPO3-CORE-SA-2026-004 is published.', 'Update to 13.4.3 or 12.4.25 as soon as possible.']],
                ['icon' => 'actions-brand-facebook', 'title' => 'Events', 'paragraphs' => ['The next TYPO3 Developer Days take place in Berlin.', 'The call for papers is open until the end of the month.']],
                ['icon' => 'actions-brand-slack', 'title' => 'Teams', 'paragraphs' => ['Join one of the community teams and shape the future of TYPO3.']],
            ],
            'entries' => [
                ['icon' => 'actions-brand-typo3', 'title' => '#105432 Backend: Page tree does not refresh after moving a page', 'badge' => '13.4'],
                ['icon' => 'actions-brand-typo3', 'title' => '#105218 Indexed Search: Result list ignores language restriction', 'badge' => '12.4'],
                ['icon' => 'actions-brand-typo3', 'title' => '#104977 DataHandler: Copying a record loses its workspace state', 'badge' => '14.0'],
            ],
            'actions' => [
                ['icon' => 'actions-brand-typo3', 'title' => 'Update TYPO3', 'subtitle' => 'Version 13.4.3 is available', 'action' => 'Update'],
                ['icon' => 'actions-brand-discord', 'title' => 'Join Discord', 'subtitle' => 'Chat with 3,200 members', 'action' => 'Join'],
                ['icon' => 'actions-brand-x', 'title' => 'Follow TYPO3', 'subtitle' => 'News and release announcements', 'action' => 'Follow'],
            ],
            'accesses' => [
                ['title' => 'Certification Bundle', 'subtitle' => 'Bundle of three exams', 'facts' => ['Used online exams' => '1 of 3', 'Passed exam' => 'TCCC'], 'pill' => ['label' => 'Valid until: Jun 30, 2027', 'tone' => 'warning'], 'note' => 'You choose the certification in the next step.', 'action' => 'Schedule', 'disabled' => false],
                ['title' => 'TCCD', 'subtitle' => 'Single certification purchase', 'facts' => [], 'pill' => ['label' => 'Valid until: Jan 20, 2027', 'tone' => 'danger'], 'note' => 'Scheduling is unavailable while an exam of this type is in progress.', 'action' => 'Schedule', 'disabled' => true],
            ],
            'promotions' => [
                ['variant' => null, 'title' => 'Certification Bundle', 'subline' => 'All certifications. One purchase.', 'copy' => 'One price per person for all TCCx certifications, including mock exams and multiple attempts. Valid for two years.', 'link' => 'Get the Bundle'],
                ['variant' => 'analytics', 'title' => 'TYPO3 Analytics', 'subline' => 'Cookieless tracking, native in TYPO3.', 'copy' => 'Privacy-first website analytics directly in your TYPO3 backend, without cookies or consent banners. Hosted in Germany.', 'link' => 'Discover TYPO3 Analytics'],
            ],
            'certificates' => [
                ['badge' => 'tccc', 'title' => 'TYPO3 CMS Certified Consultant', 'active' => true, 'meta' => '12.03.25 - 12.03.28'],
                ['badge' => 'tccd', 'title' => 'TYPO3 CMS Certified Developer', 'active' => false, 'meta' => null],
                ['badge' => 'tcce', 'title' => 'TYPO3 CMS Certified Editor', 'active' => false, 'meta' => null],
                ['badge' => 'tcci', 'title' => 'TYPO3 CMS Certified Integrator', 'active' => false, 'meta' => 'Expired 29.06.24'],
            ],
            'alignedCards' => [
                ['icon' => 'actions-brand-typo3', 'title' => 'Releases', 'text' => 'TYPO3 13.4.3 is out.', 'link' => 'Read the release notes'],
                ['icon' => 'actions-marker', 'title' => 'Upcoming On-Site Certification Events', 'text' => 'Take your exam at the TYPO3 Developer Days in Karlsruhe.', 'link' => 'See all events'],
                ['icon' => 'actions-rss', 'title' => 'News', 'text' => 'The latest posts from the TYPO3 community, the release team and the TYPO3 Association.', 'link' => 'All news'],
            ],
            'severities' => ['primary', 'secondary', 'success', 'info', 'warning', 'danger'],
            'columns' => [
                ['icon' => 'actions-brand-typo3', 'title' => 'Contribution', 'text' => 'Fix a bug, write documentation or review a change on Gerrit.', 'width' => 'dashboard-item-col-lg-w4'],
                ['icon' => 'actions-brand-slack', 'title' => 'Mentoring', 'text' => 'Lukas Berger and Jane Doe guide first-time contributors through their first patch set.', 'width' => 'dashboard-item-col-lg-w8'],
            ],
        ];
    }
}
