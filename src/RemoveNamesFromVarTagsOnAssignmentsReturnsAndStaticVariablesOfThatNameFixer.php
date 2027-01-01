<?php

declare(strict_types=1);

namespace IanFlanagan\PhpCsFixerRules\RemoveNamesFromVarTags;

use Override;
use PhpCsFixer\Fixer\FixerInterface;
use PhpCsFixer\FixerDefinition\CodeSample;
use PhpCsFixer\FixerDefinition\FixerDefinition;
use PhpCsFixer\FixerDefinition\FixerDefinitionInterface;
use PhpCsFixer\Tokenizer\Token;
use PhpCsFixer\Tokenizer\Tokens;
use SplFileInfo;

/**
 * Removes the name after the type in a @var tag on a statement where the name is that of the variable
 * the statement assigns, returns or declares static: `@var int $count` above `$count = ...;` becomes
 * `@var int`. PHPStan gives that variable the type either way.
 *
 * Keeps any other name, which gives the type to another variable, every name inside the type and in
 * the description, and the names in a docblock with several @var tags of one spelling.
 */
final readonly class RemoveNamesFromVarTagsOnAssignmentsReturnsAndStaticVariablesOfThatNameFixer implements FixerInterface
{
    #[Override]
    public function getName(): string
    {
        return 'IanFlanagan/remove_names_from_var_tags_on_assignments_returns_and_static_variables_of_that_name';
    }

    #[Override]
    public function getDefinition(): FixerDefinitionInterface
    {
        return new FixerDefinition('The `@var` tag on a statement has no name where it is the variable the statement assigns, returns or declares static.', [
            new CodeSample(
                <<<'PHP'
                    <?php

                    /** @var Closure(int $price, int $quantity): int $total */
                    $total = $totals->find('net');

                    PHP,
            ),
        ]);
    }

    #[Override]
    public function isRisky(): bool
    {
        return false;
    }

    /**
     * The priority of the fixer for properties, for the same reasons
     */
    #[Override]
    public function getPriority(): int
    {
        return 0;
    }

    #[Override]
    public function supports(SplFileInfo $file): bool
    {
        return true;
    }

    #[Override]
    public function isCandidate(Tokens $tokens): bool
    {
        return $tokens->isTokenKindFound(T_DOC_COMMENT);
    }

    #[Override]
    public function fix(SplFileInfo $file, Tokens $tokens): void
    {
        foreach ($tokens->findGivenKind(T_DOC_COMMENT) as $index => $docblock) {
            $variable = Statement::variable($tokens, $index);

            if ($variable !== null) {
                $tokens[$index] = new Token([T_DOC_COMMENT, VarTagNames::removedFromWhereAllName($docblock->getContent(), $variable)]);
            }
        }
    }
}
