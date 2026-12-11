<?php

declare(strict_types=1);

namespace Hsrcpay\Exception;

/**
 * The request never produced a usable HTTP response: DNS, socket, TLS, or a body that is not JSON.
 */
class ConnectionException extends HsrcpayException
{
}
