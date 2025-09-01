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

namespace local_uitranslate\local;

/**
 * Class controller
 *
 * @package    local_uitranslate
 * @copyright  2025 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class controller {

    /**
     * Get a list of all used plugins.
     *
     * @return array<string, string>
     */
    public static function get_used_plugins(): array {
        global $DB;

        $sql = "SELECT DISTINCT plugin FROM {local_uitranslate_uses}";
        $list = $DB->get_records_sql($sql);

        $plugins = [];
        foreach ($list as $item) {
            $plugins[$item->plugin] = get_string('pluginname', $item->plugin);
        }
        return $plugins;
    }
}
