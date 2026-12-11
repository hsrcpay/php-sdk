<?php

declare(strict_types=1);

namespace Hsrcpay\Exception;

/**
 * The webhook signature does not match the payload and secret.
 */
class WebhookSignatureException extends HsrcpayException
{
}
