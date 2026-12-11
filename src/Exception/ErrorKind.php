<?php

declare(strict_types=1);

namespace Hsrcpay\Exception;

/**
 * Stable category of an SDK failure. See `ErrorClassifier::classify()`.
 */
enum ErrorKind: string
{
    /** Arguments rejected on the client before any request was sent. */
    case Validation = 'validation';
    /** The API rejected the request as malformed or semantically invalid (400, 422 and other unlisted 4xx). */
    case InvalidRequest = 'invalid_request';
    /** Missing, invalid or expired API key (401). */
    case Authentication = 'authentication';
    /** The key is valid but not allowed to do this (403). */
    case Permission = 'permission';
    case NotFound = 'not_found';
    /** The resource state forbids the operation (409), for example deleting a customer with subscriptions. */
    case Conflict = 'conflict';
    case RateLimited = 'rate_limited';
    /** The API failed (5xx). */
    case Server = 'server';
    /** No usable response: DNS, socket, TLS or a body that is not JSON. */
    case Network = 'network';
    case Timeout = 'timeout';
    /** `validateResponses` is on and the reply does not match the SDK model. */
    case ResponseMismatch = 'response_mismatch';
    /** A webhook payload failed signature verification. */
    case WebhookSignature = 'webhook_signature';
    case Unknown = 'unknown';
}
