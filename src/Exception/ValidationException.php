<?php

declare(strict_types=1);

namespace Hsrcpay\Exception;

/**
 * Thrown before any request is sent when the arguments violate the API contract.
 */
class ValidationException extends HsrcpayException
{
    /**
     * @param list<string> $issues one `path: message` entry per problem
     */
    public function __construct(string $label, public readonly array $issues)
    {
        parent::__construct(\sprintf('Invalid %s: %s', $label, implode('; ', $issues)));
    }
}
