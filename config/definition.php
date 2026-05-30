<?php

declare(strict_types=1);

use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;

return static function (DefinitionConfigurator $definition): void {
    $definition->rootNode()
        ->children()
            ->scalarNode('prefix')
                ->info('Optional prefix before the "tabs" and "tab" function names.')
                ->defaultValue('')
            ->end()
            ->scalarNode('template_path')
                ->info('Twig template path for rendering tabs.')
                ->cannotBeEmpty()
                ->defaultValue('@JmfTwigTabs/bootstrap/tabs.html.twig')
            ->end()
        ->end()
    ;
};
