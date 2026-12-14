# Auth Captcha Plugin

This plugin adds a Gregwar CAPTCHA to the Moodle login page without modifying Moodle core or the theme.

## Purpose

- Protect the standard Moodle login form
- Work alongside normal auth methods such as LDAP or manual login
- Keep all logic inside the `auth/captcha` plugin
- Support admin configuration for code length and allowed characters

## Files

- `auth.php` — authentication validation before login continues
- `captcha.php` — generates the CAPTCHA image
- `lib.php` — injects the CAPTCHA template and AMD module into the login page
- `settings.php` — admin configuration screen
- `db/hooks.php` — Moodle hook registration
- `classes/hook_callbacks.php` — output injection callback
- `classes/privacy/provider.php` — null Privacy API provider
- `templates/captcha.mustache` — CAPTCHA form markup
- `amd/src/captcha.js` — CAPTCHA initialization and reload behavior
- `thirdpartylibs.xml` — bundled third-party library documentation
- `lang/en/auth_captcha.php` — English strings
- `lang/zh_hk/auth_captcha.php` — Hong Kong Traditional Chinese strings
- `lang/zh_cn/auth_captcha.php` — Simplified Chinese strings

## Requirements

- Moodle 4.5 or later
- Composer dependency: `gregwar/captcha`
- Plugin enabled in Site administration → Plugins → Authentication → Manage authentication

## Important runtime note

The plugin is only active when Moodle's auth chain includes `captcha`.
For example, if LDAP is used, the site auth chain must include `captcha` alongside the other auth entries, and a cache refresh should be done after enabling it.

## Basic usage

1. Install the plugin into `auth/captcha`.
2. Run Composer install inside the plugin folder if dependencies are not already installed.
3. Enable the plugin from Moodle Manage authentication.
4. Adjust code length and character set in the plugin settings page.
5. Test the login flow with both valid and invalid CAPTCHA values.

## Notes

- This plugin is designed to complement existing auth methods.
- It does not require theme or core modifications.
- CAPTCHA validation is intentionally fail-closed: incorrect or missing CAPTCHA input stops login.
- Validation runs only in `loginpage_hook()` on login submissions, not through a separate HTTP-header hook.
- Login form markup is rendered with Moodle templates and client behavior uses an AMD module.
