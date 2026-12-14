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
 * Language strings for the login captcha plugin.
 *
 * @package    auth_captcha
 * @copyright  2026 Lawrence Lau <m@psi.tv>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['pluginname'] = 'Login captcha';
$string['settings'] = 'Login captcha settings';
$string['auth_captchadescription'] = 'Adds a Gregwar image captcha to standard Moodle login submissions.';
$string['enable'] = 'Enable captcha';
$string['enable_desc'] = 'Require visitors to solve the captcha before submitting credentials.';
$string['length'] = 'Code length';
$string['length_desc'] = 'Number of characters in the captcha. Enter a value from 3 to 8.';
$string['charset'] = 'Character set';
$string['charset_desc'] = 'Characters used to generate codes. Digits and uppercase letters are recommended.';
$string['captchaanswer'] = 'Enter captcha code';
$string['captchareload'] = 'Generate a new captcha';
$string['sample'] = 'Preview';
$string['sample_help'] = 'This preview shows a sample captcha for testing the current configuration.';
$string['captchainvalid'] = 'The captcha answer is incorrect. Please try again.';
$string['captcha_disabled'] = 'The login captcha is disabled.';
$string['privacy:metadata'] = 'The Login captcha authentication plugin does not store personal data.';
