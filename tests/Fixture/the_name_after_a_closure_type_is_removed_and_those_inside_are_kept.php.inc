<?php

class A
{
    /** @var Closure(int $price, int $quantity): int $total */
    public Closure $total;

    /** @var Closure(int $price): int $price */
    public Closure $price;

    /** @var (Closure(int $price, int $quantity): int)|null $nullable */
    public ?Closure $nullable;

    /** @var Closure(Closure(int $a, int $b): int $inner): (Closure(int $c): int) $nested */
    public Closure $nested;

    /**
     * @var Closure(
     *     int $price,
     *     int $quantity,
     * ): int $lines
     */
    public Closure $lines;
}
-----
<?php

class A
{
    /** @var Closure(int $price, int $quantity): int */
    public Closure $total;

    /** @var Closure(int $price): int */
    public Closure $price;

    /** @var (Closure(int $price, int $quantity): int)|null */
    public ?Closure $nullable;

    /** @var Closure(Closure(int $a, int $b): int $inner): (Closure(int $c): int) */
    public Closure $nested;

    /**
     * @var Closure(
     *     int $price,
     *     int $quantity,
     * ): int
     */
    public Closure $lines;
}
