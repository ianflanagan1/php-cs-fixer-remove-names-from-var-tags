# php-cs-fixer-remove-names-from-var-tags

Two PHP-CS-Fixer rules that remove the variable name after the type in a `@var` tag, where PHPStan doesn't need it. Both keep the names inside the type, such as those of a closure's parameters.

| Rule | For |
|---|---|
| `IanFlanagan/remove_names_after_types_in_var_tags_of_properties_and_constants` | Properties, promoted parameters and class constants |
| `IanFlanagan/remove_names_from_var_tags_on_assignments_returns_and_static_variables_of_that_name` | Statements |

## Installation

```sh
composer require --dev ianflanagan1/php-cs-fixer-remove-names-from-var-tags
```

Then register the fixers and turn on the rules you want in your `.php-cs-fixer.dist.php`:

```php
use IanFlanagan\PhpCsFixerRules\RemoveNamesFromVarTags\RemoveNamesAfterTypesInVarTagsOfPropertiesAndConstantsFixer;
use IanFlanagan\PhpCsFixerRules\RemoveNamesFromVarTags\RemoveNamesFromVarTagsOnAssignmentsReturnsAndStaticVariablesOfThatNameFixer;
use PhpCsFixer\Config;

return (new Config())
    ->registerCustomFixers([
        new RemoveNamesAfterTypesInVarTagsOfPropertiesAndConstantsFixer(),
        new RemoveNamesFromVarTagsOnAssignmentsReturnsAndStaticVariablesOfThatNameFixer(),
    ])
    ->setRules([
        'IanFlanagan/remove_names_after_types_in_var_tags_of_properties_and_constants' => true,
        'IanFlanagan/remove_names_from_var_tags_on_assignments_returns_and_static_variables_of_that_name' => true,
    ]);
```

Requires PHP 8.3+ and PHP-CS-Fixer 3.95+. Pint can't load custom fixers, so a project formatted with Pint runs PHP-CS-Fixer for these rules alongside it. To report the names without removing them, run `php-cs-fixer check`.

## On properties and constants

```diff
 final class Order
 {
-    /** @var int $count */
+    /** @var int */
     public int $count = 0;

-    /** @var Closure(int $price, int $quantity): int $total The sum of $price and $quantity */
+    /** @var Closure(int $price, int $quantity): int The sum of $price and $quantity */
     public Closure $total;
 }
```

It changes the `@var`, `@phpstan-var` and `@psalm-var` tags of a property, a promoted constructor parameter and a class constant, in a class, interface, trait or enum. The name is removed whether or not it is the right one: PHPStan ignores the whole tag, without a report, where the name is wrong or where it is on a constant.

It leaves alone:

- a docblock with several tags of one spelling, whose names say what each is for
- a statement that declares several properties or constants, such as `public int $a, $b;`, where the name says which one the type is for
- a tag PHPStan can't read, such as one with the name first (`@var $count int`), which PHPStan reports

## On statements

```diff
-/** @var list<int> $ids */
+/** @var list<int> */
 $ids = $repository->ids();
```

It changes the same tags above an assignment to one variable, by value or by reference, a `return` of one, and the declaration of one static variable. It removes the name only where it is that variable's, so PHPStan gives the same variable the same type afterwards. PHPStan doesn't check a type given this way: a declared return type is better where you can write one.

It leaves alone:

- a name of another variable: `/** @var int $y */` above `$x = f();` gives `$y` the type
- a docblock with several tags of one spelling, or where the tags don't all name that variable
- any other statement, such as `foreach`, destructuring, `$x['key'] = …` or `static $x, $y;`, most of which need the name
- a docblock inside an expression, or above the body of an `if` or loop without brackets

Both rules read the type with [phpstan/phpdoc-parser](https://github.com/phpstan/phpdoc-parser), PHPStan's own parser, so the type ends where PHPStan ends it.

To leave a file alone, exclude it from your config's finder: `->setFinder(Finder::create()->in(__DIR__)->notPath('path/to/File.php'))`.

## Why not `phpdoc_var_without_name`

PHP-CS-Fixer has its own rule for properties and constants, `phpdoc_var_without_name`. Use that rule or ours, not both: with both on, the names ours keeps are still removed.

In PHP-CS-Fixer 3.95.33, the built-in rule removes every variable name on the tag's first line, not only the property's own. That is reported in [#10326](https://github.com/PHP-CS-Fixer/PHP-CS-Fixer/issues/10326), with a fix proposed in [#10327](https://github.com/PHP-CS-Fixer/PHP-CS-Fixer/pull/10327). It:

1. strips the parameter names out of `Closure(...)` and `callable(...)` types: `@var Closure(int $price, int $quantity): int` becomes `@var Closure(int, int): int`. PHPStan and Psalm then reject a call that passes those arguments by name
2. deletes variable names mentioned in descriptions: `The sum of $price and $quantity` becomes `The sum of and`
3. corrupts the type when a variable name is followed on the same line by a longer one that starts with it: `Closure(int $foo, int $foobar): int` becomes `Closure(int, intbar): int`

It also:

- misses the name after a type of several lines
- misses a class constant that doesn't start with its visibility, and a file with only interfaces or enums

The rule for properties and constants is needed only while the built-in one works this way. The one for statements stays either way, since `phpdoc_var_without_name` leaves every statement alone. `test_the_built_in_fixer_still_removes_the_names_inside_a_type` runs the built-in rule, and fails once it keeps the names inside a type. Then run the fixtures in `tests/Fixture/` through the built-in rule: if the differences that remain don't matter to you, go back to it and delete ours from this package.

## Development

```sh
composer install
vendor/bin/phpunit
vendor/bin/phpstan analyse
vendor/bin/php-cs-fixer check --show-progress none --diff
vendor/bin/infection --with-uncovered --show-mutations=0
```

Each test in `tests/` runs every fixture through its fixer, those in `tests/Fixture/` for properties and constants and those in `tests/FixtureOnStatements/` for statements, then fixes the result again to check it's left unchanged. Each fixture is a `.php.inc` file holding code before the fixer, then a `-----` line and the code the fixer should produce; a fixture without a `-----` line holds code the fixer must leave unchanged. Infection needs a coverage driver such as pcov, and fails unless the tests kill every mutant.

## License

MIT
