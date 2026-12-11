<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Tests\Unit\Form;

use PHPUnit\Framework\TestCase;
use Symfony\Bridge\Twig\Extension\FormExtension;
use Symfony\Bridge\Twig\Extension\TranslationExtension;
use Symfony\Bridge\Twig\Form\TwigRendererEngine;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormRenderer;
use Symfony\Component\Form\Forms;
use Symfony\Component\Form\FormTypeInterface;
use Symfony\Component\Form\FormView;
use T3G\Bundle\TemplateBundle\Tests\Unit\Form\Fixtures\FormFields;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\RuntimeLoader\FactoryRuntimeLoader;
use Twig\TwigFunction;

/**
 * The form theme of the bundle renders the fields of the form demos
 * (every core type of Symfony and every type of the bundle) with
 * the markup of Bootstrap 5, not with the classes of Bootstrap 4, which have
 * no styles in the bundle.
 */
class FormThemeTest extends TestCase
{
    /**
     * Classes of Bootstrap 4 that Bootstrap 5 dropped.
     */
    private const BOOTSTRAP_4_CLASSES = [
        'input-group-prepend',
        'input-group-append',
        'sr-only',
        'form-inline',
        'form-row',
        'form-control-range',
        'custom-file',
        'custom-control',
        'custom-select',
        'badge-danger',
    ];

    /**
     * Types without a demo of their own, and why.
     */
    private const TYPES_WITHOUT_DEMO = [
        'Base' => 'abstract',
        'Form' => 'the form itself',
        'Country' => 'the select of ChoiceType, needs symfony/intl',
        'Currency' => 'the select of ChoiceType, needs symfony/intl',
        'Language' => 'the select of ChoiceType, needs symfony/intl',
        'Locale' => 'the select of ChoiceType, needs symfony/intl',
        'Enum' => 'the select of ChoiceType for the cases of an enum',
        'Uuid' => 'a text field, needs symfony/uid',
        'Ulid' => 'a text field, needs symfony/uid',
    ];

    /**
     * @return iterable<string, array{string, list<array{name: string, type: string, data?: mixed, error?: string, options?: array<string, mixed>}>}>
     */
    public static function demoForms(): iterable
    {
        foreach (FormFields::get() as $key => $fields) {
            if (str_starts_with($key, 'symfony') || 'bundleTypes' === $key) {
                yield $key => [$key, $fields];
            }
        }
    }

    /**
     * @dataProvider demoForms
     *
     * @param list<array{name: string, type: string, data?: mixed, error?: string, options?: array<string, mixed>}> $fields
     */
    public function testDemoHasNoBootstrap4Markup(string $key, array $fields): void
    {
        $html = $this->render($key, $fields);

        foreach (self::BOOTSTRAP_4_CLASSES as $class) {
            self::assertDoesNotMatchRegularExpression('/class="[^"]*\b' . preg_quote($class, '/') . '\b/', $html, sprintf('The demo "%s" renders "%s".', $key, $class));
        }
    }

    public function testEveryTypeHasADemo(): void
    {
        $demoed = [];
        foreach (self::demoForms() as [, $fields]) {
            foreach ($fields as $field) {
                $demoed[$field['type']] = true;
            }
        }
        $types = [];
        foreach ([
            dirname((string) (new \ReflectionClass(Forms::class))->getFileName()) . '/Extension/Core/Type',
            dirname(__DIR__, 3) . '/src/Form/Extension/Type',
        ] as $directory) {
            foreach (glob($directory . '/*Type.php') ?: [] as $file) {
                $types[] = basename($file, 'Type.php');
            }
        }

        foreach ($types as $type) {
            if (!isset(self::TYPES_WITHOUT_DEMO[$type])) {
                self::assertArrayHasKey($type, $demoed, sprintf('The type "%s" has no demo in FormFields.', $type));
            }
        }
    }

    public function testMoneyPutsTheSymbolRightIntoTheInputGroup(): void
    {
        $html = $this->render('money', [['name' => 'cost', 'type' => 'Money', 'options' => ['currency' => 'EUR']]]);

        self::assertMatchesRegularExpression('#<div class="input-group\s*"><span class="input-group-text">€\s*</span><input#u', $html);
    }

