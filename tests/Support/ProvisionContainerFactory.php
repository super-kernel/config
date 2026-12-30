<?php

declare(strict_types=1);

namespace SuperKernel\Config\Tests\Support;

use InvalidArgumentException;
use ReflectionException;
use SuperKernel;
use SuperKernel\Contract\AnnotationCollectorInterface;
use SuperKernel\Di\Container;
use SuperKernel\Testing\TestContainer;

/**
 * Builds test containers and collectors that hold Config's Provision definer and resolver beside the given classes.
 */
final class ProvisionContainerFactory
{
    /**
     * @param list<class-string> $classes
     *
     * @throws ReflectionException      When a test declaration cannot be collected
     * @throws InvalidArgumentException When a declared Attribute cannot be restored
     */
    public static function create(array $classes = []): Container
    {
        return new Container(self::collector($classes));
    }

    /**
     * @param list<class-string> $classes
     *
     * @throws ReflectionException      When a test declaration cannot be collected
     * @throws InvalidArgumentException When a declared Attribute cannot be restored
     */
    public static function collector(array $classes = []): AnnotationCollectorInterface
    {
        return TestContainer::collector([
            SuperKernel\Config\Definer\ProvisionDefiner::class,
            SuperKernel\Config\Resolver\ProvisionResolver::class,
            ...$classes,
        ]);
    }
}
