=== PriceWise - Measurement Price Calculator & Price by Formula for WooCommerce ===
Contributors: devtonicstudios, hamzaafridi05
Tags: measurement price calculator, price calculator, cost calculator, price by formula, woocommerce
Requires at least: 5.8
Tested up to: 7.1
Stable tag: 2.0.2
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Measurement price calculator for WooCommerce. Price by area, length, weight, or quantity. Customers enter sizes, your formula sets the price live.

== Description ==

PriceWise is a measurement price calculator for WooCommerce. Some products don't have one fixed price. Flooring is sold by the square metre, fabric by the metre, glass by its size, topsoil by weight. Normally the customer has to email you for a quote.

PriceWise puts a price calculator on your WooCommerce product page instead. The customer types in their measurements, length and width for example, and the price works out live from a formula you write once, like `length * width * 12`. The price is then recalculated on your server at add-to-cart, so it can't be changed in the browser, and it carries into the cart, checkout, and the order with the customer's numbers saved.

You write the formula one time. The plugin does the maths every time someone fills in the fields.

The free version is the full price-by-formula calculator: number fields, your formula, a live price, and the WooCommerce cart integration. So you can price by area (length times width), by length, by weight, by quantity, or by any rule you can write as a formula. PriceWise Pro adds dedicated measurement fields with real units, plus extra product options like dropdowns, checkboxes, and file upload.

= What the free version does =

* **Price by measurement with a formula**: ask for length and width and charge by area (`length * width * 12`), ask for metres and charge per metre, ask for kilos and charge per kilo. If you can write the rule, the calculator can price it.
* **Number fields**: ask the customer for length, width, quantity, guests, or any number.
* **Write a formula once**: use your field names with `+ - * / ( )` and the functions `round`, `ceil`, `floor`, `min`, `max`, `abs`, and `if`. Example: `max(length * width * 12, 30)` charges by area but never less than 30. Another: `ceil(length / 10) * 10` rounds up to whole units.
* **Live price**: the total updates as the customer types. No page reload, no button to press.
* **Checked on your server**: the final price is worked out again on the server at add-to-cart, so a customer can't edit it in the browser dev tools.
* **Into the cart and order**: the price and the numbers the customer entered are saved on the cart line, the checkout, and the order.
* **Any currency**: the live price follows your WooCommerce currency settings (symbol on the left or right, comma or dot separators), so it reads correctly anywhere: Rs 1,234.50, 1.234,50 €, or $1,234.50.
* **Your own words**: set the Add to Cart text, the Price label, and the on-screen messages in your language from Settings > Text & Labels. A .pot file is included for full translation.
* **Two layouts**: show every field together (all-in-one), or inline with no card so it blends into your theme.
* **Colour controls**: match the calculator to your store's colours.
* **Import / export**: move your calculators between sites as a file.
* **Shows on all products**: one calculator, applied across your WooCommerce store.

= Who uses it =

PriceWise fits any product or service where the price depends on a measurement or a number the customer gives you. Here are real examples, grouped by how you charge.

**Priced by area (length times width):**
Flooring, laminate, vinyl, and carpet. Wall and floor tiles. Glass, mirrors, acrylic, perspex, and polycarbonate cut to size. Plywood, MDF, and melamine faced chipboard cut to size. Kitchen worktops. Artificial grass and turf. Decking, cladding, and roofing sheets. Wallpaper and wall murals. Roller blinds and curtains (width by drop). Banners and large-format printing. Window film and tinting. Insulation. Resin and epoxy flooring.

**Priced by length (per metre, foot, or yard):**
Fabric, upholstery, and dressmaking textiles. Rope, cord, cable, wire, and chain. Ribbon, trim, and braid. Pipe, tube, and hose. Timber, mouldings, and skirting board. Fencing, railings, and gates. Guttering and garden edging. LED strip and tape lighting. Vinyl and signage rolls.

**Priced by weight or volume:**
Topsoil, soil, compost, bark, and mulch. Sand, gravel, ballast, and aggregate. Ready-mix concrete. Firewood and logs. Coffee beans, loose tea, and spices. Bulk nuts, grains, and dry goods. Animal feed. Paint and liquids by the litre.

**Priced by quantity or batch:**
Business cards, flyers, leaflets, and posters. Stickers, labels, and vinyl signs. Invitations and stationery. Bricks, blocks, and pavers. Custom apparel and promotional items by run size. Any product with a per-unit rate or a minimum order.

**Priced per person or per day:**
Catering and buffets (per head). Marquee, event, and equipment hire (per day). Party packages (per guest). Coach and minibus hire. Workshops and classes (per seat).

**Trade and services priced by a measure:**
Steel, aluminium, foam, and sheet materials cut to size. Cleaning (per room or per square metre). Painting and decorating (by wall area). Landscaping and lawn care (per square metre). Window cleaning (per window). House removals (by item or van load).

In the free version the customer types the numbers, for example length, width, quantity, or guests, and your formula turns them into the price.

