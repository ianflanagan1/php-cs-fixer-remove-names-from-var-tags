<?php

declare(strict_types=1);

namespace IanFlanagan\PhpCsFixerRules\RemoveNamesFromVarTags;

use LogicException;
use PHPStan\PhpDocParser\Ast\Attribute;
use PHPStan\PhpDocParser\Ast\Node;
use PHPStan\PhpDocParser\Ast\PhpDoc\VarTagValueNode;
use PHPStan\PhpDocParser\Lexer\Lexer;
use PHPStan\PhpDocParser\Parser\ConstExprParser;
use PHPStan\PhpDocParser\Parser\PhpDocParser;
use PHPStan\PhpDocParser\Parser\TokenIterator;
use PHPStan\PhpDocParser\Parser\TypeParser;
use PHPStan\PhpDocParser\ParserConfig;

/**
 * Finds the names after the types in a docblock's @var tags with PHPStan's own PHPDoc parser, so that
 * a type ends exactly where PHPStan ends it.
 */
final readonly class VarTagNames
{
    private const array TAGS = ['@var', '@phpstan-var', '@psalm-var'];

    private function __construct()
    {
    }

    /**
     * The docblock without the name after the type of each @var tag. Where it has several tags of one
     * spelling, they keep their names, which say what each is for.
     */
    public static function removedFrom(string $docblock): string
    {
        $tokens = self::lexer()->tokenize($docblock);

        foreach (self::values($tokens) as $values) {
            if (count($values) === 1) {
                $tokens = self::withoutName($tokens, $values[0]);
            }
        }

        return implode('', array_column($tokens, Lexer::VALUE_OFFSET));
    }

    /**
     * The docblock without the name after the type of each @var tag, where every one names $variable and
     * no two have one spelling. Otherwise the docblock as it is, since a tag left with another name or
     * none would change which variable PHPStan gives each type.
     *
     * @param string $variable with its `$`
     */
    public static function removedFromWhereAllName(string $docblock, string $variable): string
    {
        foreach (self::values(self::lexer()->tokenize($docblock)) as $values) {
            if (count($values) > 1 || $values[0]->variableName !== $variable) {
                return $docblock;
            }
        }

        return self::removedFrom($docblock);
    }

    /**
     * The values of the @var tags PHPStan can read, by spelling
     *
     * @param list<array{string, int, int}> $tokens
     * @return list<non-empty-list<VarTagValueNode>>
     */
    private static function values(array $tokens): array
    {
        $config = self::config();
        $constExprParser = new ConstExprParser($config);
        $parser = new PhpDocParser($config, new TypeParser($config, $constExprParser), $constExprParser);
        $phpDoc = $parser->parse(new TokenIterator($tokens));
        $valuesBySpelling = [];

        foreach (self::TAGS as $name) {
            $values = array_values($phpDoc->getVarTagValues($name));

            if ($values !== []) {
                $valuesBySpelling[] = $values;
            }
        }

        return $valuesBySpelling;
    }

    /**
     * @param array<int, array{string, int, int}> $tokens with the keys the parser counted them by
     * @return array<int, array{string, int, int}>
     */
    private static function withoutName(array $tokens, VarTagValueNode $value): array
    {
        if ($value->variableName !== '') {
            $typeEnd = self::endIndex($value->type);
            // The space before the name, then the name
            unset($tokens[$typeEnd + 1], $tokens[$typeEnd + 2]);
        }

        return $tokens;
    }

    private static function lexer(): Lexer
    {
        return new Lexer(self::config());
    }

    private static function config(): ParserConfig
    {
        return new ParserConfig(['indexes' => true]);
    }

    /**
     * The index of the last of the docblock's tokens that the node is made of
     */
    private static function endIndex(Node $node): int
    {
        $index = $node->getAttribute(Attribute::END_INDEX);

        return is_int($index) ? $index : throw new LogicException('The PHPDoc parser gave a type no end, though its config asks for one.');
    }
}
