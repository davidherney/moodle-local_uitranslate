# LOCAL UI translate

Plugin created to assist in translating the user interface from the code of other plugins.

Package tested in: moodle 4.5+.

## QUICK INSTALL
Download zip package, extract the uitranslate folder and upload this folder into local/.

## ABOUT
* **Developed by:** David Herney - david dot herney at gmail dot com
* **GIT:** https://github.com/davidherney/moodle-local_uitranslate
* **Powered by:** [BambuCo](https://bambuco.co)

## Use

From code, send strings entered by users in forms or alternative inputs. The user or a higher-level role can then translate
them to adapt the interface to the used language.

*The same translation can be used in multiple components.*

First, include the library:
```php
use local_uitranslate\local\lib as uitrans;
```

Then use one of the methods to send the user strings:
```php
uitrans::set(string $plugin, string $string, ?string $control = '', ?int $itemid = null, ?string $lang = '');
```
Or
```php
uitrans::setbulk(string $plugin, array $strings, ?int $itemid = null, ?string $lang = '');
```

For example:

A single string can be sent:
```php
uitrans::set('block_kamaleon', 'Hellow world', 'title', 123);
```

Or you can send several at once:
```php
uitrans::setbulk('block_kamaleon', [
    'shorttitle' => 'Example',
    'title' => 'Code test in the block',
    'linkname' => 'More...'
], 123);
```

When a string is no longer used, it can be removed with:
```php
uitrans::(string $plugin, string $string, ?string $control = '', ?int $itemid = null);
```
This method doesn't remove the string immediately, but it does remove its specified usage, so it can then be deleted if it's
not used in another control.

For example, after updating a record, you can remove the changed strings and save the new ones:
```php
$DB->update_record('block_kamaleon_contents', $content);

foreach (['shorttitle', 'title', 'linkname'] as $field) {
    if ($oldcontent->$field !== $data->$field) {
        uitrans::unset('block_kamaleon', $oldcontent->$field, $field, $content->id);
        uitrans::set('block_kamaleon', $data->$field, $field, $content->id);
    }
}
```

Translations are managed at:

```
https://MYMOODLE/local/uitranslate/translate.php
```

Or

```
Site administration > Language settings > UI translate
```

To use translated strings, use the 'get' method, passing the original string entered by the user:
```php
uitrans::get(string $string, ?string $lang = '');
```

For example:
```php
$shorttitle = uitrans::get($contentdata->shorttitle);
```

### Applied to a real-life case (_block_kamaleon_), it would look like this:

#### The information entry form:
![UI Form](docs/exampleform.png)

#### The string translation:
![Translation](docs/translationform.png)

#### The interface in two different languages ​​after translation:
![Result](docs/uitranslate.png)


### Notes:
- Harvest mode can be enabled so that queried strings that do not exist are stored in the database. This is useful for loading strings created prior to using this component; however, it would be best to create a task to load the strings with all the required information.
- By default, it is not required to specify the language; the language of the current session will be used.

### Pending:
- A task needs to be created to clean up strings when they are no longer used.
- The cache needs to be improved.
- Add a translation page to the user menu.
- Paginate the translation page.
- Create a CLI to bulk load strings for components that are already active.
- Allow exporting/importing translations.
- Connect with Google Translator or other platforms for automatic translation.


## IN VERSION

### 2025082900:
First release: proof of concept.

## License
GNU/GPL
