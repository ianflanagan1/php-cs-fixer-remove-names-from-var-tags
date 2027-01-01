<?php

class A
{
    /** @var int $sum The sum of $price and $quantity */
    public int $sum;

    /** @var int The sum of $price and $quantity */
    public int $unnamed;
}
-----
<?php

class A
{
    /** @var int The sum of $price and $quantity */
    public int $sum;

    /** @var int The sum of $price and $quantity */
    public int $unnamed;
}
