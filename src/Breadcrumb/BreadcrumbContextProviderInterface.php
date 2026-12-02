<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Breadcrumb;

/**
 * Tells the breadcrumb what the current request is about, for example the
 * user or the organization a page belongs to. A service of the application
 * that implements it is found by autoconfiguration (the tag
 * "template.breadcrumb_context"); the first context that is not null
 * becomes the first item of the trail, in place of the home page.
 */
interface BreadcrumbContextProviderInterface
{
    /**
     * @return array{label: string, url: string}|null null without a context, for example signed out
     */
    public function getBreadcrumbContext(): ?array;
}
