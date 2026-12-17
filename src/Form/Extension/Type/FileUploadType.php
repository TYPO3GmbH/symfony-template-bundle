<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Form\Extension\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * A file field that shows the image it holds: the current one and, once
 * the user picked a file, the new one. See the block "file_upload_widget"
 * of the form theme and the component "File upload" in the Storybook of t3g/hottie-ui.
 */
class FileUploadType extends AbstractType
{
    public function getParent(): string
    {
        return FileType::class;
    }

    public function getBlockPrefix(): string
    {
        return 'file_upload';
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // The url of the image the field holds now, null for none
            'current_file' => null,
            // "logo": a box that shows the whole image, "avatar": a circle the image fills
            'variant' => 'logo',
            // The mime types to offer and to check in the browser, for example ['image/png', 'image/jpeg']
            'accept' => ['image/jpeg', 'image/png', 'image/svg+xml'],
            // The largest size in bytes to check in the browser, null for no check
            'max_size' => null,
            // A line below the field, for example "JPG, PNG or SVG, 2 MB at most"
            'hint' => null,
        ]);
        $resolver->setAllowedTypes('current_file', ['null', 'string']);
        $resolver->setAllowedValues('variant', ['logo', 'avatar']);
        $resolver->setAllowedTypes('accept', 'array');
        $resolver->setAllowedTypes('max_size', ['null', 'int']);
        $resolver->setAllowedTypes('hint', ['null', 'string']);
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $view->vars['current_file'] = $options['current_file'];
        $view->vars['variant'] = $options['variant'];
        $view->vars['max_size'] = $options['max_size'];
        $view->vars['hint'] = $options['hint'];
        if ([] !== $options['accept'] && !isset($view->vars['attr']['accept'])) {
            $view->vars['attr']['accept'] = implode(',', $options['accept']);
        }
    }
}
