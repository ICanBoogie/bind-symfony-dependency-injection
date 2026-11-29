<?php

namespace Test\ICanBoogie\Binding\SymfonyDependencyInjection\Acme;

/**
 * `final` and without an interface. It needs a property, an object without state can't be lazy.
 */
final class LazyService
{
    public string $state = 'initialized';
}
