<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Twig\Extension;

use Psr\Container\ContainerInterface;
use Symfony\Component\DependencyInjection\Attribute\AutowireLocator;
use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;
use T3G\Bundle\TemplateBundle\Styleguide\Navigation;
use T3G\Bundle\TemplateBundle\Styleguide\Status;
use T3G\Bundle\TemplateBundle\Styleguide\Usage;
use Twig\Environment;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * The demos of the styleguide: a template of styleguide/demo/ rendered with
 * the data of its provider, shown with its Twig source, the HTML it renders
 * and the data.
 */
final class StyleguideExtension extends AbstractExtension
{
    public function __construct(
        #[AutowireLocator(DemoDataProviderInterface::TAG, defaultIndexMethod: 'getKey')]
        private readonly ContainerInterface $providers,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('styleguide_demo', [$this, 'renderDemo'], ['needs_environment' => true, 'is_safe' => ['html']]),
            new TwigFunction('styleguide_data', [$this, 'getData']),
            new TwigFunction('styleguide_has_data', [$this, 'hasData']),
            new TwigFunction('styleguide_navigation', [Navigation::class, 'getGroups']),
            new TwigFunction('styleguide_sections', [Navigation::class, 'getSections']),
            new TwigFunction('styleguide_example_pager', [Navigation::class, 'getExamplePager']),
            new TwigFunction('styleguide_examples', [Navigation::class, 'getExamples']),
            new TwigFunction('styleguide_open', [Status::class, 'getOpen']),
            new TwigFunction('styleguide_usage', [Usage::class, 'get']),
            new TwigFunction('styleguide_has_usage', [Usage::class, 'hasSignature']),
            new TwigFunction('styleguide_current_version', static fn (): string => Navigation::CURRENT_VERSION),
        ];
    }

    /**
     * @param string $name the demo, "<key>/<variant>", for example "chip/filter"
     * @param array{title?: string, description?: string, variables?: array<string, mixed>, plain?: bool, code?: bool, preview?: bool, template?: string, key?: string} $options
 * "template" and "key" show another template, like a whole example page, "preview" false its code only
     */
    public function renderDemo(Environment $environment, string $name, array $options = []): string
    {
        $template = $options['template'] ?? '@Template/styleguide/demo/' . $name . '.html.twig';
        $providerData = $this->getData($options['key'] ?? self::getKey($name));
        $data = array_merge($providerData, $options['variables'] ?? []);
        $preview = $options['preview'] ?? true;
        $html = $preview ? $environment->render($template, $data) : '';

        return $environment->render('@Template/styleguide/_demo.html.twig', [
            'id' => 'demo-' . trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($name)), '-'),
            'name' => $name,
            'title' => $options['title'] ?? null,
            'description' => $options['description'] ?? null,
            'plain' => $options['plain'] ?? false,
            'code' => $options['code'] ?? true,
            'preview' => $preview,
            'html' => $html,
            'htmlCode' => $preview ? self::formatCode($html) : null,
            'twigCode' => self::formatCode($environment->getLoader()->getSourceContext($template)->getCode()),
            'dataCode' => [] === $providerData ? null : json_encode($providerData, \JSON_PRETTY_PRINT | \JSON_UNESCAPED_SLASHES | \JSON_UNESCAPED_UNICODE),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function getData(string $key): array
    {
        if (!$this->providers->has($key)) {
            return [];
        }
        /** @var DemoDataProviderInterface $provider */
        $provider = $this->providers->get($key);

        return $provider->getData();
    }

    public function hasData(string $key): bool
    {
        return $this->providers->has($key);
    }

    /**
     * The key of a demo: its name without the last part.
     */
    public static function getKey(string $name): string
    {
        $position = strrpos($name, '/');

        return false === $position ? $name : substr($name, 0, $position);
    }

    /**
     * Code for reading: without the indentation all lines share, without
     * blank lines at its ends and without more than one blank line in a row.
     */
    public static function formatCode(string $code): string
    {
        $lines = preg_split('/\R/', $code) ?: [];
        $lines = array_map(static fn (string $line): string => rtrim($line), $lines);
        $indents = array_map(
            static fn (string $line): int => strlen($line) - strlen(ltrim($line)),
            array_filter($lines, static fn (string $line): bool => '' !== $line)
        );
        $indent = [] === $indents ? 0 : min($indents);
        $result = [];
        foreach ($lines as $line) {
            $line = substr($line, $indent);
            if ('' === $line && ([] === $result || '' === end($result))) {
                continue;
            }
            $result[] = $line;
        }

        return trim(implode("\n", $result), "\n");
    }
}
