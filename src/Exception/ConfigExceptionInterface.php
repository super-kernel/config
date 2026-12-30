<?php

declare(strict_types=1);

namespace SuperKernel\Config\Exception;

use Psr\Container\ContainerExceptionInterface;

/**
 * Marks every exception of the configuration registry; each is a PSR-11 container exception.
 */
interface ConfigExceptionInterface extends ContainerExceptionInterface
{
}
