<?php

declare(strict_types=1);

namespace SuperKernel\Config\Exception;

use RuntimeException;

/**
 * Raised when a declared configuration source or item cannot be created or has the wrong type.
 */
final class ConfigurationLoadingException extends RuntimeException implements ConfigExceptionInterface
{
}
