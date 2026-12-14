<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Login captcha authentication plugin.
 *
 * @package    auth_captcha
 * @copyright  2026 Lawrence Lau <m@psi.tv>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/authlib.php');

/**
 * Authentication plugin for login CAPTCHA.
 */
class auth_plugin_captcha extends auth_plugin_base
{
    /**
     * Constructor for the CAPTCHA authentication plugin.
     */
    public function __construct() {
        $this->authtype = 'captcha';
        $this->config = get_config('auth_captcha');
    }

    /**
     * Indicates whether this authentication plugin is internal.
     *
     * @return bool False, as this is an external authentication plugin.
     */
    public function is_internal(): bool {
        return false;
    }

    /**
     * Indicates whether local passwords should be prevented.
     *
     * @return bool False, as local passwords are allowed.
     */
    public function prevent_local_passwords(): bool {
        return false;
    }

    /**
     * Hook called on the login page to validate the CAPTCHA.
     */
    public function loginpage_hook() {
        global $frm, $errormsg, $errorcode, $SESSION, $CFG;

        $username = optional_param('username', '', PARAM_RAW);
        if (!is_enabled_auth('captcha') || $username === '') {
            return;
        }

        if ($username === 'guest' && !empty($CFG->guestloginbutton)) {
            return;
        }

        $answer = optional_param('captcha_answer', '', PARAM_ALPHANUMEXT);
        $answer = strtoupper(trim((string) $answer));
        $expected = isset($SESSION->auth_captcha_answer)
            ? strtoupper((string) $SESSION->auth_captcha_answer)
            : '';

        unset($SESSION->auth_captcha_answer);

        if ($answer === '' || $expected === '' || !hash_equals($expected, $answer)) {
            $errormsg = get_string('captchainvalid', 'auth_captcha');
            $errorcode = AUTH_LOGIN_FAILED_RECAPTCHA;
            $frm = false;
            return;
        }
    }

    /**
     * Validates the user login credentials.
     *
     * @param string $username The username.
     * @param string $password The password.
     * @return bool False, as this plugin does not handle actual authentication.
     */
    public function user_login($username, $password) {
        return false;
    }
}
