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
 * Class lib
 *
 * @package    local_uitranslate
 * @copyright  2025 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class lib {

    /**
     * Original string type.
     */
    const TYPE_ORIGINAL = 'original';

    /**
     * Translated string type.
     */
    const TYPE_TRANSLATED = 'translated';

    /**
     * Cache for translated strings.
     *
     * @var array<string, array<string, string>>
     */
    private static $cache = [];

    /**
     * Save a new UI string.
     *
     * @param string $plugin The plugin name, e.g. 'core', 'format_onetopic'.
     * @param string $string Original string to translate.
     * @param string|null $control The control element associated with the string.
     * @param int|null $itemid The item ID associated with the string.
     * @param string|null $lang If not provided, the current language will be used.
     * @return void
     */
    public static function set(string $plugin, string $string,
                                ?string $control = '', ?int $itemid = null, ?string $lang = ''): void {
        global $DB, $USER;

        $string = trim($string);
        if (empty($string)) {
            return;
        }

        if (empty($lang)) {
            $lang = current_language();
        }

        $hash = md5($string);

        // Check if the record already exists.
        $exist = $DB->record_exists('local_uitranslate_strings', [
            'hash' => $hash,
            'lang' => $lang,
        ]);

        $used = false;
        if (!$exist) {
            $data = new \stdClass();
            $data->userid = $USER->id;
            $data->hash = $hash;
            $data->lang = $lang;
            $data->value = $string;
            $data->type = self::TYPE_ORIGINAL;
            $data->timecreated = time();
            $DB->insert_record('local_uitranslate_strings', $data);
        } else {
            $used = $DB->record_exists('local_uitranslate_uses', [
                'hash' => $hash,
                'plugin' => $plugin,
                'control' => $control,
                'itemid' => $itemid,
            ]);
        }

        // Save the relation between the string and the plugin.
        if (!$used) {
            $data = new \stdClass();
            $data->hash = $hash;
            $data->plugin = $plugin;
            $data->control = $control ?? '';
            $data->itemid = $itemid;
            $DB->insert_record('local_uitranslate_uses', $data);
        }

    }

    /**
     * Save a new UI string for multiple plugins.
     *
     * @param string $plugin The plugin name, e.g. 'core', 'format_onetopic'.
     * @param array $strings Strings to translate with control as keys.
     * @param int|null $itemid The item ID associated with the string.
     * @param string|null $lang If not provided, the current language will be used.
     * @return void
     */
    public static function setbulk(string $plugin, array $strings, ?int $itemid = null, ?string $lang = ''): void {
        foreach ($strings as $control => $string) {
            self::set($plugin, $string, $control, $itemid, $lang);
        }
    }

    /**
     * Report a string as no longer used.
     *
     * @param string $plugin The plugin name, e.g. 'core', 'format_onetopic'.
     * @param string $string Original string to translate.
     * @param string|null $control The control element associated with the string.
     * @param int|null $itemid The item ID associated with the string.
     * @return void
     */
    public static function unset(string $plugin, string $string,
                                  ?string $control = '', ?int $itemid = null): void {
        global $DB;

        $string = trim($string);
        if (empty($string)) {
            return;
        }

        $hash = md5($string);

        // Remove the relation between the string and the plugin.
        $DB->delete_records('local_uitranslate_uses', [
            'hash' => $hash,
            'plugin' => $plugin,
            'control' => $control,
            'itemid' => $itemid,
        ]);

        // The string is maintained and cleaned in a massively automated process for performance and to analyze when
        // to delete translated strings.
    }

    /**
     * Save a translation.
     *
     * @param string $hash The hash of the original string.
     * @param string $string The translated string.
     * @param string|null $lang The language code.
     * @return bool True on success, false on failure.
     */
    public static function translate(string $hash, string $string, ?string $lang = ''): bool {
        global $DB, $USER;

        $string = trim($string);
        if (empty($string)) {
            return false;
        }

        if (empty($lang)) {
            $lang = current_language();
        }

        // Check if the original string exist.
        $original = $DB->get_record('local_uitranslate_strings', ['hash' => $hash, 'type' => self::TYPE_ORIGINAL]);

        // Check if the original string exists.
        if (!$original) {
            return false;
        }

        $systemcontext = \context_system::instance();
        $cantranslateall = has_capability('local/uitranslate:translateall', $systemcontext);

        // Check if the user has permission to translate.
        if ($original->userid != $USER->id && !$cantranslateall) {
            return false;
        }

        // Check if the record already exists.
        $record = $DB->get_record('local_uitranslate_strings', ['hash' => $hash, 'lang' => $lang]);

        if ($record && $original->userid != $USER->id && !$cantranslateall) {
            return false;
        }

        $return = false;
        if ($record) {
            if ($record->value != $string) {
                $return = $DB->update_record('local_uitranslate_strings', ['id' => $record->id, 'value' => $string]);
            } else {
                $return = true;
            }
        } else {
            $data = new \stdClass();
            $data->userid = $USER->id;
            $data->hash = $hash;
            $data->lang = $lang;
            $data->value = $string;
            $data->type = self::TYPE_TRANSLATED;
            $data->timecreated = time();
            $return = $DB->insert_record('local_uitranslate_strings', $data);
        }

        return $return;

    }

    /**
     * Get a translation string.
     *
     * @param string $string Original string to translate.
     * @param string|null $lang If not provided, the current language will be used.
     * @return string Translated string or original if not found.
     */
    public static function get(string $string, ?string $lang = ''): string {
        global $DB;

        if (empty($lang)) {
            $lang = current_language();
        }

        $hash = md5($string);

        if (isset(self::$cache[$hash][$lang])) {
            return self::$cache[$hash][$lang];
        }

        // Retrieve the translated string.
        $translated = $DB->get_field('local_uitranslate_strings', 'value', [
            'hash' => $hash,
            'lang' => $lang,
        ]);

        if (!$translated) {
            $harvestmode = get_config('local_uitranslate', 'harvestmode');

            if ($harvestmode) {
                $exist = $DB->record_exists('local_uitranslate_strings', ['hash' => $hash]);

                if (!$exist) {
                    self::set('local_uitranslate', $string, 'harvest', null, $lang);
                }
            }
        }

        $return = $translated ? $translated : $string;

        self::$cache[$hash][$lang] = $return;

        return $return;
    }

    /**
     * Clear the translation cache.
     *
     * @return void
     */
    public static function clear_cache(): void {
        self::$cache = [];
    }

    /**
     * Preload translations for a specific plugin in cache.
     *
     * Used to speed up translation retrieval by loading all relevant translations into memory.
     *
     * @param string $plugin The plugin name, e.g. 'core', 'format_onetopic'.
     * @param string|null $lang The language code, e.g. 'en', 'fr'. If not provided, the current language will be used.
     * @return void
     */
    public static function preload_by_plugin(string $plugin, ?string $lang): void {
        global $DB;

        if (empty($lang)) {
            $lang = current_language();
        }

        $sql = "SELECT * FROM {local_uitranslate_uses} lus
                INNER JOIN {local_uitranslate_strings} lts ON lus.hash = lts.hash
                WHERE lus.plugin = :plugin AND lts.lang = :lang";

        $records = $DB->get_records_sql($sql, [
            'plugin' => $plugin,
            'lang' => $lang,
        ]);

        foreach ($records as $record) {
            self::$cache[$record->hash][$record->lang] = $record->value;
        }
    }

    /**
     * Delete a translation.
     *
     * @param string $hash The hash of the original string.
     * @param string|null $lang The language code.
     * @return bool True on success, false on failure.
     */
    public static function delete(string $hash, ?string $lang = ''): bool {
        global $DB, $USER;

        // Check if the original string exist.
        $original = $DB->get_record('local_uitranslate_strings', ['hash' => $hash, 'type' => self::TYPE_ORIGINAL]);

        // Check if the original string exists.
        if (!$original) {
            return false;
        }

        $systemcontext = \context_system::instance();
        $cantranslateall = has_capability('local/uitranslate:translateall', $systemcontext);

        // Check if the user has permission to translate.
        if ($original->userid != $USER->id && !$cantranslateall) {
            return false;
        }

        // If not specified, delete all translations.
        if (empty($lang)) {
            $DB->delete_records('local_uitranslate_uses', ['hash' => $hash]);
            $DB->delete_records('local_uitranslate_strings', ['hash' => $hash]);
        } else {
            $DB->delete_records('local_uitranslate_strings', ['hash' => $hash, 'lang' => $lang]);
        }

        return true;

    }
}
