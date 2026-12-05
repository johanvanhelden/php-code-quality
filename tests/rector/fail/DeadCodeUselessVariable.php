<?php

declare(strict_types=1);

namespace Tests\Rector\Fail;

class DeadCodeUselessVariable
{
    public function example(): int
    {
        $value = 1;

        return $value;
    }
}
