<?php
declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\DependencyInjection\Loader;
use T3G\Bundle\TemplateBundle\Breadcrumb\BreadcrumbContextProviderInterface;
use T3G\Bundle\TemplateBundle\ConfigurationSet\AbstractConfigurationSet;

class TemplateExtension extends Extension implements PrependExtensionInterface
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);
        $configurationSetClassName = $config['application']['configurationSet'];

        if (!is_a($configurationSetClassName, AbstractConfigurationSet::class, true)) {
            throw new InvalidConfigurationException(
                sprintf(
                    't3g.template.config.application.configurationSet must extend %s. "%s" given.',
                    AbstractConfigurationSet::class,
                    $configurationSetClassName
                )
            );
        }

        call_user_func_array($configurationSetClassName . '::apply', [&$config]);

        $container->setParameter('t3g.template.config', $config);
        $container->setParameter('t3g.template.config.menu.class', $config['application']['menu']['class']);
        $container->setParameter('t3g.template.config.security', $config['application']['security']);

        $container->registerForAutoconfiguration(BreadcrumbContextProviderInterface::class)
            ->addTag('template.breadcrumb_context');

        $loader = new Loader\YamlFileLoader($container, new FileLocator(__DIR__ . '/../Resources/config'));
        $loader->load('services.yaml');
    }

    public function prepend(ContainerBuilder $container): void
    {
        if ($container->hasExtension('framework')) {
            $container->prependExtensionConfig(
                'framework',
                [
                    'assets' => [
                        'packages' => [
                            'template' => [
                                'json_manifest_path' => '%kernel.project_dir%/public/bundles/template/manifest.json'
                            ]
                        ]
                    ],
                    'cache' => [
                        'pools' => [
                            'template_bundle_icons.cache' =>  [
                                'default_lifetime' => 86400,
                                'adapters' => [
                                    'cache.adapter.array',
                                    'cache.adapter.filesystem',
                                ],
                            ],
                        ],
                    ],
                ]
            );
        }
        if ($container->hasExtension('knp_menu')) {
            $container->prependExtensionConfig(
                'knp_menu',
                [
                    'twig' => [
                        'template' => '@Template/menu/navbar.html.twig'
                    ]
                ]
            );
        }
        if ($container->hasExtension('knp_paginator')) {
            $container->prependExtensionConfig(
                'knp_paginator',
                [
                    'template' => [
                        'pagination' => '@Template/pagination/pagination.html.twig',
                        'sortable' => '@Template/pagination/sortable.html.twig'
                    ]
                ]
            );
        }
        if ($container->hasExtension('twig')) {
            $container->prependExtensionConfig(
                'twig',
                [
                    'form_themes' => [
                        'custom_theme.html.twig'
                    ],
                    'paths' => [
                        __DIR__ . '/../Resources/overrides/TwigBundle' => 'Twig',
                        __DIR__ . '/../Resources/overrides/TwigBundle/Form/' => null
                    ]
                ]
            );
        }
    }
}
