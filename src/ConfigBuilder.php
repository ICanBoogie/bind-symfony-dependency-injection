<?php

namespace ICanBoogie\Binding\SymfonyDependencyInjection;

use ICanBoogie\Config\Builder;
use InvalidArgumentException;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;

use function is_subclass_of;

/**
 * Builds a {@see Config}.
 *
 * @implements Builder<Config>
 */
final class ConfigBuilder implements Builder
{
    public static function get_fragment_filename(): string
    {
        return 'container';
    }

    public function build(): Config
    {
        return new Config(
            $this->compiler_passes,
            $this->extensions,
            $this->use_caching,
        );
    }

    /**
     * @var class-string<CompilerPassInterface>[] $compiler_passes
     */
    private array $compiler_passes = [];

    /**
     * @param class-string<CompilerPassInterface> $compiler_pass_class
     */
    public function add_compiler_pass(string $compiler_pass_class): self
    {
        if (!is_subclass_of($compiler_pass_class, CompilerPassInterface::class)) {
            throw new InvalidArgumentException("Compiler pass must implement " . CompilerPassInterface::class);
        }

        $this->compiler_passes[] = $compiler_pass_class;

        return $this;
    }

    /**
     * @var class-string<ExtensionInterface>[]
     */
    private array $extensions = [];

    /**
     * @param class-string<ExtensionInterface> $extension_class
     */
    public function add_extension(string $extension_class): self
    {
        if (!is_subclass_of($extension_class, ExtensionInterface::class)) {
            throw new InvalidArgumentException("Extension must implement " . ExtensionInterface::class);
        }

        $this->extensions[] = $extension_class;

        return $this;
    }

    private bool $use_caching = false;

    public function use_caching(bool $use): self
    {
        $this->use_caching = $use;

        return $this;
    }

    #[\Deprecated("use use_caching()", since: '7.0')]
    public function enable_caching(): self
    {
        $this->use_caching = true;

        return $this;
    }

    #[\Deprecated("use use_caching()", since: '7.0')]
    public function disable_caching(): self
    {
        $this->use_caching = false;

        return $this;
    }
}
