=== PriceWise Calculator Pro – Extra Product Options for WooCommerce ===
Contributors: devtonicstudios, hamzaafridi05
Donate link: https://devtonicstudios.com/about-us/
Tags: woocommerce price calculator, price calculator, extra product options, product addons, cost calculator
Requires at least: 5.8
Tested up to: 6.9
Stable tag: 1.0.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A free WooCommerce price calculator plugin. Customers enter their measurements or quantities, and the price updates on the spot. Great for flooring, fabric, printing, glass cutting, fencing, and similar stores.

== Description ==

**PriceWise Calculator Pro** lets you add a price calculator directly on your WooCommerce product pages.

Your customers type in things like length, width, or quantity — and the price updates right away without any page reload. You write the formula once, and the plugin does the math automatically every time someone fills in the fields.

This is really useful if you sell products where the price changes based on size or amount. Think flooring sold by the square meter, fabric sold by the yard, printing priced by dimensions, glass cut to order, or fencing quoted by the meter. Instead of asking customers to email you for a quote, they can see the price instantly on the product page and just add to cart.

= Why people use PriceWise instead of other plugins =

Most WooCommerce product options plugins let you add extra fields to a product page. That is useful, but those fields do not change the price.

PriceWise is different because you write a formula. So if a customer enters a length of 5 and a width of 3, and your formula is `length * width * rate`, the price updates to show the correct total right away. The customer sees exactly what they will pay before adding to cart. No back and forth, no custom quotes needed.

= Free Version Features =

* **Number input fields** — customers can type in any number, like a length, width, quantity, or any measurement you need
* **Custom pricing formulas** — write simple math using your field names, like `length * width * 12` or `quantity * rate`
* **Live price updates** — the price recalculates instantly as the customer types, no button click needed
* **Works on all products** — the calculator automatically shows up on every WooCommerce product page
* **WooCommerce integration** — the calculated price goes into the cart, checkout, and order details correctly
* **15+ color options** — change the colors to match your store using a simple visual color picker
* **Works on mobile** — looks good and works properly on phones and tablets
* **Translation ready** — includes a .pot file so you can translate it into any language

= Premium Version Features =

The free version covers the basics well. If you need more, the Premium version adds:

* **More field types** — dropdowns, radio buttons, checkboxes, sliders, file uploads, and text fields
* **Per-product assignment** — show different calculators on different products
* **Category assignment** — apply a calculator to a whole product category at once
* **Multi-step calculators** — split a long form into steps so it feels easier for customers
* **Advanced formulas** — add conditions and more complex logic to your pricing
* **Email support** — get help directly from our team
* **Regular updates** — new features added over time

