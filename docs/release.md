# Release a new version

Sites that use Unyson **as a plugin** (2.8.4 or newer, WordPress 5.8 or newer) are updated from the latest [GitHub release](https://github.com/homevietdesign-ai/unyson/releases), in the usual **Plugins** and **Updates** pages.

1. Set the new version in `unyson.php`, `framework/manifest.php` and `readme.txt` (`Stable tag` and a new section at the top of the changelog), on a branch.
2. Review the changes since the previous release, see [below](#review-before-the-release). Fix what is severe before you continue.
3. Merge the branch in `main` and wait for the tests to pass on `main`.
4. Create the tag `v{version}`, e.g. `v2.8.4`, on `main`: from **Releases > Draft a new release** on GitHub, or with git:

   ```bash
   git tag v2.8.4 origin/main && git push origin v2.8.4
   ```

The `Release` workflow checks that the versions match, then adds `unyson.zip` and `update.json` to the release. WordPress checks for updates about twice a day; press **Check again** in **Dashboard > Updates** to see it immediately.

## Review before the release

The `release-reviewer` agent of [Claude Code](https://code.claude.com/docs/en/sub-agents) ([.claude/agents/release-reviewer.md](../.claude/agents/release-reviewer.md)) reads everything that changed since the previous tag and reports what could harm the sites. It follows [the review rules](review-rules.md); edit them to change what it looks for.

1. Commit everything, including the new version, and run `git fetch origin main --tags`. Merge `origin/main` in the branch if it is behind, so what is reviewed is what will be released.
2. Ask Claude Code, in the plugin directory:

   > Use the release-reviewer agent. Base: v2.8.4 (the previous release). Head: HEAD.

   Claude Code finds the agent only if it was started in the plugin directory. Otherwise ask for a new general-purpose agent that follows `.claude/agents/release-reviewer.md`, with the same base and head.

   Give it only the base and the head. Explaining the changes, or saying what was already checked, makes the review less independent.
3. Check with `git status` and `git log -1` that the agent left the files and the branch as they were.
4. If the report has a proven **Nặng** (severe) problem, don't release. Fix it, add a test, then run the agent again with the last reviewed commit as the base, to review the fix.
5. The other problems don't block the release. Decide for each to fix it now, later, or never; write the last ones in the accepted decisions of the review rules, so they are not reported again.
6. Put the conclusion and the problems that remain in the pull request. If one is a vulnerability, don't describe it there, because the repository is public: see [SECURITY.md](../SECURITY.md).

If more commits are added after the review, review them too. The agent can miss problems, so it doesn't replace the tests or trying the plugin on a site.

## Good to know

* **Everything that is released is offered to all the sites**, and installed without asking where auto-updates are enabled. Only trusted people must have write access to the repository.
* **To undo a bad release**, publish a fixed one with a higher version. Deleting the release only stops the sites that were not updated yet.
* **Older versions** (up to 2.8.3) don't check GitHub. Upload `unyson.zip` once in **Plugins > Add New > Upload Plugin** and choose to replace the current version.
* **Extensions that are not part of the plugin** but were installed in `framework/extensions/` are kept by the automatic update, not by the manual upload. Keep yours in the theme, in `framework-customizations/extensions/`.
* **Embedded in a theme**, Unyson is updated only together with the theme, see [Embed Unyson in a theme](embed-in-theme.md).
