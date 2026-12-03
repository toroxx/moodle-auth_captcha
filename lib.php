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

function auth_captcha_before_footer(): string {
    global $PAGE;

    if (!is_enabled_auth('captcha') || $PAGE->pagetype !== 'login-index') {
        return '';
    }

    $imageurl = (new moodle_url('/auth/captcha/captcha.php'))->out(false);
    $reloadlabel = json_encode(get_string('captchareload', 'auth_captcha'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    $placeholder = json_encode(get_string('captchaanswer', 'auth_captcha'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    $imageurljson = json_encode($imageurl, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

    return '<script>
(function() {
    const form = document.querySelector("#login.login-form");
    if (!form || form.querySelector("[name=\'captcha_answer\']")) {
        return;
    }
    const submit = form.querySelector(".login-form-submit");
    if (!submit) {
        return;
    }
    const wrapper = document.createElement("div");
    wrapper.className = "login-form-captcha mb-3";
    wrapper.innerHTML =
        "<img id=\"captcha_image\" alt=\"\" class=\"mb-2 d-block border\" src=\"" + ' . $imageurljson . ' + "?t=" + Date.now() + "\">" +
        "<button type=\"button\" id=\"captcha_reload\" class=\"btn btn-link p-0 mb-2\">" + ' . $reloadlabel . ' + "</button>" +
        "<input type=\"text\" name=\"captcha_answer\" id=\"captcha_answer\" class=\"form-control form-control-lg\" autocomplete=\"off\" maxlength=\"8\" placeholder=" + ' . $placeholder . ' + " required>";
    form.insertBefore(wrapper, submit);
    const reloadCaptcha = function() {
        document.getElementById("captcha_image").src = ' . $imageurljson . ' + "?t=" + Date.now();
    };
    document.getElementById("captcha_reload").addEventListener("click", reloadCaptcha);
})();
</script>';
}
