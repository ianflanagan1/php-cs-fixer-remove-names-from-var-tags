<?php

declare(strict_types=1);

namespace IanFlanagan\PhpCsFixerRules\RemoveNamesFromVarTags;

use PhpCsFixer\Tokenizer\CT;
use PhpCsFixer\Tokenizer\Tokens;

/**
 * Says what a docblock documents, from the tokens after it
 */
final readonly class Declaration
{
    private const array MODIFIERS = [
        'abstract',
        'final',
        'private',
        'private(set)',
        'protected',
        'protected(set)',
        'public',
        'public(set)',
        'readonly',
        'static',
        'var',
    ];

    private function __construct()
    {
    }

    /**
     * Whether the docblock at $docblock is on a declaration of one property, promoted or not, or of
     * one class constant
     */
    public static function isOnePropertyOrConstant(Tokens $tokens, int $docblock): bool
    {
        $modifiers = [];
        $index = self::afterAttributes($tokens, $docblock);

        while ($index !== null && in_array(strtolower($tokens[$index]->getContent()), self::MODIFIERS, true)) {
            $modifiers[] = strtolower($tokens[$index]->getContent());
            $index = $tokens->getNextMeaningfulToken($index);
        }

        if ($index === null || $tokens[$index]->isGivenKind([T_FUNCTION, T_CLASS])) {
            return false;
        }

        if (!self::isInClassBody($tokens, $docblock)) {
            // A promoted parameter. static alone starts a static variable or a static call, and no
            // modifier at all anything else, such as a global constant.
            return array_diff($modifiers, ['static']) !== [];
        }

        return ($modifiers !== [] || $tokens[$index]->isGivenKind(T_CONST)) && self::declaresOne($tokens, $index);
    }

    /**
     * The index of the first token after the one at $index that isn't whitespace, a comment or an
     * attribute, or null where there is none
     */
    private static function afterAttributes(Tokens $tokens, int $index): ?int
    {
        $next = $tokens->getNextMeaningfulToken($index);

        while ($next !== null && $tokens[$next]->isGivenKind(T_ATTRIBUTE)) {
            $next = $tokens->getNextMeaningfulToken($tokens->findBlockEnd(Tokens::BLOCK_TYPE_ATTRIBUTE, $next));
        }

        return $next;
    }

    /**
     * Whether the innermost brackets around the token at $index are the braces of a class, interface,
     * trait or enum
     */
    public static function isInClassBody(Tokens $tokens, int $index): bool
    {
        do {
            $index = $tokens->getPrevMeaningfulToken($index);

            if ($index === null) {
                return false;
            }

            $block = Tokens::detectBlockType($tokens[$index]);

            if ($block !== null && !$block['isStart']) {
                $index = $tokens->findBlockStart($block['type'], $index);
            }
        } while ($block === null || !$block['isStart']);

        if (!$tokens[$index]->equals('{')) {
            return false;
        }

        // Back over what the braces belong to, to its class keyword or to the end of the code before it
        do {
            $index = $tokens->getPrevMeaningfulToken($index);

            if ($index !== null && $tokens[$index]->equals(')')) {
                $index = $tokens->findBlockStart(Tokens::BLOCK_TYPE_PARENTHESIS_BRACE, $index);
            }

            if ($index !== null && $tokens[$index]->isGivenKind([T_CLASS, T_INTERFACE, T_TRAIT, T_ENUM])) {
                return true;
            }
        } while ($index !== null && !$tokens[$index]->equalsAny(['{', '}']));

        return false;
    }

    /**
     * Whether the declaration in a class body whose type or name is at $index has no comma outside
     * brackets, which would start a second property or constant
     */
    private static function declaresOne(Tokens $tokens, int $index): bool
    {
        while (!$tokens[$index]->equals(';') && !$tokens[$index]->isGivenKind(CT::T_PROPERTY_HOOK_BRACE_OPEN)) {
            if ($tokens[$index]->equals(',')) {
                return false;
            }

            $block = Tokens::detectBlockType($tokens[$index]);
            $index = $block === null ? $index + 1 : $tokens->findBlockEnd($block['type'], $index) + 1;
        }

        return true;
    }
}
