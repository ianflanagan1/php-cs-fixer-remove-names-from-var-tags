<?php

class A
{
    /** @var int $a */
    public static $a = [1, 2];

    /** @var int $b */
    static public $b = [[1, 2], 3];

    /** @var int $c */
    static $c;

    /** @var int $d */
    var $d;

    /** @var int $e */
    readonly int $e;

    /** @var int $f */
    #[B, C(1, 2)]
    #[D]
    // A comment
    PUBLIC int $f;

    public function g(): object
    {
        return new class (1) extends B {
            /** @var int $h */
            static $h;
        };
    }
}

trait T
{
    /** @var int $a */
    static ?int $a;
}
-----
<?php

class A
{
    /** @var int */
    public static $a = [1, 2];

    /** @var int */
    static public $b = [[1, 2], 3];

    /** @var int */
    static $c;

    /** @var int */
    var $d;

    /** @var int */
    readonly int $e;

    /** @var int */
    #[B, C(1, 2)]
    #[D]
    // A comment
    PUBLIC int $f;

    public function g(): object
    {
        return new class (1) extends B {
            /** @var int */
            static $h;
        };
    }
}

trait T
{
    /** @var int */
    static ?int $a;
}
