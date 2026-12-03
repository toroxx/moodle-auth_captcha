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
 * Validates the login captcha before HTTP headers are rendered.
 *
 * @package    auth_captcha
 * @copyright  2026 Lawrence Lau <m@psi.tv>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace auth_captcha\hooks\output;

defined('MOODLE_INTERNAL') || die();

class before_http_headers {
    public static function callback(\core\hook\output\before_http_headers $hook): void {
        global $CFG, $SESSION;

        if (!is_enabled_auth('captcha')) {
            return;
        }

        if (!isset($_SERVER['REQUEST_METHOD']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        if (empty($_POST['username'])) {
            return;
        }

        if (isset($_POST['username']) && $_POST['username'] === 'guest' && !empty($CFG->guestloginbutton)) {
            return;
        }

        $answer = strtoupper(trim((string) optional_param('captcha_answer', '', PARAM_ALPHANUMEXT)));
        $expected = isset($SESSION->auth_captcha_answer)
            ? strtoupper((string) $SESSION->auth_captcha_answer)
            : '';

        unset($SESSION->auth_captcha_answer);

        if ($answer === '' || $expected === '' || !hash_equals($expected, $answer)) {
            $SESSION->loginerrormsg = get_string('captchainvalid', 'auth_captcha');
            redirect(new \moodle_url('/login/index.php'));
        }
    }
}
