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

namespace local_uitranslate\forms;
defined('MOODLE_INTERNAL') || die();
require_once($CFG->libdir.'/formslib.php');

use moodleform;

/**
 * The filters form
 *
 * @package    local_uitranslate
 * @copyright  2025 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class filters extends moodleform {

    /**
     * Form definition.
     */
    public function definition() {

        $mform = $this->_form;

        $usedplugins = \local_uitranslate\local\controller::get_used_plugins();
        $plugins = ['' => get_string('select_plugin', 'local_uitranslate')] + $usedplugins;
        $mform->addElement('select', 'plugin', get_string('plugin'), $plugins);

        $langs = get_string_manager()->get_list_of_translations();

        $mform->addElement('select', 'lang1', get_string('language_source', 'local_uitranslate'), $langs);

        $mform->addElement('select', 'lang2', get_string('language_target', 'local_uitranslate'), $langs);

        $mform->addElement('text', 'keyword', get_string('keyword', 'local_uitranslate'));
        $mform->setType('keyword', PARAM_TEXT);

        $mform->addElement('checkbox', 'untranslated', get_string('untranslated', 'local_uitranslate'), 0);

        $this->add_action_buttons(false);

    }

    /**
     * Form validation.
     *
     * @param array $data The form data
     * @param array $files The uploaded files
     * @return array An array of validation errors
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);

        if (empty($data['lang1'])) {
            $errors['lang1'] = get_string('required');
        }

        if (empty($data['lang2'])) {
            $errors['lang2'] = get_string('required');
        }

        if ($data['lang1'] === $data['lang2']) {
            $errors['lang2'] = get_string('lang1equallang2', 'local_uitranslate');
        }

        return $errors;
    }

}
