<?php

/** @var int $x */
const X = 1;

/** @var int $x */
final class A
{
    /** @var int $x */
    use T;

    /** @var int $x */
    public static function f(int $a): void
    {
        /** @var int $x */
        static $x;

        /** @var int $x */
        STATIC $z;

        new class (/** @var int $x */ static fn (): int => 1) {
        };

        /** @var int $x */
        static::g("{$x}");

        if ($x) {
            /** @var int $x */
            static $y;
        }

        /** @var int $x */
        foreach ($a as $x) {
        }

        /** @var int $x */
        $x = 1;
    }

    /** @param int $x */
    public int $x;

    /** @var $x int */
    public int $y;
}

/** @var int $x */
abstract class B
{
}

/** @var int $x */
readonly class C
{
}

/** @var int $x */
