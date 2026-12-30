=== PriceWise - Measurement Price Calculator for WooCommerce ===
Contributors: devtonicstudios, hamzaafridi05
Tags: measurement price calculator, price calculator, product add ons, cost calculator, woocommerce
Requires at least: 5.8
Tested up to: 7.2
Stable tag: 2.0.9
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Measurement price calculator and product add ons for WooCommerce. Price by area, length, weight or quantity. Your formula sets the price live.

== Description ==

Some products do not have one price. Flooring goes by the square metre, fabric by the metre, glass by its size, topsoil by weight. So the product page says "contact us for a quote", and then you spend your evening answering emails about a 2 metre by 3 metre piece of ply.

PriceWise puts the calculator on the product page instead. The customer types in their measurements, length and width for example, and the price works out live from a formula you write once, like `length * width * 12`. They add it to the cart themselves.

The price is worked out again on your server when the item is added to the cart, so nobody can change it in the browser. It carries into the cart, the checkout and the order with the customer's numbers saved on the line, which is what your workshop actually needs to cut the job.

You write the formula one time. The plugin does the maths every time someone fills in the boxes.

The free version is the full price by formula calculator: number fields, your formula, a live price, and the WooCommerce cart. That covers pricing by area, by length, by weight, by quantity, or by any rule you can write down. PriceWise Pro adds measurement fields with real units and the product add ons side of it, which is dropdowns, checkboxes, swatches, file upload and the rest.

= See it working =

https://www.youtube.com/watch?v=6hxiXJDiUkk

The video shows PriceWise Pro. The free version works the same way with number fields and your formula, applied to all your products.

= What the free version does =

* Price by measurement with a formula. Ask for length and width and charge by area with `length * width * 12`. Ask for metres and charge per metre. Ask for kilos and charge per kilo. If you can write the rule down, the calculator can price it.
* Number fields. Ask the customer for length, width, quantity, guests, or any number you need.
* Write the formula once. Use your own field names with `+ - * / ( )` and the functions `round`, `ceil`, `floor`, `min`, `max`, `abs` and `if`. So `max(length * width * 12, 30)` charges by area but never drops below 30. And `ceil(length / 10) * 10` rounds up to whole units.
* Live price. The total moves as the customer types. No reload, no button to press.
* Checked on your server. The final price is worked out again at add to cart, so a customer cannot edit it in the browser dev tools.
* Into the cart and the order. The price and the numbers the customer entered are saved on the cart line, the checkout and the order.
* Any currency. The live price follows your WooCommerce currency settings, symbol on the left or the right, comma or dot separators, so it reads properly anywhere: Rs 1,234.50, 1.234,50 EUR, or $1,234.50.
* Your own words. Set the Add to Cart text, the Price label and the on screen messages in your language from Settings > Text & Labels. A .pot file is included for a full translation.
* Two layouts. Show every field together, or inline with no card so it blends into your theme.
* Colour controls, so it matches your store.
* Import and export, to move your calculators between sites as a file.
* Shows on all your products. One calculator, applied across the store.

= What you sell, and what goes in the boxes =

Underneath, all of these are the same thing: the number fields you decide to ask for, and one formula. None of it needs code. Find the one closest to your shop.

**Panel and sheet material.** Plywood, birch ply, hardwood faced ply, MDF, moisture resistant MDF, melamine faced chipboard, OSB, acrylic, perspex and polycarbonate, cut to size. Ask for a length and a width in millimetres, and a thickness, because 18mm board does not cost what 12mm costs. `length / 1000 * width / 1000 * 42` gives you the square metre price at 42 a metre, and the thickness sits on the same line with its own number.

**Glass, mirrors, worktops and countertops.** Width and height, plus thickness in mm, since 4mm float and 10mm toughened are not the same product. `max(width * height * 180, 45)` charges by the size but never goes below 45, so a small shelf does not come out at two pounds. Splashbacks and worksurfaces price the same way.

