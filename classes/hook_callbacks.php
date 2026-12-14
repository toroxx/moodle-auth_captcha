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
 * Hook callbacks for the login captcha plugin.
 *
 * @package    auth_captcha
 * @copyright  2026 Lawrence Lau <m@psi.tv>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace auth_captcha;

use core\hook\output\before_footer_html_generation;

defined('MOODLE_INTERNAL') || die();
/**
 * Hook callbacks for auth_captcha.
 *
 * @package    auth_captcha
 * @copyright  2026 Lawrence Lau <m@psi.tv>
 * @license    http://gnu.org GNU GPL v3 or later
 */
class hook_callbacks {
    /**
     * Inject CAPTCHA HTML before the footer is generated.
     *
     * @param before_footer_html_generation $hook Hook instance.
     */
    public static function before_footer_html_generation(before_footer_html_generation $hook): void {
        $html = auth_captcha_before_footer();
        if ($html !== '') {
            $hook->add_html($html);
        }
    }
}
