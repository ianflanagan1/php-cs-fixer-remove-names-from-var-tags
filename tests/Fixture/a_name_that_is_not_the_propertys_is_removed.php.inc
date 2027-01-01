<?php

class A
{
    /** @var positive-int $other */
    public int $count = 1;
}
-----
<?php

class A
{
    /** @var positive-int */
    public int $count = 1;
}
