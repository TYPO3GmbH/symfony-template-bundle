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
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormTypeInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\Exception\UndefinedOptionsException;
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
    /**
     * Where styleguide_form() looks for the types of the fields.
     */
    public const array FORM_TYPE_NAMESPACES = [
        'Symfony\\Component\\Form\\Extension\\Core\\Type\\',
        'T3G\\Bundle\\TemplateBundle\\Form\\Extension\\Type\\',
    ];

    public function __construct(
        #[AutowireLocator(DemoDataProviderInterface::TAG, defaultIndexMethod: 'getKey')]
        private readonly ContainerInterface $providers,
        private readonly ?FormFactoryInterface $formFactory = null,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('styleguide_demo', [$this, 'renderDemo'], ['needs_environment' => true, 'is_safe' => ['html']]),
            new TwigFunction('styleguide_data', [$this, 'getData']),
            new TwigFunction('styleguide_form', [$this, 'createForm']),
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

    /**
     * A real Symfony form for a demo, so that the demo shows what the form
     * theme renders for the types of Symfony and of the bundle.
     *
     * @param string $name the name of the form, the prefix of its fields
     * @param list<array{name: string, type: string, data?: mixed, error?: string, options?: array<string, mixed>}> $fields
     *        "type" is the name of a type without "Type": a core type of Symfony, for example "Money", or one of the
     *        bundle, for example "FileUpload". "error" shows the field as invalid with this message.
     */
    public function createForm(string $name, array $fields): FormView
    {
        if (null === $this->formFactory) {
            throw new \LogicException('The styleguide needs the form component for "styleguide_form()".');
        }
        try {
            // A demo sends nothing, so it needs no token and no session.
            $builder = $this->formFactory->createNamedBuilder($name, FormType::class, null, ['csrf_protection' => false]);
        } catch (UndefinedOptionsException) {
            $builder = $this->formFactory->createNamedBuilder($name);
        }
        foreach ($fields as $field) {
            $options = $field['options'] ?? [];
            if (array_key_exists('data', $field)) {
                $options['data'] = $field['data'];
            }
            $builder->add($field['name'], self::getFormType($field['type']), $options);
        }
        $form = $builder->getForm();
        foreach ($fields as $field) {
            if (isset($field['error'])) {
                $form->get($field['name'])->addError(new FormError($field['error']));
            }
        }
        $view = $form->createView();
        foreach ($fields as $field) {
            if (isset($field['error'])) {
                // An error marks a field as invalid only once the form is sent.
                self::markInvalid($view[$field['name']]);
            }
        }

        return $view;
    }

    /**
     * @return class-string<FormTypeInterface>
     */
    public static function getFormType(string $type): string
    {
        foreach (self::FORM_TYPE_NAMESPACES as $namespace) {
            $class = $namespace . $type . 'Type';
            if (class_exists($class) && is_subclass_of($class, FormTypeInterface::class)) {
                return $class;
            }
        }
        throw new \InvalidArgumentException(sprintf('There is no form type "%s" in Symfony or the bundle.', $type));
    }

    private static function markInvalid(FormView $view): void
    {
        $view->vars['valid'] = false;
        foreach ($view->children as $child) {
            self::markInvalid($child);
        }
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
