<?php

declare(strict_types=1);

namespace Hsrcpay\Exception;

/**
 * Base of every exception the SDK throws for a failed call. Catch it to handle all SDK failures at once, and use
 * `ErrorClassifier::classify()` to tell them apart.
 */
class HsrcpayException extends \RuntimeException
{
}
