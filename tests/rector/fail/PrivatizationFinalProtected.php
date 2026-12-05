<?php

declare(strict_types=1);

namespace Tests\Rector\Fail;

final class PrivatizationFinalProtected
{
    public function example(): int
    {
        return $this->value();
    }

    protected function value(): int
    {
        return 1;
    }
}
