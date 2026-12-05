<?php

declare(strict_types=1);

namespace Tests\Rector\Fail;

class FullyQualifiedName
{
    public function example(): \Tests\Rector\Pass\RectorCompliant
    {
        return new \Tests\Rector\Pass\RectorCompliant();
    }
}
