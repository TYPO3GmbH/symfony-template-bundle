<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Twig\Extension;

use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormTypeInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\Exception\UndefinedOptionsException;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Real Symfony forms for the styleguide, so that it shows what the form
 * theme renders for the types of Symfony and of the bundle.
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
        private readonly ?FormFactoryInterface $formFactory = null,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('styleguide_form', [$this, 'createForm']),
        ];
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
}
