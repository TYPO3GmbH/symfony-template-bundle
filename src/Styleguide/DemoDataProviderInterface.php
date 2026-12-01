<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide;

use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

/**
 * The data of the demos of one component in the styleguide. The demos are
 * the templates in styleguide/demo/<key>/, they get the data as variables.
 */
#[AutoconfigureTag(self::TAG)]
interface DemoDataProviderInterface
{
    public const string TAG = 't3g.template.styleguide_demo_data';

    /**
     * The folder of the demos below styleguide/demo/, for example "chip"
     * or "example/dashboard".
     */
    public static function getKey(): string;

    /**
     * @return array<string, mixed>
     */
    public function getData(): array;
}
