<?php

declare(strict_types=1);

namespace Hsrcpay\Http;

/**
 * Waits between retries. The default blocks the process; tests replace it to run without delay.
 */
interface Sleeper
{
    public function sleep(float $seconds): void;
}
