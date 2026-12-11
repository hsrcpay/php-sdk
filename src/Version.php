<?php

declare(strict_types=1);

namespace Hsrcpay;

final class Version
{
    /** Version of this SDK, sent in the `User-Agent` header. Updated by release-please. */
    public const SDK_VERSION = '1.0.0'; // x-release-please-version

    private function __construct()
    {
    }
}
