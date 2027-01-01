<?php

$a = /** @var int $x */ $x = 1;
f(/** @var int $x */ $x = 1);
$b = $c ? 1 : /** @var int $x */ $x = 1;
$d = f() ? g() : /** @var int $x */ $x = 1;
if ($c) /** @var int $x */ $x = 1;
