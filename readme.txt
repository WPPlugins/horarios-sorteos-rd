=== Horarios de Sorteos y Loterias RD ===
Contributors: developerdvs
Tags: horarios, loteria, tabla, shortcode, informacion
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A responsive, informational table with the draw times of Dominican Republic lotteries, added to any page with one shortcode.

== Description ==

**Horarios de Sorteos y Loterias RD** adds a clean, responsive table to your site with the usual draw times of the main lotteries in the Dominican Republic: Lotería Nacional, Leidsa, Loteka, Lotería Real, La Primera and LoteDom. The table itself is displayed in Spanish, the language of its audience.

It is a purely informational tool. The plugin **does not sell tickets, does not take bets, does not show predictions and does not process payments**. It only prints a schedule table.

= How to use it =

Add this shortcode to any post, page or text widget:

`[horarios_loterias_rd]`

To show a single lottery, pass its identifier:

`[horarios_loterias_rd loteria="leidsa"]`

Available identifiers: `loteria-nacional`, `leidsa`, `loteka`, `loto-real`, `la-primera`, `lotedom`.

You can also force the theme for one shortcode with `tema="claro"` (light) or `tema="oscuro"` (dark).

= Features =

* Accessible table with row and column headers that scrolls horizontally on small screens.
* Light or dark theme, chosen under Settings > Horarios Loterias.
* Works 100% locally: no calls to external services, no third-party scripts or fonts, no cookies and no tracking.
* Minimal CSS, loaded only on pages where the shortcode is used.
* A `hsrd_schedule` filter so a developer can correct or extend the schedule without editing the plugin.

= Where the draw times come from =

The draw times are bundled with the plugin and reflect the usual times published by each lottery. They can change on public holidays and for special draws, and the table says so in a note. To look up the results of each draw you can visit an independent information portal such as [Loterías Dominicanas](https://loteriasdominiicanas.com).

= Optional attribution link =

The settings page has a checkbox to show the text "Datos informativos por LoteriasDominiicanas.com" under the table. It is **off by default**: the plugin adds no link to your site unless you turn it on.

== Installation ==

1. Upload the `horarios-sorteos-rd` folder to `/wp-content/plugins/`, or install the plugin from Plugins > Add New.
2. Activate the plugin on the Plugins screen.
3. Optional: go to Settings > Horarios Loterias to choose the light or dark theme.
4. Insert `[horarios_loterias_rd]` wherever you want the table to appear.

== Frequently Asked Questions ==

= Does the plugin sell tickets or allow betting? =

No. It only shows a schedule table. There is no ticket purchase, betting, payment or prediction feature.

= Does it connect to any external service? =

No. The draw times are stored inside the plugin and no remote request is made. It does not load third-party scripts, fonts or images either.

= Does it show the draw results? =

No, only the draw times. For the numbers of each day you can check each lottery's own website or an information portal such as [Loterías Dominicanas](https://loteriasdominiicanas.com).

= What happens if a lottery changes its draw time? =

Draw times are updated with new versions of the plugin. If you need to correct one sooner, a developer can do it with the `hsrd_schedule` filter.

= Does the plugin add links to my site? =

Not by default. There is an optional attribution link that appears only if you tick the checkbox in the settings.

= Is this an official plugin of any lottery? =

No. It is an independent tool and is not affiliated with any lottery or public body.

== Screenshots ==

1. Schedule table with the light theme.
2. Schedule table with the dark theme.

== Changelog ==

= 1.0.0 =
* First release: `[horarios_loterias_rd]` shortcode, light and dark themes, optional attribution link.

== Upgrade Notice ==

= 1.0.0 =
First release.