= What each trade puts in the boxes =

Every one of these is the same thing underneath: the number fields you decide to ask for, and one formula. Nothing here needs code.

**Panel and sheet material shops.** Plywood, birch ply, hardwood faced ply, MDF, moisture resistant MDF, melamine faced chipboard, OSB, acrylic, perspex, and polycarbonate, all cut to size. Ask for a length and a width in millimetres, and a thickness, because 18mm board does not cost what 12mm costs. `length / 1000 * width / 1000 * 42` gives you the square metre price at 42 a metre, and the thickness sits in the same line as its own number.

**Glass, mirrors, and worktops.** Width and height, plus thickness in mm, since 4mm float and 10mm toughened are not the same product. `max(width * height * 180, 45)` charges by the size but never drops below 45, so a small shelf does not come out at two pounds.

**Flooring and tiling.** Room width and room length, and however much waste you allow. `ceil(length * width * 1.1 / 2.2) * 38` turns a room into whole packs, at 2.2 square metres a pack, 38 a pack, with ten per cent spare.

**Roofing, cladding, and insulation.** Boards and sheets sold by the square metre, where the thickness or the profile changes the rate. Sheet length times the number of sheets works the same way.

**Fabric, upholstery, and curtains.** Metres off the roll, or width by drop for a blind or a curtain. Roll width matters, so ask for it and let the formula work out how many drops come out of a roll.

**Rope, cable, tube, and timber.** Anything sold off a reel or by the linear metre. One box in metres, one rate, done. Skirting, mouldings, guttering, and LED strip all take the same shape.

**Topsoil, gravel, bark, and firewood.** Bulk goods by weight or volume. A cubic metre figure or a kilo figure times your rate, and a minimum load written into the formula.

**Signs, banners, posters, and print.** Width and height for the material, a quantity for the run, and the finishing on top: hemming, eyelets, lamination. Stickers and vehicle graphics price the same way.

**Steel, aluminium, and foam.** Cut to size by length, or by length and width for a sheet, with a thickness or a gauge changing the rate.

**Work measured on site.** Cleaning by the room or the square metre, painting by wall area, landscaping by the square metre, window cleaning by the window, catering by the head, hire by the day.

If you sell made to measure and your product page currently says "contact us for a quote", this is the part that replaces it.

= Free vs Premium =

The free version is the formula-based price calculator, applied to all your products. The premium version adds:

* **Dedicated measurement fields**: pick a unit (square metres, square feet, metres, kilos, litres) instead of writing the formula yourself, with a waste percentage and round-up to whole boxes or rolls.
* **More field types**: dropdown, radio, checkbox, slider, file upload, date / booking, and optional add-ons.
* **Price tables**: price by a size band, or a size by quantity grid (the classic print-shop pricing table).
* **PDF quotes**: a clean, branded PDF on every order, optionally attached to the order email.
* **More control**: show/hide field rules, colour and image swatches, the step-by-step layout, per-product and per-category targeting, editing a configured item from the cart, and order-email alerts.

