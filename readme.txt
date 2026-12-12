=== Bible SuperSearch ===
Contributors: aicwebtech
Tags: Bible search, Bible, Strong's numbers
Donate link: https://www.biblesupersearch.com/downloads/
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 7.3
Stable tag: trunk
License: GPLv3 or later
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Bible tool having multiple versions, keyword search, reference retrival, Bible downloader, and more.  Keeps your visitors on your website!

== Description ==
Add the Bible to your website with a Bible search engine and a Bible download page. Our Bible search engine includes multiple selectable interfaces, allowing you to make it appear as simple or as complex as desired. The Bible downloads is included in the main application, but is also available as a separate shortcode for a separate page.  

Keep your users on your website!   Unlike similar plugins, Bible SuperSearch displays the Bible text directly on your website; your web users will not be redirected to a 3rd party website to view the text.

This is the official [Bible SuperSearch](https://www.biblesupersearch.com) plugin.  It allows for seamless use of the Bible SuperSearch client and API on any WordPress site.

This plugin pulls data from our API transparently.  You also have the option to install our API on your server for complete autonomy.

# Core Features

1. Bible search engine
    * Many Bible translations (enable only the ones you want)
    * Look up multiple passages
    * Random Chapter and Verse
    * Limit search to specific sections or passages
    * Search for all words, any word or whole phrase
    * Search for words in nearby verses and not just all in the same verse
    * Search by boolean expressions and regular expressions
    * Verse proximity search: Find keywords in nearby verses
    * Strong's number searches and Strong's definition hover dialogs (on Strong's enabled Bibles)
    * Increase or decrease text size
    * Changable text style
    * Ability to copy, print and share Bible text
    * Switch between verse mode and paragraph mode
    * Advanced search
    * Bible help and getting started dialogs
    * Bible downloads dialog and shortcode allows downloading Bible text in various formats.  The shortcode allows having downloads separate from the main Bible app.
    * Selectable skins (interfaces) allow the Bible search to appear as simple or as complex as desired
    * Audio Bible playback option (requires self-hosted BibleSuperSearch API).
1. Widget providing a small Bible search form. 
1. Bible downloads  - ability to download public domain or non-commercial use only Bibles in several formats

This plugin communicates with the Bible SuperSearch API to retrieve data it needs to function.   


Please see the Technical Details below for more information.

By installing and using this plugin, you agree to the [API Terms of Service](https://api.biblesupersearch.com/documentation#tab_tos).
Also see the [API Privacy Policy]((https://api.biblesupersearch.com/documentation#tab_privacy)) and [API full documentation](https://api.biblesupersearch.com/documentation)

However, you have the option to install our API on your server, and run Bible SuperSearch entirely from your website.  https://www.biblesupersearch.com/downloads/

## Technical Details

### API
This plugin communicates with the Bible SuperSearch API to retrieve data it needs to function.   

This data includes:
    * Results for all Bible search queries
    * List of available Bible translations
    * List of available search types
    * List of available shortcuts
    * List of Bible books
    * API Version

By installing and using this plugin, you agree to the [API Terms of Service](https://api.biblesupersearch.com/documentation#tab_tos).
Also see the [API Privacy Policy]((https://api.biblesupersearch.com/documentation#tab_privacy)) and [API full documentation](https://api.biblesupersearch.com/documentation)

### Client
This plugin is a wrapper around the official Bible SuperSearch client.  This client is written in the Javascript framework [Enyo](http://enyojs.com), and the code is minified.  However, the source code can be seen in this GIT repository: https://sourceforge.net/p/biblesuper/ui-d/ci/master/tree/

### Directories

* wp - code specific to this WordPress plugin
* com_test - Bible SuperSearch client (minified)

== Installation ==
1. Click 'Install Now' on the plugin through the WordPress plugins screen, OR Unzip the plugin .zip file, then upload the `biblesupersearch` directory to the `/wp-content/plugins/` directory.
1. Activate the plugin through the 'Plugins' screen in WordPress.
1. Configure the plugin settings.  Admin menu => Settings => Bible SuperSearch
1. Place `[biblesupersearch]` shortcode on any page or post 
1. Navigate to the page / post and see it in action.

Shortcodes include:

    [biblesupersearch] - displays the main Bible SuperSearch application
        These attributes override the settings on this plugin.
        * interface - the name or ID of the skin to be used on the application.  
            For a complete list, and to see them in action, please visit https://www.biblesupersearch.com/client/
        * destination_url - URL to page or post where form will redirect to when submitted.
                            The destionation will need to have the <cod>[biblesupersearch]</code> shortcode.
                            Set to '' to force to current page and override the 'Default Destination Page'
        * formatButtons - Which formatting buttons to use?  Options: default, Classic or Stylable
        * navigationButtons - Which navigation buttons to use?  Options: default, Classic or Stylable
        * pager - Which pager to use? Options: default, Classic, Clean

    [biblesupersearch_bible_list] - Displays a list of all Bibles available (even if not enabled)
        Attributes: 
        * verbose - Displays some extra columns on the list of Bibles (true/false)

    [biblesupersearch_downloads] - Displays the Bible downloads page
        Attributes:
        * verbose - Displays all Bibles, even if they are not downloadable. (true/false)


== Frequently Asked Questions ==
= How do I only enable certain Bibles? =
Go to the Settings page, and uncheck 'Enable All Bibles'
You will be given a list of Bibles to enable or disable individually.

= Please include the (ABC) Bible =
We only offer 'Shareable' Bibles.  These are Bibles that anyone can legally copy and redistribute, for non-commercial purposes, without needing permission from the publisher.
If you would like to use a proprietary Bible with Bible SuperSearch, you will need to install our API on your server, then properly license the text from the publisher.
Request the text in an Excel file, and the importer within the API can import it for you.

= How do I add more Bibles? =
First, you will need to install our API on your server.
Please see instructions below for details.
Then, use the Bible importer within the API to add the desired Bibles.

= How do I translate the user interface into my language? =
If you are able to provide us with a fluent translation, we will include it for FREE.
Please contact us for details. 

= How do I change the appearance of Bible SuperSearch? =
You can select a different skin (interface) in the settings.

Also, to make the software better match your WordPress theme, uncheck 'Override Styles'

= How do I get a custom skin (interface) developed? =
Please contact us directly.  https://www.biblesupersearch.com/contact/

= How do I run Bible SuperSearch entirely on my website? =
You can accomplish this by installing our API on your webiste.

Please see below for details.

= How do I install the Bible SuperSearch API? =
Install our API and run Bible SuperSearch entirely on your website.
The API can be downloaded here:

https://www.biblesupersearch.com/downloads/

Once installed, you will have to point this plugin to your API install.
Settings => Bible SuperSearch => Advanced => API URL => Insert the URL to your API in this box.

= How do I use the Audio Bible feature?

This requires installing the Bible SuperSearch API on your website; see above for details.

This also requires either audio Bible mp3 files and/or paid access to a Text-to-Speech API.
We currently support Narakeet and OpenAI. 

Once you have the API installed, you will need to enable Audio Bible under options, and then enable audio Bible 
on every Bible on which you want audio.  You will need to either upload the audio Bible files and/or set up a TTS API for the audio to work.

In this WordPress plugin, under Settings => Bibles, enable Audio Bible.

You will see "Listen" links on each verse or passage allowing you to listen to the text.

== Screenshots ==
1. Expanding Search Form - Contracted
1. Expanding Search Form - Expanded
1. Classic Search Form - User Friendly 2
1. Search Results
1. Reference Look Up
1. Parallel Bibles
1. Strong's Numbers with Hover Definitions
1. Strong's Number Search
1. Easy Text Copying, with Preset and Custom Options
1. Paragraph Display
1. Passage Display
1. Verse Display
1. Dialog: Emergency Bible Help (SOS)
1. Dialog: Getting Started with the Bible
1. Dialog: BSS Quick Start Guide
1. Dialog: Link to a Search
1. Dialog: Share Results
1. Dialog: Settings
1. Changing the Language
1. Dialog: Bible Downloads
1. Matching Options
1. Match All Words
1. Match Any Word
1. Match Words within 5 Verses (Verse Proximity)
1. Boolean Search
1. Boolean Search with Verse Proximity
1. Plugin Configs: General
1. Plugin Configs: Bibles
1. Plugin Configs: Advanced
1. Plugin Configs: Widgets

== Changelog ==

= 6.3.0
* UPGRADE NOTE: Books not found in any of the selected Bibles are now hidden from book lists, autocomplete and navigation. To always show all books, uncheck "Exclude Unavailable Books."
* UPGRADE NOTE: Links on verses and passages (Copy, Share, Context, etc.) now display as icons. To keep the text links, uncheck "Context Links as Icons."
* Added cross references, with user settings for display and format (requires API support; disabled by default)
* Added Strong's dictionary selection, with option to set the default dictionary (requires API support)
* Added Verse List, for collecting verses while browsing and searching
* Added optional Gospel button, showing Gospel verses or linking to another page
* Added option for SEO-friendly share links. Pages opened from these links show the passage or search in the page title.
* Added option to populate the Landing Passage(s) with Gospel verses
* Added Luvale as a display language
* API responses can now be cached by the browser. Check "Disable Cache" to prevent this.
* Added keyboard access to formatting and dialog buttons
* Added request field to the "Custom - User Friendly 2 with Book Selector" skin
* Fixed references not working when typed with long dashes, or with book names containing hyphens
* Fixed book names being treated as keyword searches in some cases
* Fixed arrow keys changing the chapter while typing in a form field
* Fixed current chapter link in navigation buttons showing the wrong book
* Fixed context links scrolling to top of the page instead of the Bible text
* Fixed duplicate headers in Verse as Passage display when using a single Bible
* Fixed style conflicts with some WordPress themes
* Fixed some security issues, including possible cross site scripting (XSS)

= 6.2.2
* Bugfix: Fixed non-existent default skin option
* Bugfix: Fixed potential file permission issue with templates

= 6.2.1
* Bugfix to support legacy PHP 7.3

= 6.2.0
* Added Audio Bible playback option
* Added configs for the audio Bible
* Misc bugfixes

= 6.1.1
* Fixed some security issues

= 6.1.0
* Settings page for the WordPress plugin has been completely rebuilt with a modern User Interface (UI).  
* Auto Scroll to Error message when No Results
* One-click Copy/share Bible verses
* Config to set Default Bibles by UI Language
* Option to require users to manually save their settings by pushing a button.
* Option to save user's selected Bibles into their settings.
* Option to disable language selection.
* Fixed issues with "Suppress Parallel Search"
* Fixed history dialog to not show repeats, but only show the most recent.
* Fixed history / book mark links when having the software on mutiple pages on a website.
* Fixed potential cross site scripting issue.
* Fixed broken pagination on advanced search
* Fixed random chapter / verse actual references not populating into form.
* Fixed results list / results count / pager showing in print mode.
* Fixed text labels on some skins not showing properly for long translation strings. 
* Cleaned up dialog buttons to position the same regardless of language.

= 6.0.1
* Fixed total breakage of side swipe buttons
* Fixed breakage when toggling from advanced to basic form.
* Fixed user configs not resetting
* Fixed max autocompletion options not working

= 6.0.0
** BREAKING CHANGES 
* PHP Version: 7.3 minimum
* WordPress Version: 5.0 minimum
* All CSS class names have been renamed to start with bss_
* Only exception are CSS class names already starting with bss_ or biblesupersearch_

= 5.7.0
* Added: Gospel verses to Bible Help/SOS dialog
* Fixed: form double submitting
* Fixed: Book matching not always working in English

= 5.6.25 
* Fixed PHP warnings on options page.

= 5.6.24 
* Fixed other PHP version specific bugs

= 5.6.23
* No longer dying out if main API cannot be reached.  This allows users to turn on the debug mode to see what's going on.

= 5.6.22
* Fixed issues with confirm dialogs not working in English
* Fixed buttons disappearing on side of screen on mobile

= 5.6.21
* Fixed translation issues on Bookmarks dialog

= 5.6.20
* Different CSS classes for each Bible text
* Config / User setting to show or hide parallel Bible errors.
* Preserve user config settings for next session (using Local Storage, not cookies)
* Config to show contextual help as inline or tooltip. 
* Bugfix: History showing blank items
* Bugfix: Bookmarks allowing blank items
* Bugfix: Fixed breakage of Previous chapter button / swipe

= 5.6.11
*** Emergency bugfix
* Default Bible was defaulting to boolean true, causing breakage when installing plugin for the first time.
* Existing WP sites not affected

= 5.6.10

* Added language option to use selected WP Site Language as the UI language, made this option the default language option.
* Added tabs to config page and organized config options better.
* Search results reference summary list
* Option to Limit Search to Reference only if manually selected
* Fixed and improved share dialog
** Added config to determine when to use the system share dialog (ie mobile) vs the generic share dialog.
** Added settings on dialog for including the link and formatting.
* Fixed "Verse as Passage Display" formatting in copy mode to be consistent with "Verse as Passage Display" in read mode.
* Fixed language fallback.  Previously, it would simply grab the first 2 charaters of the locale, resulting in erroneous selection.

* Added User Interface Language translations:
** Amharic
** Afrikaans
** Bengali
** Burmese / Myanmar
** Somali
** Tamil
** Telugu
** Tajiki / Tajik
** Uyghur

= 5.6.2
* Fixed default Bible on widget

= 5.6.1
** Updating Arabic with fluent translation.

= 5.6.0
* Added Languages:
** Albanian
** Arabic
** Bengali
** Burmese
** Dutch/Flemish
** Hausa
** Hebrew (Modern)
** Indonesian
** Gujarti
** Kannada
** Korean
** Marathi
** Nepali
** Persian
** Polish
** Punjabi
** Somali
** Swahili
** Tagalog
** Tajiki / Tajik (Bible only)
** Tamil (Bible only)
** Telugu (Bible only)
** Tibetan
** Turkish
** Urdu
** Uyghur
** Vietnamese
** Wolof

* Quick start links now reflect what form fields appear on the given skin.
    ** On Minimal forms, “Romans, searched for faith no longer appears under Basic Searches.
    ** On Browsing with Book Selector forms, only the Passage Retrieval and Formatting sections appear.

* Implemented RTL support for UI languages (we already supported this for Bibles)

= 5.5.1
* Emergency fix for Linux and other misc OS.

= 5.5.0
* Added bookmarks dialog
* History items now persist between page loads
* Config settings to control what languages show in language list
* Random chapter / Verse now repopulates URL/page title to returned item
* Shortcut aliases are now included (and translated) in the quick start dialog
* Side browsing buttons and configs
* Config to default search to landing reference if blank.
* New User Interface translations:
    * Portuguese
    * German
    * Thai

= 5.4.0
* Dialog improvements and better responsiveness
* Using native share dialog on mobile devices
* New history dialog
* Strong's hover tooltip improvements 
** Option to open via clicking
** Hover intent delay with configurable threshold
* Passage autocomplete  
* Touchscreen swipe to navigate between chapters and search 

= 5.3.0
* Added config to control maximum parallel Bibles based on screen width
* Added new 'Verse as Passage' display
* Hindi UI translation
* WP 6.4 support

= 5.2.9
* Fixed total breakage

= 5.2.6
* Added default text display option
* Added more debugging in attempt to fix misc bug

= 5.2.4
* Added advanced configs Scroll Top Padding and Debug
* WP 6.3 support
* Added custom select menus (these only appear in one custom interface)
* Fixed scrolling to scroll down to results when using paging/browsing buttons
* Fixed a bug in the navigation / hash parsing where having a . in a 
        book name was causing the book to not be found.

= 5.2.0 
* Added "Remove Bible" to paralell Bible selector
* Added ability to have multiple default Bibles
* Added descripive text for Strongs, Red Letter, Highlight and Italics
* Added UI language support: Latvian, Russian
* Bug fix: Capitalizing first letter in language name on UI.
* Bug fix: Clearing out certain form fields when using random chapter or verse.
* Misc bug other fixes.

= 5.1.2
* Fixed setting default Bible with single Bible selector when clearing form
* Added ability to specify Bible book list as part of locale translation file.
* Config to select Bible Book list langauge source - defaults to selected UI language

= 5.1.1 
* Adding ability to competely hide extra buttons
* Adding new custom interface
* Adding landing reference config

= 5.1.1 =
* Updated "How to Display Extra Buttons" config to completely hide these buttons.
* Adding new custom interface
* Adding landing passage config

= 5.1.0 =
* Improved Bible download page.
* Admin - now indicating which Bibles are intended for research only.
* New Interface: Browsing with Book Selector
* New Interface: Browsing with Book Selector, Horizontal Form
* Added UI language support: Chinese (Traditional and Simplifed)

= 5.0.2 =
* Improved error handling when AJAX calls fail
* Fixed bugs with the Advanced search

= 5.0.1 =
* Suppressed some experimental, unpublished functionality that was causing fatal errors on some webhosts
* Confirmed WordPress 6.0 support

= 5.0.0 =
* Added new format button options
* Added copy link dialog
* Added (instant) copy button
* Added selector for Bible list sorting
* Updated Spanish UI tranlation
* Bug fix: Share copy now using same alert dialog as EZ copy
* Bug fix: Better fix for the only one [biblesupersearch] shortcode error.

= 4.5.2 =
* Added format options for the copying text.
* Added Romanian UI translation
* Improvement: Added ability to toggle keyword highlighting.
* Improvement: Added 'Clear Form' button.
* Improvement: Displaying short name of Bibles with long name when in parallel mode.
* Improvement: Added clean URL for many search queries.
* Replaced paragraph toggle with paragraph / passage / verse selector (Stylable format buttons only).
* Bug fix: Replaced unicode icons with ones that display on mobile devices.
* Bug fix: Fixed ASV display issue {{selah
* Bug fix: Landing page wasn't saving when selecting NONE
* Bug fix: fixed some class naming issues likely to cause conflict with WP themes
* Bug fix: Using modern clipboard API when available.
* Bug fix: Start menu links doing search instead of pulling passage.
* Bug fix: Fixed missing config variable issue when initializing localization.
* Workaround to duplicate shortcode issue.

= 4.4.3 =
* Improvement: Share text format: put URL and title at the bottom.
* Fixed responsive issues on expanding form
* Fixed off-centered checkbox on the toggle buttons
* Fixed misc cross-browser issues
* Fixed issues when sending a request from a form/widget with a single request field to a form with both reference and search fields.
* Fixed clean URLs now working when using the expanding form.
* Bump WordPress support to 5.8.
* Confirmed working in PHP 8.0.

= 4.4.2 = 
* Fixed issues with RTL detection on Bibles
* Fixed poor documentation of plugin shortcodeds
* Fixed broken shortcode attributes

= 4.4.1 =
* Fixed breakage when advanced toggle disabled

= 4.4.0 =
* Added UI language option
* Added ability to display help / download dialog buttons separately from formatting buttons.
* Added 'Minimal with Parallel Bible' skin
* Added print button
* Added new Basic help dialog
* Added new share link dialog

= 4.3.3 =
* Bugfix: Fixed issues with responsiveness on the Bible SOS, Start, and Download dialogs
* Bugfix: Fixed display issues with Download button

= 4.3.2 =
* Bugfix: Fixed breakage in the 'limit search to' presets.  When one of the preset values were selected, it would revert to 'Passage(s) Listed Below (or above), with the passage set to 'value'
* Improved plugin description

= 4.3.1 =
* Bugfix: New download dialog breaks when requesting two or more Bibles, but leaving the last Bible selector empty.

= 4.3.0 =
* Added widget
* Added dialog for downloading Bibles
* Added Escape (ESC) to all dialogs
* Bugfix: Fixed Bible sort mapping

= 4.2.8 =
* Fixed total breakage / no display on EZ-Copy

= 4.2.7 = 
* Fixed Bible selected breakage on expanding form when contracting the form.

= 4.2.6 =
* Added download Bible limitation as a quick fix to download issues on shared hosting

= 4.2.5 = 
* Bugfix: Force refresh of statics data if previous load failed.

= 4.2.3 =
* Bugfix / Improvement: Statics are now loaded from the local cache, eliminating an AJAX call at page load.

= 4.2.2 =
* Bugfix: Fixed more issues with root URL affecting websites hosted on WordPress.com

= 4.2.1 =
* Bugfix: Fixed issue discovering root URL in the client software, affecting websites hosted on WordPress.com

= 4.2.0 =
* Added ability to group Bibles by language, and added a config for this to this WP plugin
* Added Bible SOS, Bible Start Guide dialogs
* Changed Strongs Definition dialogs to stay open longer, allowing a user to copy and paste the Strong's text

= 4.1.1 = 
* Fixed bug preventing the Bible selector from resizing responsivly 

= 4.1.0 =
* Added [biblesupersearch_downloads] shortcode for displaying a page from which to download Bibles
* Added more embedded shortcode documentation.

= 4.0.1 =
* Bugfix: Selection of book language now based on primary Bible

= 4.0.0 =
* Added: Expanding form
* Added: Inline Strong's Definitions - Displayed at top of search results when search includes Strong's number(s).
* Added: Disambiguation links - For when using the single request field but requesting something that could be either a keyword or a book of the Bible.
* Added: More config options and expanded config page into tabs.
* Added: Official release of our API source code.
* Bugfix: Fixed positioning of strongs dialog when inclosed in a positiioned element

= 2.7.7 =
* Bugfix: Fixed another issue with destination page options list

= 2.7.6 =
* Bugfix: Fixed a couple issues with destination page options list

= 2.7.5 =
* Bugfix: Fixed Internet Explorer issue causing passage field to be ignored
* Added Destination Page option

= 2.7.2 =
* Gutenberg editor support (quick fix)

= 2.7.1 =
* Bugfix: Fixed issues with Strong's dialogs causing breakage in Internet Explorer and Edge

= 2.7.0 =
* Added Strong's Numbers with definitions (KJV)
* Added support for Italicised words (KJV / RVG)
* Added support for Words of Christ in Red (KJV / RVG)
* Misc bugfixes

= 2.6.5 =
* Adding several new interfaces
* Misc bug fixes and formatting fixes

= 2.6.2 =
* Bugfix: checking custom API URL to make sure it's valid

= 2.6.1 =
* Bugfix: Allowing for cURL or allow_url_fopen for loading statics on options page

= 2.6.0 =
* Initial release of official WordPress plugin.
* Complete rebuild of legacy Bible SuperSearch (version 2.2.x) code.

== Upgrade Notice ==

= 2.6.1 =
Bugfix: Allowing for cURL or allow_url_fopen for loading statics

= 2.6.0 =
This version adds support for PHP 7+

