<?php

namespace Test\ICanBoogie\Binding\SymfonyDependencyInjection;

use ICanBoogie\Autoconfig\Autoconfig;
use ICanBoogie\ConfigProvider;
use ICanBoogie\ServiceProvider;
use ICanBoogie\Storage\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use Test\ICanBoogie\Binding\SymfonyDependencyInjection\Acme\LazyService;
use Test\ICanBoogie\Binding\SymfonyDependencyInjection\Acme\ServiceA;
use Test\ICanBoogie\Binding\SymfonyDependencyInjection\Acme\ServiceB;
use Test\ICanBoogie\Binding\SymfonyDependencyInjection\Acme\ServiceC;
use Test\ICanBoogie\Binding\SymfonyDependencyInjection\Acme\TaggedService;

use function ICanBoogie\app;

final class IntegrationTest extends TestCase
{
    /**
     * @param class-string $class
     */
    #[DataProvider('provideService')]
    public function testService(string $id, string $class): void
    {
        $actual = app()->service_for_id($id, $class);

        $this->assertInstanceOf($class, $actual);
    }

    /**
     * @return array<array{ string, class-string }>
     */
    public static function provideService(): array
    {
        return [

            [ 'service_a', ServiceA::class ],
            [ 'service_b', ServiceB::class ],
            [ 'service_c', ServiceC::class ],
            [ 'test.app.vars', Storage::class ],
            [ 'test.config_provider', ConfigProvider::class ],
            [ 'test.service_provider', ServiceProvider::class ],
            [ 'test.autoconfig', Autoconfig::class ],

        ];
    }

    public function test_compiler_pass_parameter(): void
    {
        $this->assertEquals(
            "Hello world!",
            app()->container->getParameter('compiler_pass_parameter')
        );
    }

    public function test_compiler_pass_sees_resolved_classes(): void
    {
        $actual = app()->container->getParameter('tagged_classes');

        $this->assertSame([ TaggedService::class ], $actual);
    }

    public function test_services_are_loaded_by_config_weight(): void
    {
        $actual = app()->container->getParameter('test.overridden_by_app');

        $this->assertSame('app', $actual);
    }

    public function test_final_service_can_be_lazy(): void
    {
        $actual = app()->service_for_class(LazyService::class);

        $this->assertTrue(new ReflectionClass($actual)->isUninitializedLazyObject($actual));
        $this->assertSame('initialized', $actual->state);
    }

    #[DataProvider("provide_app_config_parameter")]
    public function test_app_config_parameter(string $param, mixed $expected): void
    {
        $actual = app()->container->getParameter($param);

        $this->assertEquals($expected, $actual);
    }

    /** @phpstan-ignore-next-line */
    public static function provide_app_config_parameter(): array
    {
        return [
            [ "app.config.var", "var/" ],
            [ "app.config.var_cache", "var/cache/" ],
            [ "app.config.var_cache_configs", "var/cache/configs/" ],
            [ "app.config.var_files", "var/files/" ],
            [ "app.config.var_lib", "var/lib/" ],
            [ "app.config.var_tmp", "var/tmp/" ],
            [ "test.cache_dir", "var/cache/test/" ],
        ];
    }
}
