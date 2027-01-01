<?php

function g(): mixed
{
    /** @var int $y */
    $x = f();

    /** @var int $X */
    $x = f();

    /** @var int $y */
    static $x;

    /**
     * @var array $x
     * @phpstan-var list<int> $y
     */
    $x = f();

    /**
     * @var array $x
     * @phpstan-var list<int>
     */
    $x = f();

    /** @var int $y */
    return $x;
}
