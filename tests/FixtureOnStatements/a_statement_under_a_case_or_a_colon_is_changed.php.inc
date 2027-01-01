<?php

switch ($a) {
    case f(1, 2):
        /** @var int $b */
        $b = f();
        break;
    default:
        /** @var int $c */
        $c = f();
}

if (f()):
    /** @var int $d */
    $d = f();
elseif ($a ? 1 : 2):
    /** @var int $e */
    $e = f();
else:
    /** @var int $h */
    $h = f();
endif;

foreach ($a as $b):
    /** @var int $i */
    $i = f();
endforeach;

for (;;):
    /** @var int $j */
    $j = f();
endfor;

while (f()):
    /** @var int $k */
    $k = f();
endwhile;
-----
<?php

switch ($a) {
    case f(1, 2):
        /** @var int */
        $b = f();
        break;
    default:
        /** @var int */
        $c = f();
}

if (f()):
    /** @var int */
    $d = f();
elseif ($a ? 1 : 2):
    /** @var int */
    $e = f();
else:
    /** @var int */
    $h = f();
endif;

foreach ($a as $b):
    /** @var int */
    $i = f();
endforeach;

for (;;):
    /** @var int */
    $j = f();
endfor;

while (f()):
    /** @var int */
    $k = f();
endwhile;
