<?php

declare(strict_types=1);

namespace Hsrcpay\Exception;

/**
 * The request did not complete within the timeout.
 */
class TimeoutException extends ConnectionException
{
    public function __construct(public readonly float $timeout, ?\Throwable $previous = null)
    {
        parent::__construct(\sprintf('Request timed out after %ss', rtrim(rtrim(number_format($timeout, 3, '.', ''), '0'), '.')), 0, $previous);
    }
}