**Flooring and tiling.** Room width and room length, and however much waste you allow. `ceil(length * width * 1.1 / 2.2) * 38` turns a room into whole packs, at 2.2 square metres a pack, 38 a pack, with ten per cent spare. Laminate, vinyl, carpet, wall and floor tiles, resin and epoxy all work off the same shape.

**Wallpaper and wall murals.** Wall width and wall height, and the roll size you stock. `ceil(width / 0.52) * ceil(height / 10.05)` works out how many drops you get out of a standard roll and how many rolls that is, and a mural priced by the square metre is just width times height times your rate.

**Roofing, cladding, decking and insulation.** Sheets and boards by the square metre, where the thickness or the profile changes the rate. Decking goes by the board or by the area, whichever way you quote it. Roofing felt and membrane go by the roll, so ask for the run in metres and let the formula work out how many rolls that is.

**Fabric, upholstery, curtains and blinds.** Metres off the roll, or width by drop for a blind, a curtain or a shutter. Roll width matters, so ask for it and let the formula work out how many drops come out of a roll. Leather goes by the hide or the square foot on the same principle.

**Rope, cable, tube, timber and trim.** Anything off a reel or by the linear metre. One box in metres, one rate, done. Skirting, architrave, mouldings, guttering, garden edging and LED strip all take that same shape.

**Rubber, mesh and netting.** Sold by the metre off a roll, or by length and width for a cut sheet, with the grade or the gauge changing the rate.

**Covers and outdoor.** Tarpaulins, awnings and canopies, priced by width and drop with eyelets and hems added on top. Same maths as a banner, different trade.

**Topsoil, gravel, bark and firewood.** Bulk goods by weight or volume. A cubic metre figure or a kilo figure times your rate, with a minimum load written into the formula so a single bag is not worth the delivery. Sand, ballast, aggregate, ready mix concrete, compost and mulch all sit here.

**Signs, banners, print and graphics.** Width and height for the material, a quantity for the run, and the finishing on top: hemming, eyelets, lamination. Vinyl banners, canvas prints, stickers, labels, posters, business cards, vehicle graphics and vinyl wrap all price this way. Window film and tinting too.

**Steel, aluminium and foam.** Cut to size by length, or by length and width for a sheet, with a thickness or a gauge changing the rate.

**Bricks, blocks and paving.** Area in, packs or pallets out. The round up function does the awkward part, so you never sell three quarters of a pack.

**Fencing and gates.** Run length in metres, panel height, and whether posts and gravel boards are in the price. Railings and garden gates follow the same line.

**Work measured on site.** Cleaning by the room or the square metre. Painting and decorating by wall area. Rendering and plastering by the square metre. Landscaping and lawn care by area. Window cleaning by the window. Removals by item or van load.

**Per person and per day.** Catering and buffets by the head. Marquee, event and equipment hire by the day. Party packages by the guest. Coach and minibus hire. Workshops and classes by the seat.

**Food and dry goods by weight.** Coffee beans, loose tea, spices, bulk nuts, grains, animal feed. Paint and liquids by the litre.

If your product page currently says "contact us for a quote", this is the part that replaces it.

= Product add ons and extra product options =

People call this kind of thing different names depending on where they came from. Product add ons, product addons, extra product options, a product configurator. They all mean the same job: let the customer choose something on the product page, and have that choice change the price.

The free version does the **calculator** half. Number fields, your formula, a live price that the server checks. If the price depends on a measurement or a number the customer types in, free does that on its own and you do not need to buy anything.

PriceWise Pro does the **options** half. Dropdowns, radio buttons, checkboxes, colour and image swatches, sliders, file upload for artwork, date and booking fields, and optional paid add ons. Every option can carry its own price, a percentage, or its own line in the formula. That is the part that turns a calculator into a full product configurator.

Most shops end up needing both. A sign shop asks for a width and a height, and then asks what material, whether you want eyelets, and would you like to upload your artwork. The first part is free. The rest is Pro.

= Free vs Premium =

The free version is the formula based price calculator, applied to all your products. The premium version adds:

