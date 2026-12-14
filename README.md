# Moodle Login CAPTCHA Plugin

This plugin adds a Gregwar CAPTCHA to the Moodle login form.

## Features

- Protects the standard login page
- Works alongside LDAP and manual login flows
- Uses Gregwar/Captcha
- Default code length: 4
- Default charset: digits and uppercase letters
- Supports English, Hong Kong Traditional Chinese, and Simplified Chinese strings
- Includes a settings page for admin configuration and preview

## Install

1. Copy the plugin folder to `auth/captcha` inside your Moodle installation.
2. Ensure Composer dependencies are installed:
   `cd /path/to/moodle/auth/captcha && composer install`
3. In Moodle, go to Site administration → Plugins → Authentication → Manage authentication.
4. Enable `captcha` and save.
5. Refresh Moodle caches if needed.

## Settings

The settings page allows you to:
- view a CAPTCHA preview
- change the code length
- change the allowed character set

## Runtime requirement

The plugin must be active in Moodle's auth chain. If you use LDAP or manual login, the `captcha` auth plugin must be included in the configured auth flow. The plugin does not replace the existing authentication method.

## Validation behavior

- Missing CAPTCHA input blocks login.
- Wrong CAPTCHA text blocks login.
- Correct CAPTCHA value continues with the normal auth process.

## Files

- `auth.php` — login-time validation
- `captcha.php` — image generation
- `lib.php` — template and AMD injection
- `settings.php` — admin configuration
- `db/hooks.php` — hook registration
- `classes/hook_callbacks.php` — footer output callback
- `classes/privacy/provider.php` — null Privacy API provider
- `templates/captcha.mustache` — CAPTCHA form markup
- `amd/src/captcha.js` — CAPTCHA client behavior
- `thirdpartylibs.xml` — bundled third-party library documentation

## License

Copyright 2026 Lawrence Lau
Licensed under the GNU GPL v3 or later.
