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
 * Plugin settings
 *
 * @package    local_uitranslate
 * @copyright  2025 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use core\lang_string;

defined('MOODLE_INTERNAL') || die;

if ($hassiteconfig) {

    $settings = new admin_settingpage('local_uitranslate_settings',
                                       new lang_string('pluginname', 'local_uitranslate')
    );
    $ADMIN->add('localplugins', $settings);
    $settings->add(new admin_setting_configcheckbox('local_uitranslate/harvestmode',
                                        new lang_string('harvestmode', 'local_uitranslate'),
                                        new lang_string('harvestmode_desc', 'local_uitranslate'),
                                        0, PARAM_INT));

    $settings = new admin_externalpage('local_uitranslate',
                                        new lang_string('pluginname', 'local_uitranslate'),
                                        new moodle_url('/local/uitranslate/translate.php')
    );
    $ADMIN->add('language', $settings);
}
