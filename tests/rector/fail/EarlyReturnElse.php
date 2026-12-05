<?php

declare(strict_types=1);

namespace Tests\Rector\Fail;

class EarlyReturnElse
{
    public function example(bool $flag): int
    {
        if ($flag) {
            return 1;
        } else {
            return 2;
        }
    }
}