[Upgrade to Premium](https://devtonicstudios.com/pricewise-pro/) | [View Documentation](https://devtonicstudios.com/pricewise-calculator-documentation/)

= See it working =

https://www.youtube.com/watch?v=zpc9WNolELo

*Note: The video shows the Premium version. The free version works the same way for number fields and global assignment.*

= What kind of stores use this? =

Here are some common examples of stores that find this plugin useful:

**Stores selling by measurement:**
Flooring and carpet stores, fabric and textile shops, artificial grass suppliers, vinyl wrap sellers, foam cutting businesses, wire and cable by length, wallpaper, fencing, blinds and curtains, glass cutting, timber and lumber, rubber sheeting, leather by the meter

**Print and signage businesses:**
Banner printing priced by size, custom sticker shops, canvas prints, t-shirt printing by quantity, label printing, large format printing, custom packaging, corrugated boxes

**Made-to-order products:**
Custom furniture, woodworking, metalwork and fabrication, laser cutting, engraving, bespoke clothing, made-to-measure curtains and blinds

**Service businesses:**
Landscaping quotes by area, cleaning services priced by room size, painting and decorating estimates, delivery pricing by weight or distance, waste removal, installation services

= How to set it up =

**As a store owner:**
1. Go to Calculators > Add New
2. Give your calculator a name
3. Add number fields in the Fields tab — things like Length, Width, Quantity
4. Go to the Formula tab and write your pricing formula using those field names
5. Set the status to Active and save

That is it. Your calculator shows up on all your product pages straight away.

**What your customers see:**
A clean input area on the product page where they fill in their values. As they type, the price updates live. When they are happy with it, they just add to cart.

= Documentation and support =

* **Documentation:** [https://devtonicstudios.com/pricewise-calculator-documentation/](https://devtonicstudios.com/pricewise-calculator-documentation/)
* **Email:** support@devtonicstudios.com
* **About us:** [https://devtonicstudios.com/about-us/](https://devtonicstudios.com/about-us/)

== Installation ==

= What you need =

* WordPress 5.8 or higher
* PHP 7.4 or higher
* WooCommerce 5.0 or higher
* MySQL 5.6 or higher

= Install from your WordPress dashboard =

1. Go to Plugins > Add New
2. Search for "PriceWise Calculator Pro"
3. Click Install Now, then Activate

= Install manually =

1. Download the plugin zip file
2. Go to Plugins > Add New > Upload Plugin
3. Upload the zip and activate it

= First time setup =

1. Go to Calculators > Add New
2. Name your calculator
3. Add your fields in the Fields tab — for example: Length, Width, Quantity
4. Write your formula in the Formula tab using those field names
5. Set status to Active and save
6. Open any product page and your calculator will be there

= Calculator not showing up? =

Two things to check:

* Your calculator must have at least one field added
* Your WooCommerce product must have a regular price set

== Frequently Asked Questions ==

= What does this plugin actually do? =

It puts a price calculator on your WooCommerce product pages. Customers fill in fields like length, width, or quantity, and the product price updates automatically based on a formula you write. Everything happens live as they type — no page reload, no clicking a button.

= What do I get in the free version? =

You get number input fields, custom pricing formulas, live price updates, automatic display on all products, full WooCommerce cart and checkout support, 15+ color customization options, mobile-friendly design, and translation support. It is completely free to use — not a trial, no time limit.

= How do the pricing formulas work? =

You just type your field names directly into the formula box. No curly braces, no brackets, nothing special.

When you create a field and name it "Length", the plugin gives it the key `length`. You use that key in your formula. Here are some real examples:

Flooring or carpet sold by square meter:
`length * width * rate`

Printing or banners priced by size:
`width * height * 0.05`

Fabric or wire sold by length:
`length * price_per_meter`

Simple quantity pricing:
`quantity * 12.50`

Custom packaging:
`(length + width) * quantity * 2`

Fencing by linear meter:
`total_meters * price_per_meter`

Field keys are auto-generated from the label you give each field. A field labeled "Roll Length" becomes `roll_length` in your formula. You can also type a custom key yourself when creating the field.

= Can I get dropdowns, checkboxes, or sliders? =

Those field types are in the [Premium version](https://devtonicstudios.com/pricewise-pro/). The free version includes number inputs only.

= Can I show different calculators on different products? =

Yes, but that is a Premium feature. In the free version, one active calculator shows on all products. With Premium you can assign specific calculators to specific products or whole categories.

= Can I change how the calculator looks? =

Yes. Even in the free version you have 15+ color controls — header, background, text, buttons, borders, and more. All done with a visual color picker, no code needed.

= Does it work with variable products? =

Yes, PriceWise works with both simple and variable WooCommerce products.

= How is this different from other WooCommerce product options plugins? =

Most product option plugins let you add fields that collect extra information from customers — but they do not change the price. PriceWise is built for stores where the price needs to be calculated from what the customer enters. You write a formula, and the price on the page updates live as they fill in the fields.

= Does it need WooCommerce to work? =

Yes. This plugin is built for WooCommerce and works with its cart, checkout, order management, and order emails.

= Can I create more than one calculator? =

Yes. You can create as many calculators as you like. In the free version, only one can be active at a time since it applies to all products globally. In Premium you can have multiple calculators active on different products at the same time.

= Is it safe to use on my store? =

Yes. The plugin uses nonce verification, sanitizes all inputs, checks user permissions, and evaluates formulas on the server. No visitor data is sent anywhere outside your own server.

= Is it available in other languages? =

Yes. A .pot file is included so you can translate it using Loco Translate or any standard WordPress translation plugin.

= Where is the documentation? =

Here: [https://devtonicstudios.com/pricewise-calculator-documentation/](https://devtonicstudios.com/pricewise-calculator-documentation/)

== Screenshots ==

1. Plugin dashboard — overview of your active calculators and quick actions
2. Basic Info tab — name your calculator and choose where it shows up
3. Formula Editor — write your pricing formula using your field names
4. Input Fields tab — the fields your customers fill in on the product page
5. Add New Field popup — choose field type, label, key, min and max values
6. Calculator Settings tab — set status, priority, and display options
7. All Calculators page — manage all your calculators from one place
8. Assignment options — assign calculators to specific products or categories
9. Design and Styling page — 15+ color controls to match your store
10. Import and Export page — backup calculators or move them between sites
11. Calculator on a WooCommerce product page on mobile — what your customers see

== Changelog ==

= 1.0.0 - 2025-01-27 =
* First release
* Number input fields for WooCommerce product pages
* Global assignment to all products
* Custom pricing formula engine with live calculation
* Full WooCommerce cart, checkout, and order integration
* Real-time price updates as customer types
* 15+ color customization controls with visual color picker
* Mobile responsive layout
* Field validation with min and max values
* Admin calculator builder with tabbed interface
* Settings panel with status and priority controls
* Translation ready with .pot file
* Security: nonce verification, input sanitization, capability checks
* Clean uninstall with user consent

Full docs: https://devtonicstudios.com/pricewise-calculator-documentation/

== Upgrade Notice ==

= 1.0.0 =
First release. Add a live price calculator to WooCommerce. Upgrade to Premium for more field types, per-product assignment, multi-step forms, and advanced formula options.

== Premium Upgrade ==

Here is what you get with PriceWise Calculator Pro Premium:

**More field types**
* Text inputs
* Dropdowns
* Radio buttons
* Checkboxes
* Range sliders
* File upload fields
* Textarea

**Smarter assignment**
* Show different calculators on different products
* Assign calculators to whole product categories
* Priority control when multiple assignments apply to the same product

**Better experience for customers**
* Multi-step calculators with a progress bar
* Next and Previous navigation between steps
* Smooth interactions on mobile

**Tools for store owners**
* Export and import calculators between sites
* Calculation history log
* Auto-save while you edit
* Duplicate a calculator in one click
* Search, filter, and bulk actions in the calculator list

[See all Premium features](https://devtonicstudios.com/pricewise-pro/) | [Upgrade now](https://devtonicstudios.com/pricewise-pro/)

== Privacy Policy ==

PriceWise Calculator Pro does not collect or store any personal data from your visitors. All calculations run on your own server. Nothing is sent to any external service.

== Credits ==

Built by Devtonic Studios
Website: https://devtonicstudios.com/about-us/
Documentation: https://devtonicstudios.com/pricewise-calculator-documentation/

== Support ==

* **Documentation:** https://devtonicstudios.com/pricewise-calculator-documentation/
* **Email:** support@devtonicstudios.com
* **Website:** https://devtonicstudios.com/about-us/

We help both free and premium users. Have a look at the documentation first — it covers most setup questions with step-by-step instructions.
