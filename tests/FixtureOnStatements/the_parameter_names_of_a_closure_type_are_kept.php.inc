<?php

/** @var Closure(int $total, int $quantity): int $total */
$total = f();

/** @var Closure(int $price, int $quantity): int */
$price = f();
-----
<?php

/** @var Closure(int $total, int $quantity): int */
$total = f();

/** @var Closure(int $price, int $quantity): int */
$price = f();
