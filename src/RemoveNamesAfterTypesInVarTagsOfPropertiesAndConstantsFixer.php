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
 * Removes the name after the type in the @var tag of a property, a promoted parameter or a class
 * constant: `@var int $count` becomes `@var int`. PHPStan needs no name there, and ignores the whole
 * tag where the name is wrong or is on a constant.
 *
 * Keeps every name inside the type, such as a closure's parameters, and in the description. Leaves
 * alone a docblock with several @var tags of one spelling, a statement that declares several
 * properties or constants, and a docblock on anything else.
 *
 * Stands in for PHP-CS-Fixer's phpdoc_var_without_name, which also removes the names inside the type,
 * until that is fixed: see README.md.
 */
final readonly class RemoveNamesAfterTypesInVarTagsOfPropertiesAndConstantsFixer implements FixerInterface
{
    #[Override]
    public function getName(): string
    {
        return 'IanFlanagan/remove_names_after_types_in_var_tags_of_properties_and_constants';
    }

    #[Override]
    public function getDefinition(): FixerDefinitionInterface
    {
        return new FixerDefinition('The `@var` tag of a property or class constant has no name after its type.', [
            new CodeSample(
                <<<'PHP'
                    <?php

                    final class Order
                    {
                        /** @var Closure(int $price, int $quantity): int $total */
                        public Closure $total;
                    }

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
     * The priority of PHP-CS-Fixer's own phpdoc_var_without_name, which this replaces. Must run before
     * PhpdocAlignFixer. Must run after AlignMultilineCommentFixer, CommentToPhpdocFixer,
     * PhpdocIndentFixer, PhpdocScalarFixer, PhpdocToCommentFixer, PhpdocTypesFixer.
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
            if (Declaration::isOnePropertyOrConstant($tokens, $index)) {
                $tokens[$index] = new Token([T_DOC_COMMENT, VarTagNames::removedFrom($docblock->getContent())]);
            }
        }
    }
}
