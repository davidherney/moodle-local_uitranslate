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
 * English language pack for UI translate
 *
 * @package    local_uitranslate
 * @category   string
 * @copyright  2025 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['errordeletetranslation'] = 'Error deleting translation';
$string['errortranslation'] = 'Error saving translation';
$string['harvestmode'] = 'Harvest mode';
$string['harvestmode_desc'] = 'If enabled, every time a new string is detected, it will be saved in the database automatically.
The new strings are not associated with the original plugin, but with the local_uitranslate.
This feature can be very heavy on the database, so be careful.';
$string['haslimit'] = 'Only the first 100 records are shown. Please use the filters to narrow down your search.';
$string['keyword'] = 'Keyword';
$string['lang1equallang2'] = 'Source and target languages must be different.';
$string['language_source'] = 'Source';
$string['language_target'] = 'Target';
$string['notranslationsfound'] = 'No translations found.';
$string['pluginname'] = 'UI translate';
$string['privacy:metadata'] = 'The UI translate plugin doesn\'t store any personal data.';
$string['select_plugin'] = 'All plugins';
$string['translate_warning'] = 'Deleting a translation deletes the main string, not just the translation itself. Perform this operation only if you know the string is no longer used in the system.';
$string['translationsfound'] = 'Translations found: {$a}';
$string['uitranslate:translate'] = 'Translate own strings';
$string['uitranslate:translateall'] = 'Translate all strings';
$string['untranslated'] = 'Only untranslated strings';
