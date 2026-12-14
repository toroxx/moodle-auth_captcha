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
 * Initialise the login captcha controls.
 *
 * @module auth_captcha/captcha
 * @copyright 2026 Lawrence Lau <m@psi.tv>
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

export const init = (imageUrl) => {
    const form = document.querySelector('#login.login-form') || document.getElementById('login');
    if (!form || form.querySelector('[name="captcha_answer"]')) {
        return;
    }

    const submit = form.querySelector('.login-form-submit');
    if (!submit) {
        return;
    }

    const wrapper = document.querySelector('.login-form-captcha');
    if (!wrapper) {
        return;
    }

    form.insertBefore(wrapper, submit);
    const reloadButton = document.getElementById('captcha_reload');
    const image = document.getElementById('captcha_image');

    reloadButton?.addEventListener('click', () => {
        image.src = `${imageUrl}?t=${Date.now()}`;
    });
};
