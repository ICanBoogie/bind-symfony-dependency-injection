# bind-symfony-dependency-injection

[![Release](https://img.shields.io/packagist/v/icanboogie/bind-symfony-dependency-injection.svg)](https://packagist.org/packages/icanboogie/bind-symfony-dependency-injection)
[![Code Coverage](https://coveralls.io/repos/github/ICanBoogie/bind-symfony-dependency-injection/badge.svg?branch=7.0)](https://coveralls.io/r/ICanBoogie/bind-symfony-dependency-injection?branch=7.0)
[![Downloads](https://img.shields.io/packagist/dt/icanboogie/bind-symfony-dependency-injection.svg)](https://packagist.org/packages/icanboogie/bind-symfony-dependency-injection)

Together with [icanboogie/service][], this package binds [symfony/dependency-injection][] to
[ICanBoogie][] and allows the container to be used to provide services.





## Obtaining services

Services can be obtained using a service reference or the container.

The following example demonstrates how services can be obtain using references:

```php
<?php

use function ICanBoogie\Service\ref;

$reference = ref('a_callable_service');
$result = $reference(1, 2, 3);

$reference = ref('a_service');
$service = $reference->resolve();
$service->do_something();
```

The following example demonstrates how a service can be obtained using the container itself:

```php
<?php

/* @var $app \ICanBoogie\Application */
/* @var $container \Symfony\Component\DependencyInjection\Container */

$container = $app->container;
$service = $container->get('a_service');
$service->do_something();
```





### Obtaining services bound to the application

Usually, ICanBoogie's components add getters to `ICanBoogie\Application` instances through the
[prototype system][], which means you can access the initial request using `$app->initial_request`
or the session using `$app->session`. Services defined this way are automatically accessible through
the container as well, which means they can be used as references `ref('session')` or obtained
through the container `$app->container->get('session')`.





### Obtaining config parameters

All application config parameters are available as container parameters e.g.
`$app->container->getParameter('app.repository.cache`)`.

**Note:** To avoid clashes, all application parameters are prefixed with `app.`.





## Defining services

Services are defined using `services.yml` files in `config` folders. They are collected when it's
time to create the container, just like regular [configuration files][].

The tests included in this package showcase how `services.yml` files can be defined in `all/config`
and `default/config`. Components and modules can use this feature to register their own services and
make them available to the application automatically.

The files are loaded by config weight, like configuration fragments, so an application can override the services and
parameters of the packages it requires.





## About the container proxy

The service provider defined during [Application::boot][] is an instance of [ContainerProxy][],
which only builds the service container when a service needs to be resolved.

The following example demonstrates how the service provider and the service container can be obtained:

```php
<?php

use ICanBoogie\Service\ServiceProvider;

/* @var $proxy \ICanBoogie\Binding\SymfonyDependencyInjection\ContainerFactory */

$proxy = ServiceProvider::defined();
$container = $proxy->container;
```





## Lazy services

Services marked as `lazy: true` are proxied by Symfony's own dumper, using PHP's native lazy objects.
No additional package is required, and classes without interfaces and `final` classes can be lazy too.

```yaml
services:
  Psr\Log\LoggerInterface:
    class: Monolog\Logger
    lazy: true
```





## Configuring the container

The container is configured using `container` configuration fragments:

```php
<?php

// config/container.php

use ICanBoogie\Binding\SymfonyDependencyInjection\ConfigBuilder;
use ICanBoogie\Binding\SymfonyDependencyInjection\Extension\ApplicationExtension;

return fn(ConfigBuilder $config) => $config
    ->add_extension(ApplicationExtension::class)
    ->use_caching(true);
```





### Compiler passes

Compiler passes are added with `add_compiler_pass()`:

```php
<?php

// config/container.php

use ICanBoogie\Binding\SymfonyDependencyInjection\ConfigBuilder;

return fn(ConfigBuilder $config) => $config
    ->add_compiler_pass(MyCompilerPass::class);
```

They run during the compilation of the container, with Symfony's default type and priority: the extensions are loaded,
the classes of the definitions are resolved, and autoconfiguration is applied. Because of the latter,
`registerForAutoconfiguration()` has no effect in a compiler pass, call it from an extension instead.

Passes run in the order of the `container` configuration fragments: by config weight, then by dependency between the
packages, so the passes of an application run after those of the packages it requires. The order isn't guaranteed
between packages that depend on each other.



----------



## Continuous Integration

The project is continuously tested by [GitHub Actions](https://github.com/ICanBoogie/bind-symfony-dependency-injection/actions).

[![Tests](https://github.com/ICanBoogie/bind-symfony-dependency-injection/actions/workflows/test.yml/badge.svg?branch=7.0)](https://github.com/ICanBoogie/bind-symfony-dependency-injection/actions/workflows/test.yml)
[![Static Analysis](https://github.com/ICanBoogie/bind-symfony-dependency-injection/actions/workflows/static-analysis.yml/badge.svg?branch=7.0)](https://github.com/ICanBoogie/bind-symfony-dependency-injection/actions/workflows/static-analysis.yml)
[![Code Style](https://github.com/ICanBoogie/bind-symfony-dependency-injection/actions/workflows/code-style.yml/badge.svg?branch=7.0)](https://github.com/ICanBoogie/bind-symfony-dependency-injection/actions/workflows/code-style.yml)



## Code of Conduct

This project adheres to a [Contributor Code of Conduct](CODE_OF_CONDUCT.md). By participating in
this project and its community, you're expected to uphold this code.



## Contributing

See [CONTRIBUTING](CONTRIBUTING.md) for details.



[ContainerProxy]:               https://icanboogie.org/api/bind-symfony-dependency-injection/master/
[`USE_CACHING`]:                https://icanboogie.org/api/bind-symfony-dependency-injection/master/class-ICanBoogie.Binding.SymfonyDependencyInjection.ContainerConfig.html#USE_CACHING
[`EXTENSIONS`]:                 https://icanboogie.org/api/bind-symfony-dependency-injection/master/class-ICanBoogie.Binding.SymfonyDependencyInjection.ContainerConfig.html#EXTENSIONS
[documentation]:                https://icanboogie.org/api/service/master/

[ICanBoogie]:                   https://icanboogie.org
[prototype system]:             https://icanboogie.org/docs/4.0/prototypes
[Application::boot]:            https://icanboogie.org/docs/4.0/life-and-death#the-application-has-booted
[configuration files]:          https://icanboogie.org/docs/4.0/configuration

[icanboogie/service]:           https://github.com/ICanBoogie/Service/
[available on GitHub]:          https://github.com/ICanBoogie/bind-symfony-dependency-injection
[symfony/dependency-injection]: https://symfony.com/doc/current/components/dependency_injection.html
