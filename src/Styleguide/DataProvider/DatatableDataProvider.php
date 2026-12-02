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

final class DatatableDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'datatable';
    }

    public function getData(): array
    {
        return [
            'rows' => [
                ['id' => 105432, 'title' => 'Page tree does not refresh after moving a page', 'category' => 'Backend', 'status' => 'New', 'tone' => 'danger', 'author' => 'Jane Doe'],
                ['id' => 105218, 'title' => 'Result list ignores language restriction', 'category' => 'Indexed Search', 'status' => 'Accepted', 'tone' => 'success', 'author' => 'Lukas Berger'],
                ['id' => 104977, 'title' => 'Copying a record loses its workspace state', 'category' => 'DataHandler', 'status' => 'Under Review', 'tone' => 'warning', 'author' => 'Mira Svensson'],
            ],
            'severities' => ThemeConstants::getThemeColors(),
            'wideColumns' => ['ID', 'Title', 'Category', 'Status', 'Author', 'Created', 'Updated', 'Version', 'Assignee', 'Votes', 'Comments', 'Patch sets'],
            'wideRow' => ['105432', 'Page tree does not refresh', 'Backend', 'New', 'Jane Doe', '2026-10-02', '2026-11-18', '13.4', 'Lukas Berger', '5', '12', '3'],
            'visibilities' => ['Public', 'Logged-in users', 'Private'],
            'registrations' => [
                ['name' => 'Jane Doe', 'email' => 'jane.doe@example.com', 'domain' => 'example.com'],
                ['name' => 'Lukas Berger', 'email' => 'lukas.berger@example.org', 'domain' => 'example.org'],
            ],
            'notes' => [
                'columns' => [
                    ['label' => 'TCCI', 'price' => '€199'],
                    ['label' => 'TCCD', 'price' => '€199'],
                    ['label' => 'TCCE', 'price' => '€149'],
                    ['label' => 'TCCC', 'price' => '€249'],
                ],
                'rows' => [
                    ['name' => 'Jane Doe', 'username' => 'jane.doe', 'cells' => [
                        ['kind' => 'badge', 'note' => 'Valid until 12 Mar 2028'],
                        ['kind' => 'check', 'note' => 'Expired 1 Jun 2025'],
                        ['kind' => 'check'],
                        ['kind' => 'check'],
                    ]],
                    ['name' => 'Lukas Berger', 'username' => 'lukas.berger', 'cells' => [
                        ['kind' => 'check'],
                        ['kind' => 'status', 'label' => 'Active'],
                        ['kind' => 'check', 'note' => 'Expired 14 Sep 2024'],
                        ['kind' => 'badge', 'note' => 'Valid until 3 Dec 2027'],
                    ]],
                    ['name' => 'Mira Svensson', 'username' => 'mira.svensson', 'cells' => [
                        ['kind' => 'text', 'label' => 'Included in bundle'],
                        ['kind' => 'text', 'label' => 'Included in bundle'],
                        ['kind' => 'text', 'label' => 'Included in bundle'],
                        ['kind' => 'text', 'label' => 'Included in bundle'],
                    ]],
                ],
            ],
            'matrix' => [
                'columns' => ['TCCI', 'TCCD', 'TCCE', 'TCCC'],
                'rows' => [
                    ['name' => 'Jane Doe', 'cells' => ['Certified', 'Certified', '', '']],
                    ['name' => 'Lukas Berger', 'cells' => ['', 'Booked', '', 'Certified']],
                    ['name' => 'Mira Svensson', 'cells' => ['Certified', '', 'Expired', '']],
                ],
            ],
        ];
    }
}
