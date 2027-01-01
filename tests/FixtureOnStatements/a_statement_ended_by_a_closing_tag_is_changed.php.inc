<?php

function g($x)
{
    /** @var int $x */
    return $x ?>
<?php /** @var int $y */ $y = 1 ?>
<?php /** @var int $z */ $z = 1;
}
-----
<?php

function g($x)
{
    /** @var int */
    return $x ?>
<?php /** @var int */ $y = 1 ?>
<?php /** @var int */ $z = 1;
}
