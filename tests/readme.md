# Unyson tests

The tests run the plugin inside a real WordPress, with a database.

Every pull request runs them on several PHP and WordPress versions, see `.github/workflows/tests.yml`.

## Run them locally

You need PHP 7.4 or newer (with `mysqli`), Composer, git, bash and a MySQL or MariaDB server.

> **Warning:** each run drops the tables of the test database. Use a separate one, never the database of a real site.

From the plugin directory:

```bash
composer install --working-dir=tests

# Downloads WordPress 7.2 to /tmp/unyson-tests and creates the database "unyson_tests"
DB_USER=root DB_PASS=secret DB_HOST=127.0.0.1 tests/bin/install-wp.sh 7.2

tests/vendor/bin/phpunit -c tests/phpunit.xml
```

To use another WordPress version, pass it to the script and set the `WP_TESTS_DIR` it prints at the end.
Set `WP_MULTISITE=1` to test on a multisite.

Unyson must work both as a plugin and embedded in a theme, so run the tests in both modes.
`UNYSON_MODE=theme` copies `framework/` into a temporary theme and does not load the plugin:

```bash
UNYSON_MODE=theme tests/vendor/bin/phpunit -c tests/phpunit.xml
```

The JavaScript tests need only Node.js 22:

```bash
node --test tests/js/*.test.js
```

## What is covered

| File | Checks |
| --- | --- |
| `test-helpers.php` | `fw_collect_options()` |
| `test-option-type.php` | Registering an option type, default values |
| `test-wp-editor.php` | The `wp-editor` option type |
| `test-all-option-types.php` | Every registered option type renders without PHP warnings |
| `test-new-option-types.php` | Values of `link`, `unit`, `spacing`, `border`, `button-group`, `sortable-checkboxes`, `code-editor`, `numeric`, `media-gallery` |
| `js/numeric.test.js` | Typing and pasting in `numeric`, what it refuses; uses the same `data/numeric.json` as the PHP test |
| `test-new-shortcodes.php` | The html of the `fw_*` shortcodes |
| `test-shortcodes.php` | Every shortcode renders without PHP warnings |
| `test-options-storage.php` | Options of posts, terms and theme settings; who may save scripts |
| `test-embedding.php` | Paths, URLs and translations as a plugin and embedded in a theme |
| `test-plugin-update.php` | The update from GitHub; the extensions kept by an update |
| `test-page-builder.php` | A page saved with the builder is displayed; the response of its "Save" button, also when the database refuses the value; the post is updated only if its content was changed; the grid options; nested columns; the "Landing page" template |

New option types and shortcodes are picked up automatically. If one can't work without some parameter
(like `choices`), add it to `get_required_params()` in `test-all-option-types.php`.
