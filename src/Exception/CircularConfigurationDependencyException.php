<?php

declare(strict_types=1);

namespace SuperKernel\Config\Exception;

use RuntimeException;

/**
 * Raised when a configuration source needs, directly or indirectly, an item it is itself providing.
 */
final class CircularConfigurationDependencyException extends RuntimeException implements ConfigExceptionInterface
{
}
