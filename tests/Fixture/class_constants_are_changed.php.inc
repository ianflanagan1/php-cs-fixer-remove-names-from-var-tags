<?php

class A
{
    /** @var int $A */
    const A = [1, 2];

    /** @var int $B */
    final public const int B = 1;

    /** @var array<string, Closure(int $price, int $quantity): int> $C */
    private const array C = [];
}

interface I
{
    public function f(): void;

    /** @var int $A */
    const A = 1;
}

enum E: string
{
    case X = 'x';

    /** @var int $A */
    const A = 1;
}
-----
<?php

class A
{
    /** @var int */
    const A = [1, 2];

    /** @var int */
    final public const int B = 1;

    /** @var array<string, Closure(int $price, int $quantity): int> */
    private const array C = [];
}

interface I
{
    public function f(): void;

    /** @var int */
    const A = 1;
}

enum E: string
{
    case X = 'x';

    /** @var int */
    const A = 1;
}