[See what PriceWise Pro adds](https://devtonicstudios.com/pricewise-pro/), or [try the live calculators first](https://devtonicstudios.com/pricewise-demos/). They are real working calculators, not pictures.

= How it works =

1. Install and activate PriceWise.
2. Go to PriceWise > Add Calculator.
3. Add your number fields (for example `length` and `width`) and write the formula (for example `length * width * 12`).
4. Save. The calculator shows on your WooCommerce products, and the price updates as customers type.

= Privacy =

PriceWise does not send any data to outside services. Every calculation runs on your own server, and the free plugin makes no external connections.

== Installation ==

= Requirements =

* WordPress 5.8 or newer
* PHP 7.4 or newer
* WooCommerce 5.0 or newer (for the cart price)

= Install from your dashboard =

1. Go to Plugins > Add New.
2. Search for "PriceWise measurement price calculator".
3. Click Install Now, then Activate.

= Install manually =

1. Download the plugin zip.
2. Go to Plugins > Add New > Upload Plugin.
3. Choose the zip, click Install Now, then Activate.

= After activating =

1. Go to PriceWise > Add Calculator.
2. Add your number fields and write the formula.
3. Save, then open one of your products to see the live price.

== Frequently Asked Questions ==

= Can it price by square metre, or by other measurements? =

Yes. In the free version you do it with a formula: add `length` and `width` fields and write `length * width * 12` to charge 12 per square metre. The same idea works per metre, per kilo, per litre, or per person. PriceWise Pro adds dedicated measurement fields where you just pick the unit, plus a waste percentage and round-up to whole boxes or rolls.

= What is free, and what is premium? =

Free gives you formula-based price calculators with a live, server-checked price, applied to all your products, in any currency and any language, with import/export. Premium adds dedicated measurement fields with units, more field types (dropdown, file upload, date, add-ons, and more), price tables, PDF quotes, and per-product or per-category targeting. [Full comparison and pricing](https://devtonicstudios.com/pricewise-pro/).

= Do I need to know code? =

No. You write a plain formula using your field names, like `length * width * 12`. There are buttons for round, min, max and if, so you don't have to remember them.

= Can a customer fake the price in their browser? =

No. The price shown live is for the customer, but the real price is worked out again on your server when the item is added to the cart. The browser's number is never trusted.

= Is this a product add-ons or extra product options plugin? =

The premium version is. The free version is the price calculator: number fields and a formula that work out the price live. PriceWise Pro adds product add-ons and extra product options, including dropdowns, checkboxes, radio buttons, file upload, date pickers, and other choosable extras that change the price. If you only need to price by a measurement or a number the customer enters, the free version does that on its own. [See the add-on field types in action](https://devtonicstudios.com/pricewise-demos/).

= Does it work in my currency? =

Yes. The price follows your WooCommerce currency format (the symbol position and the decimal and thousands separators), so it reads correctly in any country. The cart and order use the same format.

= Can I translate the words customers see? =

Yes, two ways. Open Settings > Text & Labels and type the button text, Price label, and messages in your own language, with no translator plugin needed. Or translate the whole plugin with the included .pot file using a tool like Loco Translate or Poedit.

= Will it work with my theme? =

It works with standard WooCommerce product pages. It's tested on common themes like Storefront, Astra, and GeneratePress. If your theme heavily overrides the product page, you may need to place the calculator with a shortcode.

= Can I move my calculators to another site? =

Yes. Export your calculators to a file on one site and import them on another.

= Does it need WooCommerce? =

Yes. PriceWise is built for WooCommerce. It puts the calculated price into the WooCommerce cart and order, so WooCommerce needs to be installed and active.

= My calculator isn't showing on the product page. Why? =

Two things to check: the calculator needs at least one field added, and the WooCommerce product needs a regular price set.

== Screenshots ==

1. A customer types the length and width they need, and the price updates on the product page.
2. The same calculator on a phone. It goes on any WooCommerce product page.
3. The calculator builder. Add the number fields you want to ask for, here length and width.
4. Write the formula once using your field names. There are buttons for round, min, max, if and the rest.
5. The price and the numbers the customer entered go through to the WooCommerce cart.
6. Set every word the customer sees in your own language, with no translator plugin needed.
7. PriceWise Pro: a price table that reads a size against a quantity, with material choices, paid add-ons and artwork upload.
8. PriceWise Pro: a measurement field that works out the area, adds a waste percentage and rounds up to whole boxes.
9. PriceWise Pro: dropdowns and radio buttons where every option carries its own price, shown one step at a time.
10. PriceWise Pro: an itemised breakdown that shows the price, the setup fee and the total separately.

== Changelog ==

= 2.0.2 - 2026-08-30 =
* Fix: the admin menu was still called "Calculator Pro". It is now called PriceWise, so it matches the plugin name and the setup steps on this page.
* Fix: a fresh install built its example calculator with a dropdown field, which is a premium field type, so the example arrived asking for a "Size" with nothing to choose from. The example is now a working price by area calculator with a Length and a Width box.
* Fix: the plugin's own admin screens lost their styling on any site not running in English. The stylesheets were tied to the translated menu title, so on a German or French site they never loaded and the pages came out unstyled.
* New screenshots. Six of the free version doing its job, including the calculator on a real product page and on a phone, then four of PriceWise Pro so you can see what the paid version adds. Every Pro one says so in its caption.
* Tested with WordPress 7.1 and WooCommerce 11.0.

= 2.0.1 - 2026-06-19 =
* Tested and confirmed compatible with WordPress 7.0.

= 2.0.0 - 2026-06-08 =
* Rebuilt on a new engine shared with the premium version.
* New: formula functions `round`, `ceil`, `floor`, `min`, `max`, `abs`, and `if`. For example, `max(area * 50, 30)` charges by area but never less than 30.
* New: the live price is re-checked on your server at add-to-cart, so it can't be changed in the browser.
* New: full currency formatting (symbol position, comma or dot separators) on the live price, the cart, and the order.
* New: set the Add to Cart text, the Price label, and messages in your own language from Settings > Text & Labels.
* New: two layouts, all-in-one and inline.
* Improved: faster admin and a smaller, cleaner build. Tested with WooCommerce HPOS and the block-based cart.
* Your existing calculators and settings from 1.0.0 are kept.

= 1.0.0 - 2025-01-27 =
* Initial release: number-field price calculators with a live price and WooCommerce cart integration.

== Upgrade Notice ==

= 2.0.2 =
The admin menu is now called PriceWise instead of Calculator Pro. Your calculators and settings are untouched.

= 2.0.1 =
Compatibility update: tested with WordPress 7.0.

= 2.0.0 =
Rebuilt engine with formula functions (round, min, max, if), server-checked pricing, full currency formatting, and an any-language Text & Labels tab. Your existing calculators and settings are kept.
