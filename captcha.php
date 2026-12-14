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
 * Generates a login captcha image.
 *
 * @package    auth_captcha
 * @copyright  2026 Lawrence Lau <m@psi.tv>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Public endpoint required to render CAPTCHA images for unauthenticated users.
// phpcs:ignore moodle.Files.RequireLogin.Missing
require('../../config.php');
require_once(__DIR__ . '/vendor/autoload.php');

global $SESSION;

$config = get_config('auth_captcha');
$sample = optional_param('sample', 0, PARAM_BOOL);
if (!$sample && !is_enabled_auth('captcha')) {
    throw new moodle_exception('captcha_disabled', 'auth_captcha');
}

$length = isset($config->length) ? max(3, min(8, (int)$config->length)) : 4;
$charset = isset($config->charset) && strlen($config->charset) >= 2
    ? strtoupper($config->charset)
    : '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';

$characters = array_values(array_unique(str_split($charset)));
$code = '';
for ($i = 0; $i < $length; $i++) {
    $code .= $characters[random_int(0, count($characters) - 1)];
}

$SESSION->auth_captcha_answer = $code;

header('Content-Type: image/png');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

$builder = new Gregwar\Captcha\CaptchaBuilder($code);
$builder->build(180, 60);
$builder->output();
exit;
