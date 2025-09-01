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
 * TODO describe file translate
 *
 * @package    local_uitranslate
 * @copyright  2025 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require('../../config.php');

require_login();

$systemcontext = context_system::instance();
require_capability('local/uitranslate:translate', $systemcontext);

$url = new moodle_url('/local/uitranslate/translate.php', []);
$PAGE->set_url($url);
$PAGE->set_context($systemcontext);
$PAGE->set_heading($SITE->fullname);

$filterform = new \local_uitranslate\forms\filters(null, []);
$records = null;

if ($data = $filterform->get_data()) {
    $params = [
        'type' => \local_uitranslate\local\lib::TYPE_ORIGINAL,
    ];
    $where = '';

    $joinuses = '';
    if ($data->plugin) {
        $params['plugin'] = trim($data->plugin);
        $where .= " AND us.plugin = :plugin ";
        $joinuses = 'INNER JOIN {local_uitranslate_uses} us ON s1.hash = us.hash';
    }

    $params['lang1'] = $data->lang1;
    $params['lang2'] = $data->lang2;

    $keyword = trim($data->keyword);

    if (!empty($keyword)) {
        $params['keyword1'] = "%$keyword%";
        $params['keyword2'] = "%$keyword%";
        $where .= " AND (" . $DB->sql_like('s1.value', ':keyword1') . " OR " . $DB->sql_like('s2.value', ':keyword2') . ") ";
    }

    if (!has_capability('local/uitranslate:translateall', $systemcontext)) {
        $where .= " AND s1.userid = :owner ";
        $params['owner'] = $USER->id;
    }

    $untranslated = !empty($data->untranslated);
    if ($untranslated) {
        $where .= " AND s2.id IS NULL ";
    }

    $sql = "SELECT s1.id, s2.id AS targetid, s1.hash, s1.value AS valuesource, COALESCE(s2.value, '') AS valuetarget
            FROM {local_uitranslate_strings} s1
            $joinuses
            LEFT JOIN {local_uitranslate_strings} s2 ON s1.hash = s2.hash AND s1.lang <> s2.lang
            WHERE s1.type = :type AND s1.lang = :lang1 AND (s2.lang = :lang2 || s2.lang IS NULL) $where
            ORDER BY s1.value";

    // For now, only up to 100 records are returned while pagination is being implemented.
    $records = $DB->get_records_sql($sql, $params, 0, 100);

}

echo $OUTPUT->header();

$filterform->display();

if ($records !== null) {
    if (count($records) > 0) {
        echo $OUTPUT->heading(get_string('translationsfound', 'local_uitranslate', count($records)));

        $renderable = new \local_uitranslate\output\translate($records);
        $renderer = $PAGE->get_renderer('local_uitranslate');
        echo $renderer->render($renderable);

        $PAGE->requires->js_call_amd('local_uitranslate/manage', 'init');
    } else {
        echo $OUTPUT->heading(get_string('notranslationsfound', 'local_uitranslate'));
    }
}

echo $OUTPUT->footer();
