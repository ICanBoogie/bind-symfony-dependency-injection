<?php

namespace Test\ICanBoogie\Binding\SymfonyDependencyInjection\Acme;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

use function array_keys;

/**
 * Records the classes of the services tagged with `test.tagged`, as a compiler pass sees them.
 */
final class TaggedClassCompilerPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        $classes = [];

        foreach (array_keys($container->findTaggedServiceIds('test.tagged')) as $id) {
            $classes[] = $container->getDefinition($id)->getClass();
        }

        $container->setParameter('tagged_classes', $classes);
    }
}
