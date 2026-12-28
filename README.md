# Unyson Framework [ ![Download](.github/img/download-stable-version.svg) ](https://github.com/homevietdesign-ai/unyson/releases/latest)

[Unyson](http://unyson.io/) is a framework for [WordPress](http://wordpress.org/) that facilitates the development of a theme.

This framework was created from the ground up by the team behind [ThemeFuse](http://themefuse.com/) from the desire to empower developers to build outstanding WordPress themes fast and easy.

This repository is a fork maintained by [homevietdesign-ai](https://github.com/homevietdesign-ai/unyson). It has its own releases, documentation and issues. The original plugin is on [wordpress.org](https://wordpress.org/plugins/unyson/) and in the [ThemeFuse repository](https://github.com/ThemeFuse/Unyson).

## Table of contents

* [Installation](#installation).
* [Documentation](#documentation).
* [Extensions](#extensions).
* [Contributing](#contributing).
* [Bug reports](#bug-reports).
* [Copyright and license](#copyright-and-license).

## Installation

1. Download `unyson.zip` from the [latest release](https://github.com/homevietdesign-ai/unyson/releases/latest). The plugin from wordpress.org is the original one, made by ThemeFuse.
2. Upload it in the WordPress dashboard **Plugins > Add New > Upload Plugin** menu.
3. **Activate** the plugin.
4. Configure the plugin by going to the **Unyson menu**.

New versions are offered in the WordPress **Updates** page, see [Release a new version](docs/release.md).

Themes can use the layout of Unyson instead of a css framework: see [Theme layout](docs/layout.md).

Unyson can also be embedded in a theme, without installing the plugin: see [Embed Unyson in a theme](docs/embed-in-theme.md).

## Documentation

What is specific to this fork:

* [Shortcodes and option types](docs/shortcodes-and-option-types.md)
* [Theme layout](docs/layout.md)
* [Embed Unyson in a theme](docs/embed-in-theme.md)
* [Release a new version](docs/release.md)
* [Review rules](docs/review-rules.md) (in Vietnamese)
* [Run the tests](tests/readme.md)

For everything else, see the manual of the original plugin: http://manual.unyson.io/. It may describe extensions that are not in this fork.

## Extensions

These extensions are part of the plugin and need no download:

* Page Builder
* Shortcodes
* Builder
* Blog Posts
* Update

The extensions that used to be downloaded from ThemeFuse (Backups, Forms, Mailer, Portfolio, Events, Sliders, Mega Menu, SEO, Sidebars and others) are no longer offered.

A theme can still register its own extensions in `framework-customizations/theme/available-extensions.php`.

## Contributing

You can contribute with:

* **Source code**, via Pull Requests. Please read our [contributor guidelines](CONTRIBUTING.md).
* **Translations**, in [framework/languages](framework/languages).

## Bug reports

We strive to make Unyson Development  to be awesome and user friendly, though sometimes it's impossible to avoid bugs.
A bug means "something is broken" or is not working as it should.

In order to offer you an effective support and fix for an issue, please follow the below guidelines before submitting a bug report:

#### Explore Known Issues

Has your issue already been reported? Check the [Issues page](https://github.com/homevietdesign-ai/unyson/issues).

If your issue has already been reported, great! It will be reviewed in an upcoming release.

#### Submitting a Bug Report

You can report the issue via [Issues page](https://github.com/homevietdesign-ai/unyson/issues).
A good bug report includes full details to easily understand the issue you are having and the exact steps to reproduce if it is a bug.

## Copyright and license

Code and documentation copyright 2014 ThemeFuse LTD. Code released under [the GPL license](framework/LICENSE). Docs released under [Creative Commons](https://github.com/ThemeFuse/Unyson-Documentation/blob/master/LICENSE).

[![PhpStorm IDE](.github/img/phpstorm.png)](https://www.jetbrains.com/phpstorm/)
[![Tests](https://github.com/homevietdesign-ai/unyson/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/homevietdesign-ai/unyson/actions/workflows/tests.yml)
