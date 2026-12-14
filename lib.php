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
 * Front-end helpers for the login captcha.
 *
 * @package    auth_captcha
 * @copyright  2026 Lawrence Lau <m@psi.tv>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Render the CAPTCHA widget before the footer on the login page.
 *
 * @return string HTML output to inject before the footer.
 */
function auth_captcha_before_footer(): string {
    global $PAGE, $OUTPUT;

    if (!is_enabled_auth('captcha') || $PAGE->pagetype !== 'login-index') {
        return '';
    }

    $imageurl = (new moodle_url('/auth/captcha/captcha.php'))->out(false);
    $PAGE->requires->js_call_amd('auth_captcha/captcha', 'init', [$imageurl]);

    return $OUTPUT->render_from_template('auth_captcha/captcha', [
        'placeholder' => get_string('captchaanswer', 'auth_captcha'),
        'reloadlabel' => get_string('captchareload', 'auth_captcha'),
        'imageurl' => $imageurl,
    ]);
}
