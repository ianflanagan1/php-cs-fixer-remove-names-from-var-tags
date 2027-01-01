<?php

declare(strict_types=1);

use IanFlanagan\PhpCsFixerRules\RemoveNamesFromVarTags\RemoveNamesAfterTypesInVarTagsOfPropertiesAndConstantsFixer;
use IanFlanagan\PhpCsFixerRules\RemoveNamesFromVarTags\RemoveNamesFromVarTagsOnAssignmentsReturnsAndStaticVariablesOfThatNameFixer;
use PhpCsFixer\Config;
use PhpCsFixer\Finder;
use PhpCsFixer\Runner\Parallel\ParallelConfigFactory;

return (new Config())
    ->setParallelConfig(ParallelConfigFactory::detect())
    // declare_strict_types and the rules that rewrite calls count as risky.
    ->setRiskyAllowed(true)
    ->setFinder(Finder::create()->in(__DIR__)->notPath('tests/data'))
    ->registerCustomFixers([
        new RemoveNamesAfterTypesInVarTagsOfPropertiesAndConstantsFixer(),
        new RemoveNamesFromVarTagsOnAssignmentsReturnsAndStaticVariablesOfThatNameFixer(),
    ])
    ->setRules([
        '@PSR12' => true,
        'IanFlanagan/remove_names_after_types_in_var_tags_of_properties_and_constants' => true,
        'IanFlanagan/remove_names_from_var_tags_on_assignments_returns_and_static_variables_of_that_name' => true,
        'declare_strict_types' => true,
        'fully_qualified_strict_types' => ['import_symbols' => true],
        'get_class_to_class_keyword' => true,
        'global_namespace_import' => [
            'import_classes' => true,
            'import_constants' => false,
            'import_functions' => false,
        ],
        'modernize_types_casting' => true,
        'no_unused_imports' => true,
        'nullable_type_declaration_for_default_null_value' => true,
        'ordered_imports' => [
            'sort_algorithm' => 'alpha',
            'imports_order' => ['const', 'class', 'function'],
        ],
        'protected_to_private' => true,
        'single_quote' => true,
    ]);
