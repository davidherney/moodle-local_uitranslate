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

namespace local_uitranslate\output;

use renderable;
use renderer_base;
use templatable;

/**
 * Class translate
 *
 * @package    local_uitranslate
 * @copyright  2025 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class translate implements renderable, templatable {

    /**
     * Data with records to translate.
     *
     * @var array
     */
    private $_data;

    /**
     * Constructor.
     *
     * @param array $data Data with records to translate.
     */
    public function __construct(array $data) {
        $this->_data = $data;
    }

    /**
     * Return the template context for the translation page.
     *
     * @param renderer_base $output
     * @return array
     */
    public function export_for_template(renderer_base $output): array {

        return [
            'haslimit' => count($this->_data) >= 100,
            'items' => array_values($this->_data),
            'sesskey' => sesskey(),
        ];
    }
}
