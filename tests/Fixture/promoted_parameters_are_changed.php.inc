<?php

class A
{
    public function __construct(
        /** @var positive-int $a */
        public int $a,
        /** @var Closure(int $price, int $quantity): int $b */
        readonly Closure $b,
        /** @var positive-int $c */
        private readonly int $c,
    ) {
    }
}
-----
<?php

class A
{
    public function __construct(
        /** @var positive-int */
        public int $a,
        /** @var Closure(int $price, int $quantity): int */
        readonly Closure $b,
        /** @var positive-int */
        private readonly int $c,
    ) {
    }
}
