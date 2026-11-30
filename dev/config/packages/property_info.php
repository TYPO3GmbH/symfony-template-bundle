<?php declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Kernel;

return static function (ContainerConfigurator $container): void {
    // The option exists since Symfony 7.3; its default changes in 8.0
    if (Kernel::VERSION_ID >= 70300) {
        $container->extension('framework', [
            'property_info' => ['with_constructor_extractor' => true],
        ]);
    }
};
