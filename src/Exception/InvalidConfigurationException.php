<?php

declare(strict_types=1);

namespace SuperKernel\Config\Exception;

use RuntimeException;

/**
 * Raised when a Configuration declaration is invalid; ConfigInterface cannot be created then.
 */
final class InvalidConfigurationException extends RuntimeException implements ConfigExceptionInterface
{
}
