<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class StepListDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'steplist';
    }

    public function getData(): array
    {
        return [
            'phases' => [
                ['name' => 'Fetch issues from Forge', 'state' => 'done', 'meta' => '1.2 s', 'fill' => 100],
                ['name' => 'Load Gerrit changes', 'state' => 'done', 'meta' => '4.8 s', 'fill' => 100],
                ['name' => 'Match changes to issues', 'state' => 'current', 'meta' => '412 of 1,030', 'fill' => 40],
                ['name' => 'Update Indexed Search', 'state' => 'upcoming', 'meta' => 'waiting', 'fill' => 0],
                ['name' => 'Send notifications', 'state' => 'upcoming', 'meta' => 'waiting', 'fill' => 0],
            ],
            'stopped' => [
                ['name' => 'Fetch issues from Forge', 'state' => 'done', 'meta' => '1.4 s', 'fill' => 100],
                ['name' => 'Load Gerrit changes', 'state' => 'stopped', 'meta' => 'HTTP 503', 'fill' => 55],
                ['name' => 'Match changes to issues', 'state' => 'skipped', 'meta' => 'skipped', 'fill' => 0],
                ['name' => 'Update Indexed Search', 'state' => 'skipped', 'meta' => 'skipped', 'fill' => 0],
            ],
            'total' => [
                'endsAt' => '10:43',
                'usual' => '3 min',
                'perMinute' => '743',
                'left' => 'about 1 min left in this step, done around 10:42',
            ],
        ];
    }
}
