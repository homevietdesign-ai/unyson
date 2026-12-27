# Release a new version

Sites that use Unyson **as a plugin** (2.8.4 or newer, WordPress 5.8 or newer) are updated from the latest [GitHub release](https://github.com/homevietdesign-ai/unyson/releases), in the usual **Plugins** and **Updates** pages.

1. Set the new version in `unyson.php`, `framework/manifest.php` and `readme.txt` (`Stable tag` and a new section at the top of the changelog), and merge it in `main`.
2. Wait for the tests to pass on `main`.
3. Create the tag `v{version}`, e.g. `v2.8.4`, on `main`: from **Releases > Draft a new release** on GitHub, or with git:

   ```bash
   git tag v2.8.4 origin/main && git push origin v2.8.4
   ```

The `Release` workflow checks that the versions match, then adds `unyson.zip` and `update.json` to the release. WordPress checks for updates about twice a day; press **Check again** in **Dashboard > Updates** to see it immediately.

## Good to know

* **Everything that is released is offered to all the sites**, and installed without asking where auto-updates are enabled. Only trusted people must have write access to the repository.
* **To undo a bad release**, publish a fixed one with a higher version. Deleting the release only stops the sites that were not updated yet.
* **Older versions** (up to 2.8.3) don't check GitHub. Upload `unyson.zip` once in **Plugins > Add New > Upload Plugin** and choose to replace the current version.
* **Extensions that are not part of the plugin** but were installed in `framework/extensions/` are kept by the automatic update, not by the manual upload. Keep yours in the theme, in `framework-customizations/extensions/`.
* **Embedded in a theme**, Unyson is updated only together with the theme, see [Embed Unyson in a theme](embed-in-theme.md).

## Update the Google fonts

The fonts of the typography options are in `framework/helpers/google-fonts.json`, see `.github/update-google-fonts.php` to update them. A theme can load its own list with the `fw_googleapis_webfonts_url` filter.
