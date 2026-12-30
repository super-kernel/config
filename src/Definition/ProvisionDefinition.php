<?php

declare(strict_types=1);

namespace SuperKernel\Config\Definition;

use SuperKernel\Di\Contract\DefinitionInterface;

/**
 * Identifies a container entry created by one #[Provision] method of a factory class.
 *
 * Created by ProvisionDefiner and resolved by ProvisionResolver.
 *
 * @internal
 */
final readonly class ProvisionDefinition implements DefinitionInterface
{
    /**
     * @param non-empty-string $id
     * @param class-string     $factoryClass
     * @param non-empty-string $methodName
     */
    public function __construct(public string $id, public string $factoryClass, public string $methodName)
    {
    }

    public function identifier(): string
    {
        return $this->id;
    }
}
