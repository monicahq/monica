---
name: config
description: Configuration settings for the application. Use when working with writing, editing or deleting configuration values in the /config folder, or manipulating config() or env() variables.
---

<!--
SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
SPDX-License-Identifier: AGPL-3.0-or-later
-->

# Config

## Rules

- You MUST stick to the existing config structure and conventions.
- You MUST only call `config()` in the code, and you MUST NOT call `env()` outside of config files.
- You MUST write config values dedicated to Monica in the `config/monica.php` file. The one exception is the languages the interface is translated into, which are described in the `locales` array of `config/localization.php`, next to the settings laravel-lang reads.
- You MUST document config values in `config/*.php` following Laravel's conventions: 3 lines of comments per value.
- You MUST document config values in `.env.example`.
