<?php

declare(strict_types=1);

namespace Hsrcpay\Exception;

/**
 * Thrown when `validateResponses` is on and the API reply does not match the SDK model.
 */
class ResponseValidationException extends HsrcpayException
{
    /**
     * @param list<string> $issues one `path: message` entry per mismatch
     */
    public function __construct(string $label, public readonly array $issues)
    {
        parent::__construct(\sprintf('Unexpected %s from the API: %s', $label, implode('; ', $issues)));
    }
}
