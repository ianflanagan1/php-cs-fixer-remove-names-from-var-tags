<?php

class A
{
    /** @var int $count */
    public int $count = 1;

    /**
     * Counts them.
     *
     * @var list<string> $names
     */
    private array $names;

    /** @var int[] $suffixed */
    protected array $suffixed;

    /** @var (int|string) $bracketed */
    public int|string $bracketed;

    /** @var int	$tabbed */
    public int $tabbed;
}
-----
<?php

class A
{
    /** @var int */
    public int $count = 1;

    /**
     * Counts them.
     *
     * @var list<string>
     */
    private array $names;

    /** @var int[] */
    protected array $suffixed;

    /** @var (int|string) */
    public int|string $bracketed;

    /** @var int */
    public int $tabbed;
}
