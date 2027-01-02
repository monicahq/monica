---
name: config
description: Configuration settings for the application. Use when working with writing, editing or deleting configuration values in the /config folder, or manipulating config() or env() variables.
---

# Config

## Rules

- Stick to the existing config structure and conventions.
- Call `config()` in the code, and `env()` only inside config files: once the configuration is cached, `env()` returns null anywhere else.
- Write config values dedicated to Monica in the `config/monica.php` file. The one exception is the languages the interface is translated into, which are described in the `locales` array of `config/localization.php`. The settings laravel-lang reads are in `config/localization_main.php` and `config/localization_punctuation.php`.
- Document config values in `config/*.php` following Laravel's conventions: 3 lines of comments per value.
- Document config values in `.env.example`.
