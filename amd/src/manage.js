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
 * TODO describe module manage
 *
 * @module     local_uitranslate/manage
 * @copyright  2025 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import $ from 'jquery';
import Ajax from 'core/ajax';
import Notification from 'core/notification';
import {get_strings as getStrings} from 'core/str';
import Log from 'core/log';

/**
 * Target language code.
 */
var targetlang = '';

// Load strings.
var strings = [
    {key: 'errortranslation', component: 'local_uitranslate'},
    {key: 'errordeletetranslation', component: 'local_uitranslate'}
];
var s = [];

/**
 * Load strings from server.
 */
function loadStrings() {

    strings.forEach(one => {
        s[one.key] = one.key;
    });

    getStrings(strings).then(function(results) {
        var pos = 0;
        strings.forEach(one => {
            s[one.key] = results[pos];
            pos++;
        });
        return true;
    }).fail(function(e) {
        Log.debug('Error loading strings');
        Log.debug(e);
    });
}
// End of Load strings.

/**
 * Component initialization.
 */
export const init = () => {

    loadStrings();

    targetlang = $('#id_lang2').val();

    // Action: save translation.
    $('.translate-operations [data-action="save"]').on('click', function() {
        const $this = $(this);
        const $parent = $this.closest('.item');
        const $translatecontrol = $parent.find('textarea');
        const data = {
            hash: $this.data('hash'),
            value: $translatecontrol.val(),
            lang: targetlang
        };

        Ajax.call([{
            methodname: 'local_uitranslate_translate',
            args: data,
            done: function(response) {
                if (response) {
                    $this.prop('disabled', true);
                    $translatecontrol.addClass('translated');
                } else {
                    // Handle translation save error.
                    Notification.alert({
                        title: '',
                        message: response.error || s.errortranslation
                    });
                }
            },
            fail: function(response) {
                // Handle translation save error.
                Notification.exception(response);
                Log.debug('Error saving translation');
                Log.debug(response);
            }
        }]);
    });

    // Action: delete a string.
    $('.translate-operations [data-action="delete"]').on('click', function() {
        const $this = $(this);
        const data = {
            hash: $this.data('hash')
        };
        Ajax.call([{
            methodname: 'local_uitranslate_delete',
            args: data,
            done: function(response) {
                if (response) {
                    $this.closest('.item').remove();
                } else {
                    // Handle translation delete error.
                    Notification.alert({
                        title: '',
                        message: response.error || s.errordeletetranslation
                    });
                }
            },
            fail: function(response) {
                // Handle translation delete error.
                Notification.exception(response);
                Log.debug('Error deleting translation');
                Log.debug(response);
            }
        }]);
    });

    // Enable save button when a translation is made.
    $('#local_uitranslate-translate-container textarea').on('change keyup paste', function() {
        const $this = $(this);
        const $parent = $this.closest('.item');
        const $saveButton = $parent.find('.translate-operations [data-action="save"]');
        $saveButton.prop('disabled', !$this.val().trim());
        $(this).removeClass('translated');
    });
};
