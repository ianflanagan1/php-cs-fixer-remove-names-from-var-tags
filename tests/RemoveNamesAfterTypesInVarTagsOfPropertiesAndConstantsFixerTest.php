<?php

declare(strict_types=1);

namespace IanFlanagan\PhpCsFixerRules\RemoveNamesFromVarTags\Tests;

use IanFlanagan\PhpCsFixerRules\RemoveNamesFromVarTags\RemoveNamesAfterTypesInVarTagsOfPropertiesAndConstantsFixer;
use PhpCsFixer\Fixer\Phpdoc\PhpdocVarWithoutNameFixer;
use PhpCsFixer\Tokenizer\Tokens;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RequiresPhp;
use PHPUnit\Framework\TestCase;
use SplFileInfo;

/**
 * Runs every fixture in Fixture/, each named for the behaviour it shows. A fixture holds code
 * before the fixer, then a ----- line and the code the fixer should produce; one without a -----
 * line holds code the fixer must leave unchanged.
 */
final class RemoveNamesAfterTypesInVarTagsOfPropertiesAndConstantsFixerTest extends TestCase
{
    /**
     * @return iterable<string, array{string}>
     */
    public static function fixtures(): iterable
    {
        foreach (glob(__DIR__ . '/Fixture/*.php.inc') ?: [] as $fixture) {
            yield basename($fixture, '.php.inc') => [$fixture];
        }
    }

    #[DataProvider('fixtures')]
    public function test_the_fixer_turns_each_fixture_into_its_expected_code(string $fixture): void
    {
        $contents = (string) file_get_contents($fixture);
        $parts = explode("\n-----\n", $contents, 2);
        $input = count($parts) === 2
            ? $parts[0] . "\n"
            : $contents;
        $expected = $parts[1] ?? $contents;

        $this->assertSame($expected, FixedCode::of(new RemoveNamesAfterTypesInVarTagsOfPropertiesAndConstantsFixer(), $input), 'The fixer should turn the code before ----- into the code after it');
        $this->assertSame($expected, FixedCode::of(new RemoveNamesAfterTypesInVarTagsOfPropertiesAndConstantsFixer(), $expected), 'Fixing the result again should leave it unchanged');
    }

    #[RequiresPhp('>= 8.4.0')]
    public function test_a_property_with_hooks_or_a_narrower_setter_is_changed(): void
    {
        $code = <<<'PHP'
            <?php

            abstract class A
            {
                /** @var int $a */
                public int $a {
                    get => max(1, 2);
                }

                /** @var int $b */
                abstract public int $b { get; }

                /** @var int $c */
                private(set) int $c = 1;
            }

            PHP;
        $expected = str_replace([' $a */', ' $b */', ' $c */'], ' */', $code);

        $this->assertSame($expected, FixedCode::of(new RemoveNamesAfterTypesInVarTagsOfPropertiesAndConstantsFixer(), $code));
    }

    public function test_it_runs_when_the_built_in_fixer_it_replaces_would(): void
    {
        $this->assertSame((new PhpdocVarWithoutNameFixer())->getPriority(), (new RemoveNamesAfterTypesInVarTagsOfPropertiesAndConstantsFixer())->getPriority());
    }

    /**
     * Fails once PHP-CS-Fixer fixes its own rule, which is when to consider retiring this package
     */
    public function test_the_built_in_fixer_still_removes_the_names_inside_a_type(): void
    {
        Tokens::clearCache();
        $tokens = Tokens::fromCode('<?php class A { /** @var Closure(int $price, int $quantity): int */ public Closure $total; }');
        (new PhpdocVarWithoutNameFixer())->fix(new SplFileInfo(__FILE__), $tokens);

        $this->assertStringContainsString(
            '@var Closure(int, int): int',
            $tokens->generateCode(),
            'phpdoc_var_without_name no longer does what this package was made to avoid: see "Why not phpdoc_var_without_name" in README.md',
        );
    }

    public function test_only_a_file_with_a_docblock_is_a_candidate(): void
    {
        $fixer = new RemoveNamesAfterTypesInVarTagsOfPropertiesAndConstantsFixer();

        $this->assertTrue($fixer->isCandidate(Tokens::fromCode('<?php /** a */')));
        $this->assertFalse($fixer->isCandidate(Tokens::fromCode('<?php /* a */')));
    }

    public function test_the_fixers_code_samples_show_it_changing_code(): void
    {
        $fixer = new RemoveNamesAfterTypesInVarTagsOfPropertiesAndConstantsFixer();
        $codeSamples = $fixer->getDefinition()->getCodeSamples();
        $this->assertNotEmpty($codeSamples);

        foreach ($codeSamples as $codeSample) {
            $this->assertNotSame($codeSample->getCode(), FixedCode::of(new RemoveNamesAfterTypesInVarTagsOfPropertiesAndConstantsFixer(), $codeSample->getCode()));
        }
    }

    public function test_the_fixers_name_is_one_php_cs_fixer_accepts_for_a_custom_fixer(): void
    {
        $fixer = new RemoveNamesAfterTypesInVarTagsOfPropertiesAndConstantsFixer();

        // The pattern PHP-CS-Fixer's FixerNameValidator, which is internal, applies to custom fixers
        $this->assertMatchesRegularExpression('/^[A-Z][a-zA-Z0-9]*\/[a-z][a-z0-9_]*$/', $fixer->getName());
    }

    public function test_the_readme_allows_risky_rules_exactly_when_the_fixer_is_risky(): void
    {
        $fixer = new RemoveNamesAfterTypesInVarTagsOfPropertiesAndConstantsFixer();
        $readme = (string) file_get_contents(__DIR__ . '/../README.md');

        // PHP-CS-Fixer refuses to run a risky fixer unless the config allows risky rules
        $this->assertSame($fixer->isRisky(), str_contains($readme, '->setRiskyAllowed(true)'));
    }
}
