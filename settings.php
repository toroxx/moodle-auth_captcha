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
 * Admin settings for login captcha.
 *
 * @package    auth_captcha
 * @copyright  2026 Lawrence Lau <m@psi.tv>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $settings->add(new admin_setting_heading(
        'auth_captcha/pluginname',
        get_string('pluginname', 'auth_captcha'),
        get_string('auth_captchadescription', 'auth_captcha')
    ));



    $settings->add(new admin_setting_configtext(
        'auth_captcha/length',
        get_string('length', 'auth_captcha'),
        get_string('length_desc', 'auth_captcha'),
        4,
        PARAM_INT
    ));

    $settings->add(new admin_setting_configtext(
        'auth_captcha/charset',
        get_string('charset', 'auth_captcha'),
        get_string('charset_desc', 'auth_captcha'),
        '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ',
        PARAM_RAW
    ));


    $sampleurl = (new moodle_url('/auth/captcha/captcha.php', ['sample' => 1]))->out(false);
    $samplehtml = '<div class="auth-captcha-sample">'
        . '<img id="auth-captcha-sample-image" src="' . s($sampleurl) . '?t=' . time() . '" alt="" '
        . ' class="border" style="max-width:180px; height:auto;" />'
        . '<div class="mt-2"><button type="button" class="btn btn-secondary btn-sm" '
        . ' onclick="document.getElementById(\'auth-captcha-sample-image\').src = \'' . s($sampleurl) . '?t=\' + Date.now();">'
        . s(get_string('captchareload', 'auth_captcha'))
        . '</button></div>'
        . '</div>';

    $settings->add(new admin_setting_heading(
        'auth_captcha/sample',
        get_string('sample', 'auth_captcha'),
        $samplehtml
    ));
}
