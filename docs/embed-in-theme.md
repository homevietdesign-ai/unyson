# Embed Unyson in a theme

Unyson works in two ways, with the same features and the same saved data:

* **As a plugin**: install the `unyson` directory in `wp-content/plugins/`.
* **Embedded in a theme**: the theme ships a copy of the `framework/` directory. No plugin is needed.

## How to embed

1. Copy `framework/` into the theme:

   ```
   my-theme/
   ├── framework/                  <- copied from Unyson, don't edit
   ├── framework-customizations/   <- your options, shortcodes, extensions
   ├── functions.php
   └── style.css
   ```

2. Load it at the top of `functions.php`:

   ```php
   require_once get_template_directory() . '/framework/bootstrap.php';
   ```

   `fw()` and the other functions are available after the `after_setup_theme` action. Use the `fw_init` action to run code that needs them.

3. To have the Page Builder activated together with the theme, create `framework-customizations/theme/manifest.php`:

   ```php
   <?php if ( ! defined( 'FW' ) ) die( 'Forbidden' );

   $manifest = array(
   	'id'                   => 'my-theme', // don't change it later, the theme settings are saved under this id
   	'supported_extensions' => array(
   		'page-builder' => array(),
   	),
   );
   ```

   If the theme was already active when you added Unyson, activate Page Builder once from the **Unyson** menu.

The directory can have another name or be deeper in the theme. Change the path in `functions.php`.

## Good to know

* **Plugin and theme together:** if the plugin is active, it is used and the copy from the theme is ignored, even if the plugin is older. There is no conflict, but keep both on the same version.
* **Moving from one way to the other** keeps the post, taxonomy and theme settings options and the pages made with the builder, as long as the theme `id` is the same.
* **Update an embedded copy** by replacing the whole `framework/` directory. WordPress updates it only together with the theme.
* **Switching to a theme without Unyson** (and without the plugin) keeps the data, but its shortcodes are no longer rendered.
* **Translations** are loaded from `framework/languages/fw-{locale}.mo`. `wp-content/languages/themes/fw-{locale}.mo` has priority, use it for your own translations. The plugin uses `wp-content/languages/plugins/`.

## For Unyson developers

Don't assume where the framework is:

* Get paths and URLs with `fw_get_framework_directory()`, `fw_get_framework_directory_uri()` or the extension's `get_path()` and `get_uri()`. Don't use `plugins_url()` or `plugin_dir_path()` inside `framework/`.
* `unyson.php` and `uninstall.php` don't exist in a theme. Put there only what makes sense for a plugin.
* Run the tests in both modes, see `tests/readme.md`.