* Measurement fields with real units. Pick square metres, square feet, metres, kilos or litres instead of writing the formula yourself, with a waste percentage and round up to whole boxes or rolls.
* More field types. Dropdown, radio, checkbox, slider, file upload, date and booking, and optional add ons.
* Price tables. Price by a size band, or a size against quantity grid, which is the classic print shop pricing table.
* PDF quotes. A clean, branded PDF on every order, attached to the order email if you want it.
* More control. Show and hide field rules, colour and image swatches, the step by step layout, per product and per category targeting, editing a configured item from the cart, and order email alerts.

[See what PriceWise Pro adds](https://devtonicstudios.com/pricewise-pro/), or [open the live calculators](https://devtonicstudios.com/pricewise-demos/) and use them yourself. They are working calculators on a real shop, not screenshots.

= How it works =

1. Install and activate PriceWise.
2. Go to PriceWise > Add Calculator.
3. Add your number fields, length and width for example, and write the formula, `length * width * 12` for example.
4. Save. The calculator shows on your WooCommerce products and the price moves as customers type.

= Privacy =

PriceWise does not send any data to outside services. Every calculation runs on your own server, and the free plugin makes no external connections.

== Installation ==

= Requirements =

* WordPress 5.8 or newer
* PHP 7.4 or newer
* WooCommerce 5.0 or newer, for the cart price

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

Yes. In the free version you do it with a formula: add length and width fields and write `length * width * 12` to charge 12 per square metre. The same idea works per metre, per kilo, per litre or per person. PriceWise Pro adds measurement fields where you just pick the unit, plus a waste percentage and round up to whole boxes or rolls.

= Is this a product add ons or extra product options plugin? =

Partly, and it is worth being straight about which part. The free version is the price calculator: number fields and a formula that work out the price live. PriceWise Pro is the product add ons and extra product options side, with dropdowns, checkboxes, radio buttons, swatches, file upload, date pickers and other choosable extras that change the price. If you only need to price by a measurement or a number the customer enters, free does that on its own.

= Can I use it as a WooCommerce product configurator? =

That is what Pro is for. A configurator is really just options plus a price that reacts to them, which is dropdowns, swatches, show and hide rules and a step by step layout. The free version handles the measurement side of a configurator, so if your product is built purely on sizes, free is enough.

= What is free, and what is premium? =

Free gives you formula based price calculators with a live, server checked price, applied to all your products, in any currency and any language, with import and export. Premium adds measurement fields with units, more field types including dropdown, file upload, date and add ons, price tables, PDF quotes, and per product or per category targeting.

= Do I need to know code? =

No. You write a plain formula using your field names, like `length * width * 12`. There are buttons for round, min, max and if, so you do not have to remember them.

= Can a customer fake the price in their browser? =

No. The price shown live is for the customer, but the real price is worked out again on your server when the item goes into the cart. The browser's number is never trusted.

= Does it work in my currency? =

Yes. The price follows your WooCommerce currency format, the symbol position and the decimal and thousands separators, so it reads correctly in any country. The cart and the order use the same format.

= Can I translate the words customers see? =

Yes, two ways. Open Settings > Text & Labels and type the button text, the Price label and the messages in your own language, with no translator plugin needed. Or translate the whole plugin with the included .pot file using something like Loco Translate or Poedit.

= Will it work with my theme? =

It works with standard WooCommerce product pages, and it is tested on common themes like Storefront, Astra and GeneratePress. If your theme heavily overrides the product page you may need to place the calculator with a shortcode.

= Can I move my calculators to another site? =

Yes. Export your calculators to a file on one site and import them on another.

= Does it need WooCommerce? =

Yes. PriceWise is built for WooCommerce. It puts the calculated price into the WooCommerce cart and order, so WooCommerce needs to be installed and active.

= My calculator isn't showing on the product page. Why? =

Two things to check: the calculator needs at least one field added, and the WooCommerce product needs a regular price set.

== Screenshots ==

1. The customer types the room size and the price updates live on the product page.
2. The same calculator on a phone, here in a glass shop, a print shop and a tent rental shop.
3. The calculator builder. Add the number fields you want to ask for.
4. Write the formula once using your field names. There are buttons for round, min, max, if and the rest.
5. The price and every number the customer typed are saved in the WooCommerce order.
6. Pick the colors that match your store. Every word the customer sees can be in your own language too.

== Changelog ==

= 2.0.9 - 2026-12-29 =
* Fix - PayPal's button on the product page (WooCommerce PayPal Payments) works with your calculator: it charges the price the calculator shows, and the order keeps the customer's numbers.
* Fix - Safer basket prices: a product with a calculator needs a price from it, whichever plugin puts the product in the basket. Bundles, subscriptions and products your shop adds by its own code work as before, and "Always Enabled" still lets a product in without the calculator.
* Fix - A theme's own second button in the cart form, such as "Buy now", takes the customer's numbers along.
* Fix - "Order again" in My Account asks for the calculator to be filled in again, so the price is always the calculator's.
* Tweak - The PayPal button on a product page waits until the calculator is filled in, like Add to Cart, and a click on it before that shows what is missing.

= 2.0.8 - 2026-12-07 =
* Fix: prices keep working on product pages served from a page cache (LiteSpeed, WP Rocket, a host's own cache) or left open in a tab. The price request carried a security code that runs out after 12 to 24 hours, while a cache can serve the same page for a week, so the price stopped following the customer's numbers, or never showed, until the cache was cleared. The price needs no code now, and an old page fetches a fresh one before Add to Cart needs it.
* Fix: on such an old page, Add to Cart could put the product in the basket without the customer's numbers, at its plain shop price. The numbers are always kept now; a logged-in customer whose page ran out is asked to refresh it instead.
* Fix: Add to Cart is checked on your server as well as on the page. A product with a calculator goes into the basket only at the price worked out from that calculator's own boxes, with every required box filled. A request made by hand can no longer add it at its plain shop price, leave a box out, add a box of its own, send a number outside a box's limits or below zero, or set the product's base price. Shops that set Add to Cart to Always Enabled keep that choice.
* Fix: on a variable product, Add to Cart could leave the customer's numbers behind on themes with their own quantity buttons in the cart form (StoreWise is one), so the product went into the basket at the variation's own price. The calculator now finds the real Add to Cart button.
* Fix: a live price that cannot be loaded says so under the calculator.
* Fix: a box label that ends in "?" or ":" no longer gets a second mark in the cart, checkout, order and emails: "How many sheets: 2", not "How many sheets?: 2".
* Fix: a number box has one border, also on themes that give every input their own border (it showed a box inside a box).
* Fix: Add to Cart, switched off until the calculator is filled, reads clearly: a flat light fill made from your calculator's own colours, where it was faded to half strength.
* Fix: Usage Reports keep nothing about who asked for a price. A recorded calculation no longer carries the visitor's internet address, browser, user account or login session; the reports only ever counted calculations and their prices, so they show the same. Rows recorded before keep their counts and prices, and the visitor details in them are cleared once when the update runs.
* Tweak: the product page no longer prints your formula in its code, and the price answer shows it to your own staff only, so your costs and margins stay yours.
* Tweak: two new texts under Settings > Text & Labels: "Price could not be loaded" and "Page open too long".
* Tweak: ready for PHP 8.5: the calculator import no longer calls a function PHP 8.5 deprecates.
* Tweak: tested with WooCommerce 11.4.

= 2.0.7 - 2026-10-17 =
* Fix: the calculator showed a price before every required box was filled. An empty box counted as 1 in the formula, so a 4 by 5 metre floor at $12.50 a square metre showed $50.00 with only the width typed, then jumped to $250.00 once the length was typed. The price now waits until every required box is filled, the "1 of 2 required fields complete" line says what is left, and the server gives no price for a half-filled calculator either. Shops that set Add to Cart to Always Enabled still show the price straight away, because their customer can buy at it. A filled-in calculator, the basket and the order are priced exactly as before.
* Tweak: until the price is ready, the total shows a dash instead of $0.00. Inline and one-box calculators, which have no required-fields line, show "Add more options to see pricing" there; you can change the words in Settings > Text & Labels.

= 2.0.6 - 2026-10-17 =
* Fix: words stay readable whatever colours you pick. The price and the words in the footer, the cost list, the title and the Add to Cart label are checked against the colour behind them and made darker or lighter only where they could not be read (with StoreWise's starter colours the footer words were dark on dark, and the purple price was faint on the light purple footer).
* Tweak: the Global Calculator choice no longer says it works "via shortcode". It shows on every product in your shop.
* Tweak: the Documentation buttons open the PriceWise help pages directly.
* Fix: saving Settings > Design switched the hover animation and the card shadow off, because the Design tab has no box for either. A save now keeps them as they were.
* Tweak: tested with WooCommerce 11.2.

= 2.0.5 - 2026-09-27 =
* Fix: with DiscountWise running, the basket charged the product's own price instead of the calculator's price, for example a sign priced at $740 went in at $166.50. The calculator's price now always reaches the basket and the order.
* New: works with DiscountWise 1.0.1. A percentage, amount or bulk (quantity) discount comes off the finished calculated price, and the calculator shows it as its own Discount line with the price the basket will charge. The price follows the quantity box, so a bulk discount shows before Add to Cart.
* Tweak: a minus amount in the price breakdown is written the way WooCommerce writes it, -$74.00.

= 2.0.4 - 2026-09-24 =
* Fix: pressing Enter in a number box hid that box when the calculator shows every field in one card or inline. Enter now works the price out and every box stays on screen.
* Fix: the price did not always update after Backspace or fast typing. A change made while the last price was still loading was dropped, so the old price stayed on screen. It is now priced as soon as that answer is back.
* Fix: a box left on a number below its own minimum, like a 0 when the minimum is 1, counted as filled, so the calculator said "All required fields filled" before anything was typed. It now counts as empty until a real size is typed.
* Fix: typing a number could turn it into a different one. With a minimum of 10, typing 50 gave 100, because the 5 was pulled up to 10 while it was still being typed. The minimum is now applied when you leave the box.
* Fix: when the price cannot be worked out, the old price no longer stays on screen.

= 2.0.3 - 2026-09-16 =
* Fix: the Add Field button in the field editor did nothing. Saving a new field stopped on a script error, so no field could be added to a calculator. Fields now save as they should.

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

= 2.0.9 =
Important if your product pages show a PayPal button: it now charges the price from your calculator. Safer basket prices for every payment button.

= 2.0.8 =
Prices keep working on cached product pages, and Add to Cart is checked on your server, so a calculator product never goes into the basket at its plain shop price. Usage Reports keep nothing about visitors. Your calculators and settings are untouched.

= 2.0.7 =
The price now waits until every required box is filled, so customers no longer see a part price that changes as they type. Your calculators and settings are untouched.

= 2.0.6 =
Words on the calculator stay readable whatever colours you pick, and saving Design keeps the hover animation and card shadow. Your calculators and settings are untouched.

= 2.0.5 =
Works with DiscountWise: its discounts now come off the calculated price, on the product page and in the basket alike. Your calculators and settings are untouched.

= 2.0.4 =
Fixes number boxes in the all-in-one and inline layouts: Enter no longer hides a box, the price updates after Backspace, and a 0 below the minimum no longer counts as filled. Your calculators and settings are untouched.

= 2.0.3 =
Fixes the Add Field button in the field editor, which did nothing when you saved a new field. Your calculators and settings are untouched.

= 2.0.2 =
The admin menu is now called PriceWise instead of Calculator Pro. Your calculators and settings are untouched.

= 2.0.1 =
Compatibility update: tested with WordPress 7.0.

= 2.0.0 =
Rebuilt engine with formula functions (round, min, max, if), server-checked pricing, full currency formatting, and an any-language Text & Labels tab. Your existing calculators and settings are kept.
