# Typo3 Extension :: Content statistics

Displays a chart with statistics about the content of the page it is placed on,
for example how many headings, images or links the page contains. Each category
is defined by a regular expression that is counted in the HTML of the page.

## Change log

> Not every version listed here has been released. Especially during larger restructurings, intermediate steps are listed as versions of their own, so that it stays clear how the finally released state was reached.

* 2.3.0 :: UPD: Chart.js updated from 4.5.0 to 4.6.2 (bug fixes only, for example responsive charts that did not grow back and chart spacing in doughnut and polar area charts). Version and license of the library are documented next to the file.
* 2.2.2 :: MTN: Uniform license header in all own PHP and JavaScript files, the license file is called `LICENSE.txt`. README restructured.
* 2.2.1 :: MTN: Translation files converted to XLIFF 1.2 (namespace, `target-language="de"`). Clearer plugin description, sheet "Common" renamed to "General", German spelling fixes ("Inhaltsstatistiken", "Statistikdiagramm").
* 2.2.0 :: UPD: Clearer plugin settings: "Maximum height" is now called "Height (pixels)" and is limited to 0 to 2000, the tooltip setting has a short label ("Total in tooltip"), and the height, hide zero values, tooltip and rule fields have help texts with examples. Checkboxes show the label "Enabled" and are off by default.
* 2.1.1 :: MTN: All extension metadata is in `composer.json` now; `ext_emconf.php` was removed (supported since TYPO3 14.2, also in classic mode). Added the PHP requirement (`^8.2`), keywords and a uniform description.
* 2.1.0 :: UPD: The settings are passed to the JavaScript as a data attribute instead of an inline script (a category name or rule containing `</script>` or quotes no longer breaks the page). The JavaScript no longer uses global variables, so several charts on one page and other scripts with the same variable names work. An invalid rule no longer stops the whole chart. Missing settings of old content elements get defaults. The plugin is now cacheable. The CSS class of the wrapper was corrected from `tx-conntent-statistics` to `tx-content-statistics`. **Breaking change for own templates:** the template receives only the variable `config` (JSON) instead of `chartType`, `categories`, `maxHeight`, `hideZeroValues` and `tooltipDisplaysSummary`.
* 2.0.1 :: FIX: Plugin registration uses the TYPO3 14.3 API (no deprecation). The settings are shown in an own tab "Common settings" instead of the core tab "Plugin". The unused field "Record storage page" was removed from the plugin. The plugin icon is registered as icon identifier.
* 2.0.0 :: UPD: Stable release. Compatible with TYPO3 14.3 (TYPO3 13 is no longer supported). Removed unused database table and empty TypoScript. Fixed plugin registration, FlexForm labels and the template. Added installation and usage instructions.

<details>
<summary>Older versions (before 2.0.0)</summary>

* 0.9.2 :: ADD: Add an optional "amount of" tooltip.
* 0.9.1 :: ADD: Add a hide "not founds" filter.
* 0.9.0 :: ADD: Start with beta version.

</details>

## Requirements

* TYPO3 14.3
* PHP 8.2 or newer

## Limitations

* The chart is created in the visitor's browser with JavaScript. Without JavaScript the chart stays empty.
* Only the HTML of the page body is counted, as the browser sees it. Content that is loaded later (for example by other scripts) may be missing.

## Installation

### Composer

```bash
composer require cylancer/cy_content_statistics
```

### Classic mode (without Composer)

1. Copy the extension to `typo3conf/ext/cy_content_statistics`.
2. Activate it in the backend under *Admin Tools > Extensions*.

### After the installation

1. Flush all caches.
2. Only when updating from a version before 2.0.0: open *Admin Tools > Maintenance > Analyze Database Structure*. The table `tx_cycontentstatistics_domain_model_flexforms` is no longer used and can be removed there.

No site set and no TypoScript are needed.

## Add the plugin to your website

| Plugin | Purpose |
| --- | --- |
| Statistics chart | Shows a chart with statistics about the content of the page it is placed on. |

1. Open the page where the chart should appear and click *Create new content element*.
2. Select the group **Content statistics** (German: *Inhaltsstatistiken*) and the element **Statistics chart** (German: *Statistikdiagramm*).
3. Open the tab **Common settings** (German: *Einstellungen*). It contains the sheets **General** and **Configuration**.
4. Save the content element and open the page in the frontend.

Several charts can be placed on the same page.

### Plugin settings: sheet "General"

| Setting | Description |
| --- | --- |
| Chart type | Bar, doughnut, line, polar area or radar chart. |
| Height (pixels) | Fixed height of the chart in pixels, from 0 to 2000. `0`: the height follows the width. Default: 250. |

### Plugin settings: sheet "Configuration"

| Setting | Description |
| --- | --- |
| Hide zero values | Categories without any hit are not shown in the chart. |
| Total in tooltip | The tooltip of a value also shows the total number of hits, for example "3 of 12". |
| Categories | One entry per category (see below). Add as many as needed. |

Each category consists of:

* **Category name**: Label shown in the chart.
* **Rule (regular expression)**: A regular expression that is counted in the HTML of the page. The number of matches is the value of the category.
* **Category color**: Color of the bar, segment or line.

## Using

### Rules

The rule is a JavaScript regular expression, applied globally (`g` flag) to the
HTML of the page (`document.body.innerHTML`). Do not enter delimiters such as
`/…/`. The rule is evaluated in the visitor's browser, so only elements that are
in the page body are counted.

Before counting, line breaks are removed, multiple spaces are reduced to one
space and `<script>` blocks are removed. An invalid rule counts as `0`; the
browser console shows a warning.

| Goal | Rule |
| --- | --- |
| Number of `h2` headings | `<h2[ >]` |
| Number of images | `<img[ >]` |
| Number of links | `<a [^>]*href=` |
| Number of paragraphs | `<p[ >]` |

### Caching

The element is cached. The counting happens in the visitor's browser, so the
chart always fits the current page.

### Chart library

The chart is drawn with [Chart.js](https://www.chartjs.org/) 4.6.2 (included, MIT license).
Version, source and license are documented in
`Resources/Public/JavaScript/chart.min.js.VERSION.txt` and `chart.min.js.LICENSE.md`.
