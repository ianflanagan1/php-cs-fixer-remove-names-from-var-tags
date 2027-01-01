<?php

declare(strict_types=1);

namespace IanFlanagan\PhpCsFixerRules\RemoveNamesFromVarTags\Tests;

use IanFlanagan\PhpCsFixerRules\RemoveNamesFromVarTags\RemoveNamesAfterTypesInVarTagsOfPropertiesAndConstantsFixer;
use IanFlanagan\PhpCsFixerRules\RemoveNamesFromVarTags\RemoveNamesFromVarTagsOnAssignmentsReturnsAndStaticVariablesOfThatNameFixer;
use PhpCsFixer\Tokenizer\Tokens;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Runs every fixture in FixtureOnStatements/, each named for the behaviour it shows. A fixture holds code
 * before the fixer, then a ----- line and the code the fixer should produce; one without a -----
 * line holds code the fixer must leave unchanged.
 */
final class RemoveNamesFromVarTagsOnAssignmentsReturnsAndStaticVariablesOfThatNameFixerTest extends TestCase
{
    /**
     * @return iterable<string, array{string}>
     */
    public static function fixtures(): iterable
    {
        foreach (glob(__DIR__ . '/FixtureOnStatements/*.php.inc') ?: [] as $fixture) {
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

        $this->assertSame($expected, FixedCode::of(new RemoveNamesFromVarTagsOnAssignmentsReturnsAndStaticVariablesOfThatNameFixer(), $input), 'The fixer should turn the code before ----- into the code after it');
        $this->assertSame($expected, FixedCode::of(new RemoveNamesFromVarTagsOnAssignmentsReturnsAndStaticVariablesOfThatNameFixer(), $expected), 'Fixing the result again should leave it unchanged');
    }

    public function test_it_runs_when_the_fixer_for_properties_does(): void
    {
        $this->assertSame((new RemoveNamesAfterTypesInVarTagsOfPropertiesAndConstantsFixer())->getPriority(), (new RemoveNamesFromVarTagsOnAssignmentsReturnsAndStaticVariablesOfThatNameFixer())->getPriority());
    }

    public function test_only_a_file_with_a_docblock_is_a_candidate(): void
    {
        $fixer = new RemoveNamesFromVarTagsOnAssignmentsReturnsAndStaticVariablesOfThatNameFixer();

        $this->assertTrue($fixer->isCandidate(Tokens::fromCode('<?php /** a */')));
        $this->assertFalse($fixer->isCandidate(Tokens::fromCode('<?php /* a */')));
    }

    public function test_the_fixers_code_samples_show_it_changing_code(): void
    {
        $fixer = new RemoveNamesFromVarTagsOnAssignmentsReturnsAndStaticVariablesOfThatNameFixer();
        $codeSamples = $fixer->getDefinition()->getCodeSamples();
        $this->assertNotEmpty($codeSamples);

        foreach ($codeSamples as $codeSample) {
            $this->assertNotSame($codeSample->getCode(), FixedCode::of(new RemoveNamesFromVarTagsOnAssignmentsReturnsAndStaticVariablesOfThatNameFixer(), $codeSample->getCode()));
        }
    }

    public function test_the_fixers_name_is_one_php_cs_fixer_accepts_for_a_custom_fixer(): void
    {
        $fixer = new RemoveNamesFromVarTagsOnAssignmentsReturnsAndStaticVariablesOfThatNameFixer();

        // The pattern PHP-CS-Fixer's FixerNameValidator, which is internal, applies to custom fixers
        $this->assertMatchesRegularExpression('/^[A-Z][a-zA-Z0-9]*\/[a-z][a-z0-9_]*$/', $fixer->getName());
    }

    public function test_the_readme_allows_risky_rules_exactly_when_the_fixer_is_risky(): void
    {
        $fixer = new RemoveNamesFromVarTagsOnAssignmentsReturnsAndStaticVariablesOfThatNameFixer();
        $readme = (string) file_get_contents(__DIR__ . '/../README.md');

        // PHP-CS-Fixer refuses to run a risky fixer unless the config allows risky rules
        $this->assertSame($fixer->isRisky(), str_contains($readme, '->setRiskyAllowed(true)'));
    }
}
