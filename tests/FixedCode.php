<?php

declare(strict_types=1);

namespace IanFlanagan\PhpCsFixerRules\RemoveNamesFromVarTags\Tests;

use PhpCsFixer\Fixer\FixerInterface;
use PhpCsFixer\Tokenizer\Tokens;
use SplFileInfo;

final readonly class FixedCode
{
    private function __construct()
    {
    }

    /**
     * Fixes code as PHP-CS-Fixer's runner does, and fails if the result isn't valid PHP.
     */
    public static function of(FixerInterface $fixer, string $code): string
    {
        $file = new SplFileInfo(__FILE__);

        // Tokens caches each collection by its code, so a fixed one would be reused
        Tokens::clearCache();
        $tokens = Tokens::fromCode($code);
        if ($fixer->supports($file) && $fixer->isCandidate($tokens)) {
            $fixer->fix($file, $tokens);
        }
        $fixed = $tokens->generateCode();

        // Tokenizing parses the code, so this throws a ParseError if the fixer broke it
        Tokens::clearCache();
        Tokens::fromCode($fixed);

        return $fixed;
    }
}
