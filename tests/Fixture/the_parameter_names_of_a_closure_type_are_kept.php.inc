<?php

class A
{
    /** @var Closure(int $price, int $quantity): int */
    public Closure $total;

    /** @var ?Closure(int $price, int $quantity): int */
    public ?Closure $nullable;

    /** @var callable(int $price, int $quantity): int */
    public $callable;

    /** @var array<string, Closure(int $price, int $quantity): int> */
    public array $generic;

    /** @var Closure(Closure(int $a, int $b): int $inner, int &$c, int ...$rest): (Closure(int $d): int) */
    public Closure $nested;

    /**
     * @var Closure(
     *     int $price,
     *     int $quantity,
     * ): int
     */
    public Closure $lines;
}
