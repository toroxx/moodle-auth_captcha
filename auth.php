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

class auth_plugin_captcha extends auth_plugin_base {

    public function __construct() {
        $this->authtype = 'captcha';
        $this->config = get_config('auth_captcha');
    }

    public function is_internal(): bool {
        return false;
    }

    public function prevent_local_passwords(): bool {
        return false;
    }

    public function loginpage_hook() {
        global $frm, $errormsg, $errorcode, $SESSION, $CFG;

        if (!is_enabled_auth('captcha') || $_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['username'])) {
            return;
        }

        if (isset($_POST['username']) && $_POST['username'] === 'guest' && !empty($CFG->guestloginbutton)) {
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

    public function user_login($username, $password) {
        return false;
    }
}
