<?php

/** @var int $x */
foreach (f() as $x) {
}

/** @var int $x */
[$x] = f();

/** @var int $x */
$x->y = f();

/** @var int $x */
$x['y'] = f();

/** @var int $x */
$x ??= f();

/** @var int $x */
$x = f() or g();

/** @var int $x */
$x = f() and g();

/** @var int $x */
$x = f() xor g();

/** @var int $x */
echo $x;

/** @var int $x */
if ($x = f()) {
}

function h()
{
    /** @var int $x */
    static $x, $y;

    /** @var int $x */
    static fn ($x) => $x;

    /** @var int $x */
    return $x + 1;
}

/** @var int $x */
