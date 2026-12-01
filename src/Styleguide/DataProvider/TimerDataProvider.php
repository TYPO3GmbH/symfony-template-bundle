<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class TimerDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'timer';
    }

    public function getData(): array
    {
        return [
            'running' => (new \DateTimeImmutable('+42 minutes'))->format(\DATE_ATOM),
            'ending' => (new \DateTimeImmutable('+4 minutes'))->format(\DATE_ATOM),
            'expired' => (new \DateTimeImmutable('-1 minute'))->format(\DATE_ATOM),
        ];
    }
}
