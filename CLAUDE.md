# php-cs-fixer-remove-names-from-var-tags

Two PHP-CS-Fixer rules, published as one Composer package, that remove the variable name after the type in a `@var` tag, by the rules in README.md. They share `VarTagNames`, which finds where the type ends.

- `RemoveNamesAfterTypesInVarTagsOfPropertiesAndConstantsFixer` is for properties and class constants, with its fixtures in `tests/Fixture/`. It is a stand-in, to delete once PHP-CS-Fixer fixes `phpdoc_var_without_name`: README.md says when.
- `RemoveNamesFromVarTagsOnAssignmentsReturnsAndStaticVariablesOfThatNameFixer` is for statements, with its fixtures in `tests/FixtureOnStatements/`. PHP-CS-Fixer has no rule for these, so it stays.

## Checks

The project uses its own tools, not the PHP preset, because it supports PHP 8.3 to 8.5 (the CI matrix) and its fixtures break rules on purpose.

The git pre-commit hook, `.githooks/pre-commit`, which `task setup` turns on, runs `task pre-commit`. That task refuses to run while the working tree has unstaged changes or untracked files, so commit with `git add -A && git commit -m "…"`. No Claude Code hook checks this project.

Run each as `devbox run -- task <name>`:

| Task | Runs |
|---|---|
| `fix` | `vendor/bin/php-cs-fixer fix --show-progress none`, with `.php-cs-fixer.php` |
| `fix:check` | `vendor/bin/php-cs-fixer check --show-progress none --diff` |
| `lint` | Nothing: the project has no rules of its own yet |
| `analyze` | `vendor/bin/phpstan analyse --no-progress`, with `phpstan.neon` |
| `test:unit` | `vendor/bin/phpunit` |
| `test:mutation` | `vendor/bin/infection` with CI's flags, with `infection.json5`: fails unless every mutant is killed. pcov, its coverage driver, comes from `devbox.json` |
| `test:all` (alias `test`) | `test:unit`, then `test:mutation` |
| `pre-commit` | Refuses unless everything is staged, then `fix`, `lint`, `analyze`, `test:unit`, then `git add -A`; the hook and `task pool:land` run it |
| `check` | `fix:check`, `lint`, `analyze`, `test:all`; for CI |

Parallel agent sessions each work in a pool worktree (see `~/projects/go/pool-worktrees/README.md`), so a path to anything outside the repository must not be relative.

@~/projects/go/pool-worktrees/AGENT.md
