<?php

declare(strict_types=1);

namespace IanFlanagan\PhpCsFixerRules\RemoveNamesFromVarTags;

use PhpCsFixer\Tokenizer\Tokens;

/**
 * Says which variable a docblock on a statement is for, from the tokens around it
 */
final readonly class Statement
{
    private const array ENDS = [';', [T_CLOSE_TAG]];

    private function __construct()
    {
    }

    /**
     * The variable, with its `$`, that the statement under the docblock at $docblock assigns, returns or
     * declares static, and so the one PHPStan gives the type of a @var tag without a name. Null where
     * the docblock is on anything else, or the statement declares several.
     */
    public static function variable(Tokens $tokens, int $docblock): ?string
    {
        $first = $tokens->getNextMeaningfulToken($docblock);

        if ($first === null || !self::isAtStart($tokens, $docblock)) {
            return null;
        }

        $isAssignment = $tokens[$first]->isGivenKind(T_VARIABLE);
        $variable = $isAssignment ? $first : $tokens->getNextMeaningfulToken($first);

        $isFor = $variable !== null && $tokens[$variable]->isGivenKind(T_VARIABLE) && match (true) {
            $isAssignment => self::nextIs($tokens, $variable, ['=']) && self::isOne($tokens, $variable),
            $tokens[$first]->isGivenKind(T_RETURN) => self::nextIs($tokens, $variable, self::ENDS),
            $tokens[$first]->isGivenKind(T_STATIC) => self::isOne($tokens, $variable) && !Declaration::isInClassBody($tokens, $docblock),
            default => false,
        };

        return $isFor ? $tokens[$variable]->getContent() : null;
    }

    /**
     * Whether the code after the token at $index is a statement's start, rather than part of an
     * expression or the body of an if or loop without brackets
     */
    private static function isAtStart(Tokens $tokens, int $index): bool
    {
        $before = $tokens->getPrevMeaningfulToken($index);

        if ($before === null || !$tokens[$before]->equals(':')) {
            return $before !== null && ($tokens[$before]->equalsAny([';', '{', '}']) || $tokens[$before]->isGivenKind(T_OPEN_TAG));
        }

        // The colon of a case or of a block such as if (...): rather than that of a ternary
        do {
            $before = $tokens->getPrevMeaningfulToken($before);

            if ($before !== null && $tokens[$before]->equals(')')) {
                $before = $tokens->findBlockStart(Tokens::BLOCK_TYPE_PARENTHESIS_BRACE, $before);
            }

            if ($before === null || $tokens[$before]->equals('?')) {
                return false;
            }
        } while (!$tokens[$before]->isGivenKind([T_CASE, T_DEFAULT, T_IF, T_ELSEIF, T_ELSE, T_FOREACH, T_FOR, T_WHILE]));

        return true;
    }

    /**
     * Whether the statement has, from $index to its end and outside brackets, no comma, which would
     * start a second static variable, and no `and`, `or` or `xor`, which would make the assignment
     * only a part of it
     */
    private static function isOne(Tokens $tokens, int $index): bool
    {
        while (!$tokens[$index]->equalsAny(self::ENDS)) {
            if ($tokens[$index]->equals(',') || $tokens[$index]->isGivenKind([T_LOGICAL_AND, T_LOGICAL_OR, T_LOGICAL_XOR])) {
                return false;
            }

            $block = Tokens::detectBlockType($tokens[$index]);
            $index = $block === null ? $index + 1 : $tokens->findBlockEnd($block['type'], $index) + 1;
        }

        return true;
    }

    /**
     * @param list<string|array{int}> $kinds
     */
    private static function nextIs(Tokens $tokens, int $index, array $kinds): bool
    {
        $next = $tokens->getNextMeaningfulToken($index);

        return $next !== null && $tokens[$next]->equalsAny($kinds);
    }
}
