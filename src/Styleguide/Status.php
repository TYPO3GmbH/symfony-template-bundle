<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide;

use Twig\Environment;

/**
 * What the status page of the styleguide shows: per page whether it shows
 * its demos with styleguide_demo() and has a data provider, and the open
 * work that is no check, see OPEN.
 */
final class Status
{
    /**
     * Open work, kept by hand: remove an item once it is done.
     *
     * @var list<array{area: string, title: string, note?: string}>
     */
    public const array OPEN = [
        ['area' => 'Components', 'title' => 'Port the hero with people beside it from Forger', 'note' => '.hero-layout and .hero-people of "Get involved"; the example stacks them plainly for now.'],
        ['area' => 'Components', 'title' => 'Add a detail page layout and a timeline', 'note' => 'The issue example uses Bootstrap columns and a row list for the history.'],
        ['area' => 'Components', 'title' => 'Add a search field with options', 'note' => 'Search with "Include closed" as part of the field; the examples use an input group.'],
        ['area' => 'Components', 'title' => 'Status pills with icons for marks and comments', 'note' => 'Regression, good first issue, unresolved comments.'],
        ['area' => 'Examples', 'title' => 'Check the examples against Forger in the browser', 'note' => 'Sprint board: restricted notice and the foot of the cards; system and year in review: details.'],
        ['area' => 'Examples', 'title' => 'Add the My Work overview and reviews views'],
        ['area' => 'Documentation', 'title' => 'Document the new component classes in README.md'],
        ['area' => 'Forger', 'title' => 'Replace the own modules of Forger by the classes of the bundle', 'note' => 'Also remove its header code, the breadcrumb macro and App\\Menu\\Breadcrumb, and set breadcrumb.enabled.'],
        ['area' => 'Release', 'title' => 'Release 7.2 and raise Navigation::CURRENT_VERSION afterwards'],
    ];

    public function __construct(private readonly Environment $twig)
    {
    }

    /**
     * @return array<string, list<array{entry: array<string, mixed>, template: bool, demos: bool, provider: bool}>>
     */
    public function getPages(callable $hasProvider): array
    {
        $pages = [];
        foreach (Navigation::getGroups() as $group => $entries) {
            foreach ($entries as $entry) {
                $template = $entry['isExample']
                    ? '@Template/styleguide/example/' . $entry['key'] . '.html.twig'
                    : '@Template/styleguide/component/' . self::componentKey($entry['key']) . '.html.twig';
                $exists = $this->twig->getLoader()->exists($template);
                $code = $exists ? $this->twig->getLoader()->getSourceContext($template)->getCode() : '';
                $pages[$group][] = [
                    'entry' => $entry,
                    'template' => $exists,
                    'demos' => $entry['isExample'] || str_contains($code, 'styleguide_demo('),
                    'provider' => $hasProvider($entry['isExample'] ? 'example/' . $entry['key'] : self::componentKey($entry['key'])),
                ];
            }
        }

        return $pages;
    }

    /**
     * The PDF pages share one template and one provider.
     */
    private static function componentKey(string $key): string
    {
        return str_starts_with($key, 'pdf_') ? 'pdf' : $key;
    }
}
