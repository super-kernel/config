<?php

declare(strict_types=1);

namespace SuperKernel\Config\Exception;

use Psr\Container\NotFoundExceptionInterface;
use RuntimeException;

/**
 * Raised when a required configuration item is not available: the default of a source with several items and no
 * marked default, or an item that a consuming component's validating provider requires but nobody declares.
 */
final class ConfigurationNotFoundException extends RuntimeException implements ConfigExceptionInterface, NotFoundExceptionInterface
{
}
