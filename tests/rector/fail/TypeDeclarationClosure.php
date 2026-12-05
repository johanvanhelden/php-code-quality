<?php

declare(strict_types=1);

namespace Tests\Rector\Fail;

class TypeDeclarationClosure
{
    public function example(): int
    {
        $closure = function () {
            return 1;
        };

        return $closure();
    }
}
