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

namespace local_uitranslate\external;

use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;

/**
 * Class delete
 *
 * @package    local_uitranslate
 * @copyright  2025 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class delete extends \core_external\external_api {

    /**
     * Define the parameters for the execute function.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'hash' => new external_value(PARAM_TEXT, 'The string hash'),
        ]);
    }

    /**
     * Execute the translation.
     *
     * @param string $hash The string hash.
     * @return bool
     */
    public static function execute(string $hash): bool {
        // Validate all of the parameters.
        [
            'hash' => $hash,
        ] = self::validate_parameters(self::execute_parameters(), [
            'hash' => $hash,
        ]);

        // Perform security checks.
        $context = \context_system::instance();
        self::validate_context($context);
        require_capability('local/uitranslate:translate', $context);

        return \local_uitranslate\local\lib::delete($hash);

    }

    /**
     * Returns the result structure for the execute function.
     *
     * @return external_value
     */
    public static function execute_returns(): external_value {
        return new external_value(PARAM_BOOL, 'Indicates if the operation was successful');
    }
}
