<?php

/** @var int $top */
$top = f();

function g(array $rows): mixed
{
    /** @var list<int> $ids */
    $ids = f();

    /** @var list<int> $ref */
    $ref = & $rows;

    /** @var int $cache */
    static $cache = [1, 2];

    /** @var int $bare */
    STATIC $bare;

    if ($ids) {
    }
    /** @var int $afterBlock */
    $afterBlock = f(1, 2)['and'];

    // A comment
    /** @var int $commented Counts $rows */
    // Another
    $commented = f();

    /**
     * @var array $both
     * @phpstan-var list<int> $both
     */
    $both = f();

    /** @var list<int> $ids */
    return $ids;
}
-----
<?php

/** @var int */
$top = f();

function g(array $rows): mixed
{
    /** @var list<int> */
    $ids = f();

    /** @var list<int> */
    $ref = & $rows;

    /** @var int */
    static $cache = [1, 2];

    /** @var int */
    STATIC $bare;

    if ($ids) {
    }
    /** @var int */
    $afterBlock = f(1, 2)['and'];

    // A comment
    /** @var int Counts $rows */
    // Another
    $commented = f();

    /**
     * @var array
     * @phpstan-var list<int>
     */
    $both = f();

    /** @var list<int> */
    return $ids;
}