    public function testPercentPutsTheSymbolAfterTheField(): void
    {
        $html = $this->render('percent', [['name' => 'share', 'type' => 'Percent']]);

        self::assertMatchesRegularExpression('#<input[^>]*class="form-control"[^>]*/><span class="input-group-text">%</span>\s*</div>#', $html);
    }

    public function testAnInvalidFieldIsMarkedInvalid(): void
    {
        $html = $this->render('invalid', [['name' => 'title', 'type' => 'Text', 'error' => 'This value should not be blank.']]);

        self::assertStringContainsString('class="form-control is-invalid"', $html);
        self::assertStringContainsString('<div class="invalid-feedback d-block" id="invalid_title_error1">This value should not be blank.</div>', $html);
    }

    public function testDatalistIsATextFieldWithSuggestions(): void
    {
        $html = $this->render('demo', [['name' => 'extension', 'type' => 'Datalist', 'data' => 'news', 'options' => ['choices' => ['news', 'solr']]]]);

        self::assertMatchesRegularExpression('#<input type="text" id="demo_extension" name="demo\[extension\]"[^>]* list="demo_extension_list"[^>]* value="news" />#', $html);
        self::assertStringContainsString('<datalist id="demo_extension_list">', $html);
    }

    public function testRemoteDatalistSendsTheValueOfThePickedEntry(): void
    {
        $html = $this->render('demo', [['name' => 'organization', 'type' => 'RemoteDatalist', 'data' => 'a1', 'options' => ['source_url' => '/search', 'preview_value' => 'TYPO3 GmbH']]]);

        self::assertStringContainsString('value="TYPO3 GmbH"', $html);
        self::assertMatchesRegularExpression('#<label[^>]* for="demo_organization"#', $html);
        self::assertStringContainsString('<input class="form-control" id="demo_organization" list="demo_organization_list"', $html);
        self::assertMatchesRegularExpression('#<input type="hidden" readonly="true" id="demo_organization_value" name="demo\[organization\]"[^>]*value="a1">#', $html);
    }

    /**
     * @param list<array{name: string, type: string, data?: mixed, error?: string, options?: array<string, mixed>}> $fields
     */
    private function render(string $name, array $fields): string
    {
        $bridge = dirname((string) (new \ReflectionClass(FormExtension::class))->getFileName(), 2) . '/Resources/views/Form';
        $loader = new FilesystemLoader([dirname(__DIR__, 3) . '/src/Resources/overrides/TwigBundle/Form', $bridge]);
        $environment = new Environment($loader, ['strict_variables' => true]);
        $environment->addExtension(new FormExtension());
        $environment->addExtension(new TranslationExtension());
        $environment->addFunction(new TwigFunction('icon', static fn (string $identifier): string => '<svg data-icon="' . $identifier . '"></svg>', ['is_safe' => ['html']]));
        $engine = new TwigRendererEngine(['custom_theme.html.twig'], $environment);
        $environment->addRuntimeLoader(new FactoryRuntimeLoader([FormRenderer::class => static fn (): FormRenderer => new FormRenderer($engine)]));
        $view = self::createForm($name, $fields);

        return $environment->createTemplate('{{ form(form) }}')->render(['form' => $view]);
    }
    /**
     * A form of the given fields, the errors marked as on a sent form.
     *
     * @param list<array{name: string, type: string, data?: mixed, error?: string, options?: array<string, mixed>}> $fields
     */
    private static function createForm(string $name, array $fields): FormView
    {
        $builder = Forms::createFormFactory()->createNamedBuilder($name, FormType::class);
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
                self::markInvalid($view[$field['name']]);
            }
        }

        return $view;
    }

    /**
     * @return class-string<FormTypeInterface>
     */
    private static function getFormType(string $type): string
    {
        foreach (['Symfony\\Component\\Form\\Extension\\Core\\Type\\', 'T3G\\Bundle\\TemplateBundle\\Form\\Extension\\Type\\'] as $namespace) {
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
}
