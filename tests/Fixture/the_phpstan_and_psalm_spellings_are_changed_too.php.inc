<?php

class A
{
    /**
     * @var int $count
     * @phpstan-var positive-int $count
     * @psalm-var positive-int $count
     */
    public int $count = 1;
}
-----
<?php

class A
{
    /**
     * @var int
     * @phpstan-var positive-int
     * @psalm-var positive-int
     */
    public int $count = 1;
}
