<?php
/**
 * WooCommerce Integration - ENVATO COMPLIANT VERSION (FINAL)
 * 
 * Priority Order: Product Specific > Category Based > Global
 * Within each type, admin priority number determines order
 * File: includes/class-pwcp-woocommerce-integration.php
 * 
 * @package PriceWise_Calculator_Pro
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
	exit;
}

/**
 * PWCP WooCommerce Integration Class - ENVATO COMPLIANT
 * 
 * @since 1.0.0
 */
class PWCP_WooCommerce_Integration {
	
	private $cache_group = 'pwcp_woocommerce';
	private $buy_mode_cache = array();

	/** @var bool[] What pwcp_validate_calculator_add_to_cart() said in this request: "product:variation" => let in or not. */
	private $add_checks = array();

	/** @var int The product WC_Cart::add_to_cart() is working on, 0 for none. */
	private $adding_product = 0;

	/** @var string What "Order again" brings back now: 'line' of the old order, 'part' of something else, like a bundle's. */
	private $order_again = '';
	
	public function __construct() {
		if (!class_exists('WooCommerce')) {
			return;
		}
		
		$this->pwcp_init_hooks();
	}
	
	/**
	 * Initialize all WooCommerce hooks
	 */
	private function pwcp_init_hooks() {
		// Get calculator position from settings
		$general_settings = get_option('pwcp_general_settings', array());
		$calculator_position = isset($general_settings['calculator_position']) ? $general_settings['calculator_position'] : 'before_add_to_cart';
		
		// Map position to WooCommerce hooks and priorities
		switch ($calculator_position) {
			case 'before_add_to_cart':
				add_action('woocommerce_before_add_to_cart_form', array($this, 'pwcp_display_product_calculator'), 10);
				break;
				
			case 'after_add_to_cart':
				add_action('woocommerce_after_add_to_cart_form', array($this, 'pwcp_display_product_calculator'), 10);
				break;
				
			case 'before_product_summary':
				add_action('woocommerce_before_single_product_summary', array($this, 'pwcp_display_product_calculator'), 30);
				break;
				
			case 'after_product_summary':
				add_action('woocommerce_after_single_product_summary', array($this, 'pwcp_display_product_calculator'), 10);
				break;
				
			case 'in_product_tabs':
				add_filter('woocommerce_product_tabs', array($this, 'pwcp_add_calculator_tab'));
				break;
				
			default:
				// Fallback to before add to cart
				add_action('woocommerce_before_add_to_cart_form', array($this, 'pwcp_display_product_calculator'), 10);
				break;
		}
		
		// MAIN PRICE HIDING
		add_action('woocommerce_single_product_summary', array($this, 'pwcp_maybe_remove_price_display'), 5);
		add_filter('woocommerce_get_price_html', array($this, 'pwcp_filter_price_html'), 10, 2);
		add_filter('woocommerce_variable_price_html', array($this, 'pwcp_filter_price_html'), 10, 2);
		add_filter('woocommerce_grouped_price_html', array($this, 'pwcp_filter_price_html'), 10, 2);
		
		// ADD TO CART BUTTON TEXT CUSTOMIZATION
		add_filter('woocommerce_product_single_add_to_cart_text', array($this, 'pwcp_custom_add_to_cart_text'), 10, 2);
		add_filter('woocommerce_product_add_to_cart_text', array($this, 'pwcp_custom_add_to_cart_text'), 10, 2);
		
		// Cart integration
		add_filter('woocommerce_order_again_cart_item_data', array($this, 'pwcp_note_order_again'), PHP_INT_MAX, 2);
		add_filter('woocommerce_add_to_cart_quantity', array($this, 'pwcp_note_adding_product'), 10, 2);
		add_filter('woocommerce_add_cart_item_data', array($this, 'pwcp_check_unchecked_add'), PHP_INT_MIN, 3);
		add_filter('woocommerce_add_cart_item_data', array($this, 'pwcp_add_calculator_data_to_cart'), 10, 3);
		add_action('woocommerce_before_calculate_totals', array($this, 'pwcp_update_cart_item_prices'));
		add_action('woocommerce_before_calculate_totals', array($this, 'pwcp_keep_price_after_old_discountwise'), 60);
		add_filter('discountwise_price_is_calculated', array($this, 'pwcp_is_calculated_product'), 10, 2);
		add_filter('woocommerce_get_item_data', array($this, 'pwcp_display_calculator_data_in_cart'), 10, 2);
		add_filter('woocommerce_loop_add_to_cart_link', array($this, 'pwcp_filter_add_to_cart_button'), 10, 3);

		// "Buy now" mode: after the configured item is added, go straight to checkout.
		add_filter('woocommerce_add_to_cart_redirect', array($this, 'pwcp_buy_now_redirect'), 20);

		// Order integration
		add_action('woocommerce_checkout_create_order_line_item', array($this, 'pwcp_save_calculator_data_to_order'), 10, 4);
		add_filter('woocommerce_order_item_display_meta_key', array($this, 'pwcp_format_order_meta_key'), 10, 3);
		add_filter('woocommerce_order_item_display_meta_value', array($this, 'pwcp_format_order_meta_value'), 10, 3);
		add_filter('woocommerce_hidden_order_itemmeta', array($this, 'pwcp_hide_admin_order_itemmeta'));

		// Add hidden fields for cart integration
		add_action('woocommerce_before_add_to_cart_button', array($this, 'pwcp_add_calculated_price_field'));
		
		// Hide quantity selector when enabled
		add_action('woocommerce_before_add_to_cart_button', array($this, 'pwcp_maybe_hide_quantity_selector'), 5);

		// Lock quantity in cart for calculator products
		add_filter('woocommerce_cart_item_quantity', array($this, 'pwcp_lock_cart_quantity'), 10, 3);
		add_filter('woocommerce_is_sold_individually', array($this, 'pwcp_force_sold_individually'), 10, 2);
		add_filter('woocommerce_add_to_cart_validation', array($this, 'pwcp_validate_cart_quantity'), 10, 4);
		// A calculator product goes into the basket only at the price its calculator works out.
		add_filter('woocommerce_add_to_cart_validation', array($this, 'pwcp_validate_calculator_add_to_cart'), 20, 4);
		
		// Enqueue assets
		add_action('wp_enqueue_scripts', array($this, 'pwcp_enqueue_frontend_styles'));
		add_action('admin_enqueue_scripts', array($this, 'pwcp_enqueue_admin_styles'));
		
	}
	

/**
 * Enqueue frontend styles for WooCommerce pages
 * @since 1.0.0
 * @return void
 */
public function pwcp_enqueue_frontend_styles() {
    if (!class_exists('WooCommerce')) {
        return;
    }
    
    if (is_admin()) {
        return;
    }
    
    $dependencies = array();
    if (wp_style_is('woocommerce-general', 'registered')) {
        $dependencies[] = 'woocommerce-general';
    }
    
    wp_enqueue_style(
        'pwcp-woocommerce-integration',
        plugin_dir_url(dirname(__FILE__)) . 'assets/css/all-frontend-css/woocommerce-integration.css',
        $dependencies,
        PWCP_PLUGIN_VERSION, 
        'all'
    );
}
	
	/**
	 * Enqueue admin styles - FIXED: Correct path
	 */
	public function pwcp_enqueue_admin_styles($hook) {
		// Only on product edit pages
		if ($hook !== 'post.php' && $hook !== 'post-new.php') {
			return;
		}
		
		$screen = get_current_screen();
		if ($screen && $screen->post_type === 'product') {
			// FIXED: Correct path to your CSS structure
			wp_enqueue_style(
				'pwcp-woocommerce-admin',
				plugin_dir_url(dirname(__FILE__)) . 'assets/css/all-admin-css/woocommerce-admin.css',
				array(),
				'1.0.0'
			);
		}
	}
	
	/**
	 * Customize Add to Cart button text based on admin settings
	 */
	public function pwcp_custom_add_to_cart_text($text, $product) {
		// Don't change text in admin
		if (is_admin()) {
			return $text;
		}
		
		if (!$product) {
			return $text;
		}
		
		$product_id = $product->get_id();
		$calculator = $this->pwcp_get_highest_priority_calculator($product_id);
		
		// Only change button text if calculator is active for this product
		if (!$calculator) {
			return $text;
		}

		// Buy now mode: the single button takes the shopper straight to checkout, so
		// label it accordingly (overrides the generic custom text below).
		if ('buy_now' === $this->pwcp_calculator_buy_mode($calculator)) {
			return esc_html__('Buy Now', 'pricewise-calculator-pro');
		}

		// Get custom button text from settings
		$general_settings = get_option('pwcp_general_settings', array());
		$custom_text = isset($general_settings['add_to_cart_text']) ? trim($general_settings['add_to_cart_text']) : '';
		
		// Return custom text if set, otherwise return original
		if (!empty($custom_text)) {
			return esc_html($custom_text);
		}
		
		return $text;
	}

	/**
	 * Refuse an Add to Cart the calculator did not price.
	 *
	 * The page only offers Add to Cart once the calculator is filled in, but a hand-made
	 * request can skip the page: add the product with no answers at its plain shop price,
	 * leave a required box out, or name a calculator that is not used here. All of that is
	 * checked here, before WooCommerce adds anything. "Always Enabled" in the Add to Cart
	 * setting still lets the product go in without the calculator, as the shop owner chose.
	 *
	 * @since 2.0.8
	 * @param bool $passed       Validation so far.
	 * @param int  $product_id   Product ID.
	 * @param int  $quantity     Quantity.
	 * @param int  $variation_id Variation ID.
	 * @return bool
	 */
	public function pwcp_validate_calculator_add_to_cart($passed, $product_id, $quantity, $variation_id = 0) {
		$again             = $this->order_again;
		$this->order_again = '';
		if (!$passed || 'part' === $again) {
			return $passed;
		}
		// WooCommerce can hand a variation in as the product.
		if ('product_variation' === get_post_type($product_id)) {
			$variation_id = $product_id;
			$product_id   = wp_get_post_parent_id($variation_id);
		}
		$refusal = $this->pwcp_add_to_cart_refusal($product_id, $variation_id);
		$this->add_checks[absint($product_id) . ':' . absint($variation_id)] = null === $refusal;
		if (null !== $refusal) {
			wc_add_notice('line' === $again ? $this->pwcp_refusal_with_link($refusal, $variation_id ? $variation_id : $product_id) : $refusal, 'error');
			return false;
		}
		return $passed;
	}

	/**
	 * Why a product may not go into the basket as this request asks for it, in the customer's
	 * words, or null when it may.
	 *
	 * @since 2.0.9
	 * @param int $product_id   Product ID (the parent for a variation).
	 * @param int $variation_id Variation ID.
	 * @return string|null
	 */
	private function pwcp_add_to_cart_refusal($product_id, $variation_id) {
		if (!class_exists('PWCP_Formula_Engine') || !class_exists('PWCP_Database')) {
			return null;
		}
		$allowed = $this->pwcp_calculator_ids_for_product($product_id);
		if (empty($allowed)) {
			return null;
		}

		$general        = get_option('pwcp_general_settings', array());
		$always_enabled = is_array($general) && isset($general['add_to_cart_requirement']) && 'disabled' === $general['add_to_cart_requirement'];
		$calculator_id  = isset($_POST['pwcp_calculator_id']) ? absint(wp_unslash($_POST['pwcp_calculator_id'])) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- read-only check; the nonce is checked below before anything is stored.
		if (!$calculator_id && $always_enabled) {
			return null;
		}

		$calculator = in_array($calculator_id, $allowed, true) ? PWCP_Database::pwcp_get_calculator($calculator_id) : null;
		// A logged-in customer whose page nonce ran out is asked to refresh. Before 2.0.8 the
		// product then went into the basket without the customer's numbers, at its plain price.
		if ($calculator && !$this->pwcp_cart_nonce_ok()) {
			return $this->pwcp_customer_text('page_expired');
		}
		if ($calculator) {
			$fields = PWCP_Database::pwcp_get_calculator_fields($calculator_id);
			$values = PWCP_Formula_Engine::visible_values($this->pwcp_posted_field_values(), $fields);
			// Rounded as the basket charges it: a price that comes to 0.00 is no price.
			$price  = round((float) PWCP_Formula_Engine::compute_total($calculator, $values, $fields, $this->pwcp_get_base_price($product_id, $variation_id)), 2);
			$priced = $price > 0;
			if ($priced && ($always_enabled || array() === PWCP_Formula_Engine::missing_required($values, $fields))) {
				return null;
			}
			if ($always_enabled && !$priced) {
				return null;
			}
		}

		return $this->pwcp_customer_text('must_complete_calculator');
	}

	/**
	 * Remember what "Order again" is bringing back. An order keeps the customer's answers only to be
	 * read, so a product its calculator priced cannot come back at that price: it is refused like any
	 * other without answers. The parts of a bundle and the like have data of their own and never had a
	 * price from a calculator: they come back as they were bought.
	 *
	 * @since 2.0.9
	 * @param array              $cart_item_data Data other plugins give the product.
	 * @param WC_Order_Item|null $item           The line of the old order.
	 * @return array Unchanged.
	 */
	public function pwcp_note_order_again($cart_item_data, $item = null) {
		// An empty list is no data: some plugins hand one over for every product.
		$part              = array_filter((array) $cart_item_data) && is_callable(array($item, 'get_meta')) && !$item->get_meta('_pwcp_calculator_id');
		$this->order_again = $part ? 'part' : 'line';
		return $cart_item_data;
	}

	/**
	 * A refusal with the product's name in front, linked to its page: "Order again" ends on the basket
	 * page, where the message alone does not say which calculator it means.
	 *
	 * @since 2.0.9
	 * @param string $refusal    What pwcp_add_to_cart_refusal() said.
	 * @param int    $product_id Product or variation ID.
	 * @return string
	 */
	private function pwcp_refusal_with_link($refusal, $product_id) {
		$product = wc_get_product($product_id);
		return $product ? '<a href="' . esc_url($product->get_permalink()) . '">' . esc_html($product->get_name()) . '</a>: ' . $refusal : $refusal;
	}

	/**
	 * Remember which product WC_Cart::add_to_cart() is adding: this filter is the first thing it runs.
	 *
	 * @since 2.0.9
	 * @param int|float $quantity   Quantity.
	 * @param int       $product_id Product ID.
	 * @return int|float Unchanged.
	 */
	public function pwcp_note_adding_product($quantity, $product_id = 0) {
		$this->adding_product = absint($product_id);
		$this->order_again    = ''; // WooCommerce's "Order again" does not add its products this way.
		return $quantity;
	}

	/**
	 * Check a product that is put in the basket without WooCommerce's own check.
	 *
	 * A page, a link and WooCommerce's own requests ask `woocommerce_add_to_cart_validation` before
	 * they add anything, and a product its calculator did not price is refused there. Some payment
	 * buttons on the product page never ask (PayPal's, for one): they put the product in the basket
	 * themselves, and it went in at its plain shop price. So what a customer's browser asks for gets
	 * the same check here. It is asked again as well when that check said no and another plugin adds
	 * the product all the same.
	 *
	 * What the shop's own code adds stays its own business: the parts of a bundle, a renewal or a
	 * restored basket bring their own data along, and a gift is not what the browser asked for.
	 *
	 * @since 2.0.9
	 * @param array $cart_item_data Data the adding code hands in with the product.
	 * @param int   $product_id     Product ID.
	 * @param int   $variation_id   Variation ID.
	 * @return array Unchanged.
	 * @throws Exception With the reason. WC_Cart::add_to_cart() shows it and adds nothing.
	 */
	public function pwcp_check_unchecked_add($cart_item_data, $product_id = 0, $variation_id = 0) {
		// Other plugins run this filter too, to read the data of an item they do not add. Only
		// WC_Cart::add_to_cart() turns the exception below into a message.
		$adding               = $this->adding_product && absint($product_id) === $this->adding_product;
		$this->adding_product = 0;
		if (!$adding || array_filter((array) $cart_item_data) || $this->pwcp_is_woocommerce_rest_route()) {
			return $cart_item_data;
		}
		// PayPal first tries the product in a basket of its own, only to learn a total, and throws that
		// basket away: nothing is bought there, so there is nothing to refuse.
		if (apply_filters('woocommerce_paypal_payments_is_simulating_cart', false)) { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- PayPal's own filter, only read here.
			return $cart_item_data;
		}

		$key     = absint($product_id) . ':' . absint($variation_id);
		$checked = isset($this->add_checks[$key]) ? $this->add_checks[$key] : null;
		if (true === $checked || (null === $checked && !$this->pwcp_browser_asks_for($product_id, $variation_id))) {
			return $cart_item_data;
		}

		$refusal = $this->pwcp_add_to_cart_refusal($product_id, $variation_id);
		if (null !== $refusal) {
			// Not twice, when the check above has already put it on the page.
			throw new Exception(wc_has_notice($refusal, 'error') ? '' : $refusal); // phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- becomes a WooCommerce notice, which is cleaned where it is printed.
		}
		return $cart_item_data;
	}

	/**
	 * Whether this is one of WooCommerce's own REST routes that add products. Its Store API, and the
	 * routes for shopping assistants built on it, ask the usual check after this filter, and the one of
	 * PayPal Standard only puts a basket back that was checked before. Named one by one, because other
	 * plugins have routes of their own under "wc/".
	 *
	 * @since 2.0.9
	 * @return bool
	 */
	private function pwcp_is_woocommerce_rest_route() {
		if (!defined('REST_REQUEST') || !REST_REQUEST || !isset($GLOBALS['wp']->query_vars['rest_route'])) {
			return false;
		}
		return 1 === preg_match('#^/?wc/(?:store|ucp|private|v\d+/paypal-standard)/#', (string) $GLOBALS['wp']->query_vars['rest_route']);
	}

	/**
	 * Whether the customer's browser asks for this very product behind the page, the way payment
	 * buttons do: a background request that names it. A page that is only opened does not, and
	 * neither does a request for another product that a gift comes along with.
	 *
	 * @since 2.0.9
	 * @param int $product_id   Product ID.
	 * @param int $variation_id Variation ID.
	 * @return bool
	 */
	private function pwcp_browser_asks_for($product_id, $variation_id) {
		$rest = defined('REST_REQUEST') && REST_REQUEST;
		$asks = false;
		if ($rest || wp_doing_ajax() || !empty($_GET['wc-api'])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only asks what kind of request this is.
			// phpcs:disable WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput -- only searched for the product's number; nothing is kept, shown or run.
			$sent  = isset($_SERVER['REQUEST_URI']) ? rawurldecode(wp_unslash($_SERVER['REQUEST_URI'])) : '';
			$sent .= ' ' . wp_json_encode(wp_unslash($_POST)) . ' ' . file_get_contents('php://input');
			// phpcs:enable WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput
			// By its number or its SKU, as a word: product 24 is not named by 240, 2.24, 24.5 or "3f24ab".
			$product = wc_get_product($variation_id ? $variation_id : $product_id);
			$names   = array_filter(array(absint($product_id), absint($variation_id), $product ? preg_quote((string) $product->get_sku(), '/') : ''));
			$asks    = $names && 1 === preg_match('/(?<![a-z0-9.])(?:' . implode('|', $names) . ')(?![a-z0-9]|\.\d)/i', str_replace('\/', '/', $sent));
			// Staff who put an order together on a screen in the admin set its prices themselves.
			if ($asks && !$rest && current_user_can('edit_shop_orders') && 0 === strpos((string) wp_get_raw_referer(), admin_url())) {
				$asks = false;
			}
		}

		/**
		 * Whether a product another plugin's code puts in the basket needs its calculator filled in.
		 *
		 * @since 2.0.9
		 * @param bool $asks         Whether a background request of the customer's browser names it.
		 * @param int  $product_id   Product ID.
		 * @param int  $variation_id Variation ID.
		 */
		return (bool) apply_filters('pwcp_check_product_added_by_code', $asks, absint($product_id), absint($variation_id));
	}

	/**
	 * IDs of the calculators a product may be priced by: in the free build, the active global ones.
	 *
	 * @since 2.0.8
	 * @param int $product_id Product ID.
	 * @return int[]
	 */
	private function pwcp_calculator_ids_for_product($product_id) {
		return array_values(array_unique(array_map('absint', wp_list_pluck($this->pwcp_get_product_calculators($product_id), 'id'))));
	}

	/**
	 * Whether the nonce sent with Add to Cart can be accepted.
	 *
	 * A visitor who is not logged in has no account a forged request could act for, and
	 * their page may come from a cache that kept an expired nonce for days, so for them a
	 * refused nonce is no reason to lose their numbers: the price is worked out again on
	 * the server and the calculator must be one used on this product either way. A logged-in
	 * customer's nonce must still be valid (the page script fetches a fresh one when the page
	 * is old).
	 *
	 * @since 2.0.8
	 * @return bool
	 */
	private function pwcp_cart_nonce_ok() {
		$nonce = isset($_POST['pwcp_nonce']) ? sanitize_text_field(wp_unslash($_POST['pwcp_nonce'])) : '';
		return (bool) wp_verify_nonce($nonce, 'pwcp_calculator_action') || !is_user_logged_in();
	}

	/**
	 * The calculator answers posted with Add to Cart, decoded and cleaned like the live price's.
	 *
	 * @since 2.0.8
	 * @return array Map of field_key => value.
	 */
	private function pwcp_posted_field_values() {
		$json = isset($_POST['pwcp_field_values']) ? $_POST['pwcp_field_values'] : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput -- decoded and sanitized below.
		if (!is_string($json) || '' === $json || !class_exists('PWCP_Input_Sanitizer')) {
			return array();
		}
		// WordPress puts a slash before every quote mark of a sent form, so those answers cannot be read
		// before the slashes are gone. A payment button's own request hands them over as they are, and
		// taking slashes away there would spoil a text with a quote mark or a second line in it.
		if (!is_array(json_decode($json, true))) {
			$json = wp_unslash($json);
		}
		return PWCP_Input_Sanitizer::sanitize_calculation_values($json);
	}

	/**
	 * A customer-facing text from Settings, Text & Labels, or its default.
	 *
	 * @since 2.0.8
	 * @param string $key Label key.
	 * @return string
	 */
	private function pwcp_customer_text($key) {
		$saved = get_option('pwcp_text_settings', array());
		if (is_array($saved) && isset($saved[$key]) && is_string($saved[$key]) && '' !== $saved[$key]) {
			return $saved[$key];
		}
		$labels = function_exists('pwcp_customer_text_labels') ? pwcp_customer_text_labels() : array();
		return isset($labels[$key]['default']) ? $labels[$key]['default'] : '';
	}

	/**
	 * A field label as the cart, checkout, order and its emails show it. WooCommerce puts its own
	 * colon after it, so a label that ends in "?" or ":" read "How many sheets?:" (until 2.0.7).
	 * The saved order keeps the label as written.
	 *
	 * @since 2.0.8
	 * @param string $label Field label.
	 * @return string
	 */
	private function pwcp_label_before_colon($label) {
		$label = rtrim((string) $label);
		$clean = rtrim((string) preg_replace('/[?:]+$/', '', $label));
		return '' === $clean ? $label : $clean;
	}

	/**
	 * Prevent quantity changes for calculator products with locked quantity
	 */
	public function pwcp_validate_cart_quantity($passed, $product_id, $quantity, $variation_id = 0) {
		$calculator = $this->pwcp_get_highest_priority_calculator($product_id);
		
		if ($calculator && !empty($calculator->hide_quantity_selector) && $quantity > 1) {
			wc_add_notice(
				__('This product can only be purchased with quantity 1 due to custom calculator settings.', 'pricewise-calculator-pro'),
				'error'
			);
			return false;
		}
		
		return $passed;
	}

	/**
	 * Lock quantity in cart when hide_quantity_selector is enabled
	 */
	public function pwcp_lock_cart_quantity($product_quantity, $cart_item_key, $cart_item) {
		// Only apply to items with calculator data
		if (!isset($cart_item['pwcp_calculator_data'])) {
			return $product_quantity;
		}
		
		$calculator_data = $cart_item['pwcp_calculator_data'];
		$calculator_id = isset($calculator_data['calculator_id']) ? absint($calculator_data['calculator_id']) : 0;
		
		if (!$calculator_id) {
			return $product_quantity;
		}
		
		// Get the calculator
		if (class_exists('PWCP_Database')) {
			$calculator = PWCP_Database::pwcp_get_calculator($calculator_id);
		} else {
			global $wpdb;
			$table = $wpdb->prefix . 'pwcp_calculators';
			$calculator = $wpdb->get_row(
				$wpdb->prepare(
					"SELECT id, name, status, hide_quantity_selector FROM `{$table}` WHERE id = %d",
					$calculator_id
				)
			);
		}
		
		// If hide_quantity_selector is enabled, lock quantity to 1
		if ($calculator && !empty($calculator->hide_quantity_selector)) {
			$quantity = $cart_item['quantity'];
			
			// Return plain text quantity (not editable)
			return sprintf(
				'<div class="quantity pwcp-locked-quantity-wrapper">
					<input type="hidden" name="cart[%s][qty]" value="%s" />
					<span class="pwcp-locked-quantity">%s</span>
					<small class="pwcp-locked-notice">%s</small>
				</div>',
				esc_attr($cart_item_key),
				esc_attr($quantity),
				esc_html($quantity),
				esc_html__('Quantity locked for this calculator', 'pricewise-calculator-pro')
			);
		}
		
		return $product_quantity;
	}

	/**
	 * Force sold individually for products with hide_quantity_selector
	 */
	public function pwcp_force_sold_individually($sold_individually, $product) {
		if (is_admin() && !defined('DOING_AJAX')) {
			return $sold_individually;
		}
		
		$product_id = $product->get_id();
		$calculator = $this->pwcp_get_highest_priority_calculator($product_id);
		
		// Force sold individually if calculator has hide_quantity_selector enabled
		if ($calculator && !empty($calculator->hide_quantity_selector)) {
			return true;
		}
		
		return $sold_individually;
	}

	/**
	 * Add calculator as a product tab
	 */
	public function pwcp_add_calculator_tab($tabs) {
		global $product;
		
		if (!$product) {
			return $tabs;
		}
		
		$calculator = $this->pwcp_get_highest_priority_calculator($product->get_id());
		
		if (!$calculator) {
			return $tabs;
		}
		
		$tabs['pwcp_calculator'] = array(
			'title'    => esc_html__('Price Calculator', 'pricewise-calculator-pro'),
			'priority' => 50,
			'callback' => array($this, 'pwcp_display_product_calculator')
		);
		
		return $tabs;
	}
	
/**
 * Hide quantity selector when calculator setting is enabled
 * FIXED: Now prevents rendering instead of CSS hiding
 */
public function pwcp_maybe_hide_quantity_selector() {
    global $product;
    
    if (!$product || !is_object($product) || !($product instanceof WC_Product) || !is_product()) {
        return;
    }
    
    if (!method_exists($product, 'get_id')) {
        return;
    }
    
    $product_id = $product->get_id();
    
    if (!$product_id) {
        return;
    }
    
    $calculator = $this->pwcp_get_highest_priority_calculator($product_id);
    
    if (!$calculator || empty($calculator->hide_quantity_selector)) {
        return;
    }
    
    // FIXED: Remove WooCommerce's quantity input rendering
    remove_action('woocommerce_before_add_to_cart_button', 'woocommerce_quantity_input', 10);
    
    // Add hidden input with quantity=1 instead
    add_action('woocommerce_before_add_to_cart_button', array($this, 'pwcp_add_hidden_quantity_input'), 10);
}

/**
 * Add hidden quantity input set to 1
 */
public function pwcp_add_hidden_quantity_input() {
    echo '<input type="hidden" name="quantity" value="1" class="pwcp-hidden-quantity" />';
}

	/**
	 * Force quantity to 1 when quantity selector is hidden
	 */
	public function pwcp_force_quantity_one($args, $product) {
		if (!$product) {
			return $args;
		}
		
		$product_id = $product->get_id();
		$calculator = $this->pwcp_get_highest_priority_calculator($product_id);
		
		if ($calculator && !empty($calculator->hide_quantity_selector)) {
			$args['input_value'] = 1;
			$args['min_value'] = 1;
			$args['max_value'] = 1;
			$args['step'] = 1;
		}
		
		return $args;
	}
	
	/**
	 * Remove price display when calculator is active
	 */
	public function pwcp_maybe_remove_price_display() {
		// Don't affect admin area
		if (is_admin()) {
			return;
		}
		
		global $product;
		
		if (!$product || !is_a($product, 'WC_Product') || !is_product()) {
			return;
		}
		
		$product_id = $product->get_id();
		
		if ($this->pwcp_should_hide_price($product_id)) {
			// Remove WooCommerce price display
			remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_price', 10);
		}
	}

	/**
	 * Filter price HTML for all contexts
	 */
	public function pwcp_filter_price_html($price_html, $product) {
    if (is_admin()) {
        return $price_html;
    }
    
    if (!$product || !is_object($product) || !($product instanceof WC_Product)) {
        return $price_html;
    }

    $product_id = $product->get_id();
    
    if (!$product_id) {
        return $price_html;
    }

    if ($this->pwcp_should_hide_price($product_id)) {
        $main_product_id = (int) get_queried_object_id();

        if (is_product() && $product_id === $main_product_id) {
            return '';
        } else {
            return $this->pwcp_get_shop_button($product_id);
        }
    }

    return $price_html;
}
	
	/**
	 * Check if price should be hidden
	 */
	private function pwcp_should_hide_price($product_id) {
		$calculator = $this->pwcp_get_highest_priority_calculator($product_id);
		
		return ($calculator && $calculator->status === 'active');
	}
	
	/**
 * Get shop page button - Uses admin settings for text and color
 */
private function pwcp_get_shop_button($product_id) {
    $product_url = esc_url(get_permalink($product_id));
    
    $general_settings = get_option('pwcp_general_settings', array());
    $design_settings = get_option('pwcp_design_settings', array());
    
    $button_text = isset($general_settings['shop_quote_button_text']) && !empty($general_settings['shop_quote_button_text'])
        ? esc_html($general_settings['shop_quote_button_text'])
        : esc_html__('Get Custom Quote', 'pricewise-calculator-pro');
    
    $button_color = isset($design_settings['shop_quote_button_color']) && !empty($design_settings['shop_quote_button_color'])
        ? sanitize_hex_color($design_settings['shop_quote_button_color'])
        : '#844CA9 ';
    
    $button_color_light = $this->pwcp_lighten_color($button_color, 10);
    
    return sprintf(
        '<div class="pwcp-shop-quote-button" style="background: linear-gradient(135deg, %s 0%%, %s 100%%); box-shadow: 0 2px 4px %s;">
            <a href="%s" class="pwcp-quote-link">
                <svg class="pwcp-quote-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                    <rect x="4" y="2" width="16" height="20" rx="2" fill="none" stroke="currentColor" stroke-width="1"/>
                    <rect x="6" y="4" width="12" height="3" rx="1" fill="currentColor"/>
                    <circle cx="8" cy="11" r="1.5" fill="currentColor"/>
                    <circle cx="12" cy="11" r="1.5" fill="currentColor"/>
                    <circle cx="16" cy="11" r="1.5" fill="currentColor"/>
                    <circle cx="8" cy="15" r="1.5" fill="currentColor"/>
                    <circle cx="12" cy="15" r="1.5" fill="currentColor"/>
                    <circle cx="16" cy="15" r="1.5" fill="currentColor"/>
                    <circle cx="8" cy="19" r="1.5" fill="currentColor"/>
                    <circle cx="12" cy="19" r="1.5" fill="currentColor"/>
                    <circle cx="16" cy="19" r="1.5" fill="currentColor"/>
                </svg>
                %s
            </a>
        </div>',
        esc_attr($button_color),
        esc_attr($button_color_light),
        esc_attr($button_color . '4d'), 
        $product_url,
        $button_text
    );
}

/**
 * Lighten a hex color
 * 
 * @param string $hex Hex color code
 * @param int $percent Percentage to lighten (0-100)
 * @return string Lightened hex color
 */
private function pwcp_lighten_color($hex, $percent) {
    // Remove # if present
    $hex = str_replace('#', '', $hex);
    
    if (strlen($hex) === 3) {
        $r = hexdec(substr($hex, 0, 1) . substr($hex, 0, 1));
        $g = hexdec(substr($hex, 1, 1) . substr($hex, 1, 1));
        $b = hexdec(substr($hex, 2, 1) . substr($hex, 2, 1));
    } else {
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
    }
    
    $r = min(255, $r + ((255 - $r) * $percent / 100));
    $g = min(255, $g + ((255 - $g) * $percent / 100));
    $b = min(255, $b + ((255 - $b) * $percent / 100));
    
    return '#' . str_pad(dechex(round($r)), 2, '0', STR_PAD_LEFT)
                . str_pad(dechex(round($g)), 2, '0', STR_PAD_LEFT)
                . str_pad(dechex(round($b)), 2, '0', STR_PAD_LEFT);
}
	
	/**
	 * Get all calculators for a product with cascading priority system
	 */
	private function pwcp_get_product_calculators($product_id) {
		$cache_key = 'product_calculators_' . $product_id;
		$cached = wp_cache_get($cache_key, $this->cache_group);
		
		if ($cached !== false) {
			return $cached;
		}
		
		$all_calculators = array();

		// Free build: only global calculators are supported. Product-specific and
		// category assignment are premium features (their getters were removed).
		$global_calculators = $this->pwcp_get_global_calculators();

		$all_calculators = $this->pwcp_add_type_priority($global_calculators, 'global');

		if (!empty($all_calculators)) {
			usort($all_calculators, function($a, $b) {
				if ($a->type_priority !== $b->type_priority) {
					return $b->type_priority - $a->type_priority;
				}
				
				$priority_a = isset($a->priority) ? absint($a->priority) : 1;
				$priority_b = isset($b->priority) ? absint($b->priority) : 1;
				return $priority_b - $priority_a;
			});
		}
		
		wp_cache_set($cache_key, $all_calculators, $this->cache_group, HOUR_IN_SECONDS);
		return $all_calculators;
	}
	
	/**
	 * Get the highest priority calculator for a product
	 */
	private function pwcp_get_highest_priority_calculator($product_id) {
		$calculators = $this->pwcp_get_product_calculators($product_id);
		
		if (empty($calculators)) {
			return null;
		}
		
		return $calculators[0];
	}

	/**
 * Get global calculators - FIXED SQL with description
 */
private function pwcp_get_global_calculators() {
    $calculators = array();
    
    if (class_exists('PWCP_Database')) {
        global $wpdb;
        $table = $wpdb->prefix . 'pwcp_calculators';
        
        $results = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT id, name, status, assignment_type, priority, hide_quantity_selector, description FROM `{$table}` WHERE status = %s AND assignment_type = %s ORDER BY priority DESC",
                'active',
                'global'
            )
        );
        
        if ($results) {
            $calculators = $results;
        }
    }
    
    return $calculators;
}

	/**
	 * Add type priority to calculators
	 */
	private function pwcp_add_type_priority($calculators, $type) {
		$type_priorities = array(
			'product' => 300,
			'category' => 200,
			'global' => 100
		);
		
		foreach ($calculators as $calculator) {
			$calculator->type_priority = $type_priorities[$type];
			$calculator->assignment_source = $type;
		}
		
		return $calculators;
	}

	/**
	 * Display product calculator
	 */
	public function pwcp_display_product_calculator() {
    global $product;
    
    if (!$product || !is_object($product) || !($product instanceof WC_Product)) {
        $post = get_queried_object();
        if ($post && isset($post->ID)) {
            $product = wc_get_product($post->ID);
        }
    }
    
    if (!$product || !is_object($product) || !method_exists($product, 'get_id')) {
        return;
    }
    
    $product_id = $product->get_id();
    $calculator = $this->pwcp_get_highest_priority_calculator($product_id);
    
    if (!$calculator) {
        return;
    }

    // Load the full calculator row so the renderer has the settings (display style)
    // and formula. The global/category lookups select a trimmed set of columns.
    if (class_exists('PWCP_Database') && !empty($calculator->id)) {
        $full_calculator = PWCP_Database::pwcp_get_calculator($calculator->id);
        if ($full_calculator) {
            $calculator = $full_calculator;
        }
    }

    if (class_exists('PWCP_Frontend_Calculator')) {
        $frontend_calculator = new PWCP_Frontend_Calculator();
        $frontend_calculator->pwcp_render_calculator($calculator, $product);
    }
}
	
	/**
	 * The purchase-button mode for a calculator: 'add_to_cart' (default) or 'buy_now'.
	 *
	 * @param object $calculator Calculator row.
	 * @return string
	 */
	private function pwcp_calculator_buy_mode($calculator) {
		if (!$calculator || empty($calculator->id)) {
			return 'add_to_cart';
		}

		$calc_id = absint($calculator->id);
		if (isset($this->buy_mode_cache[$calc_id])) {
			return $this->buy_mode_cache[$calc_id];
		}

		// The lightweight product/global calculator getters don't select the settings
		// column, so re-fetch the full row when settings aren't already present.
		$settings_json = isset($calculator->settings) ? $calculator->settings : '';
		if (empty($settings_json) && class_exists('PWCP_Database')) {
			$full = PWCP_Database::pwcp_get_calculator($calc_id);
			if ($full && !empty($full->settings)) {
				$settings_json = $full->settings;
			}
		}

		$mode = 'add_to_cart';
		if (!empty($settings_json)) {
			$settings = json_decode($settings_json, true);
			if (is_array($settings) && !empty($settings['buy_button_mode']) && 'buy_now' === $settings['buy_button_mode']) {
				$mode = 'buy_now';
			}
		}

		$this->buy_mode_cache[$calc_id] = $mode;
		return $mode;
	}

	/**
	 * Send the shopper straight to checkout after a "Buy now" add. Only fires when the
	 * product's calculator is in Buy now mode (its form submits pwcp_buy_now=1), so the
	 * normal Add to cart flow and every other product are untouched.
	 *
	 * @param string $url Default post-add redirect URL.
	 * @return string
	 */
	public function pwcp_buy_now_redirect($url) {
		if (!empty($_REQUEST['pwcp_buy_now']) && function_exists('wc_get_checkout_url')) {
			return wc_get_checkout_url();
		}
		return $url;
	}

	/**
	 * Add hidden field to store calculated price
	 */
	public function pwcp_add_calculated_price_field() {
		global $product;
		
		if (!$product) {
			return;
		}
		
		$calculator = $this->pwcp_get_highest_priority_calculator($product->get_id());
		if (!$calculator) {
			return;
		}
		
		?>
		<input type="hidden" id="pwcp_calculated_price_input" name="pwcp_calculated_price" value="0">
		<input type="hidden" id="pwcp_calculator_id_input" name="pwcp_calculator_id" value="<?php echo esc_attr($calculator->id); ?>" data-product-id="<?php echo esc_attr($product->get_id()); ?>">
		<input type="hidden" id="pwcp_field_values_input" name="pwcp_field_values" value="">
		<input type="hidden" id="pwcp_nonce_input" name="pwcp_nonce" value="<?php echo esc_attr(wp_create_nonce('pwcp_calculator_action')); ?>">
		<?php if ('buy_now' === $this->pwcp_calculator_buy_mode($calculator)) : ?>
		<input type="hidden" name="pwcp_buy_now" value="1">
		<?php endif; ?>
		<?php
	}

	/**
	 * Filter add to cart button on shop pages
	 */
	public function pwcp_filter_add_to_cart_button($button, $product, $args) {
		if (is_admin()) {
			return $button;
		}

		if (!$product instanceof WC_Product) {
			return $button;
		}

		$product_id = $product->get_id();

		if ($this->pwcp_should_hide_price($product_id)) {
			return '';
		}

		return $button;
	}
	
	/**
	 * Add calculator data to cart - FIXED: Correct calculator_id assignment
	 */
	/**
	 * Get the "base price" the calculator builds on: the selected variation's price
	 * for a variable product, or the product's own price for a simple product.
	 *
	 * @param int $product_id   Parent/product ID.
	 * @param int $variation_id Selected variation ID (0 when none / simple product).
	 * @return float
	 */
	private function pwcp_get_base_price($product_id, $variation_id = 0) {
		if (!function_exists('wc_get_product')) {
			return 0.0;
		}
		$lookup_id = $variation_id ? absint($variation_id) : absint($product_id);
		if (!$lookup_id) {
			return 0.0;
		}
		$product = wc_get_product($lookup_id);
		return ($product && is_a($product, 'WC_Product')) ? pwcp_base_price($product) : 0.0;
	}

	public function pwcp_add_calculator_data_to_cart($cart_item_data, $product_id, $variation_id) {
		if (!isset($_POST['pwcp_calculator_id'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- see pwcp_cart_nonce_ok() below.
			return $cart_item_data;
		}

		$calculator_id = absint(wp_unslash($_POST['pwcp_calculator_id'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- see pwcp_cart_nonce_ok() below.

		// Checked in pwcp_validate_calculator_add_to_cart() as well, which stops a refused add with
		// a message; this is the second line, never an add without the customer's numbers.
		if (!$this->pwcp_cart_nonce_ok()) {
			return $cart_item_data;
		}

		// Only a calculator used on this product may price it.
		if ($calculator_id <= 0 || !in_array($calculator_id, $this->pwcp_calculator_ids_for_product($product_id), true)) {
			return $cart_item_data;
		}

		if (!class_exists('PWCP_Database') || !class_exists('PWCP_Formula_Engine')) {
			return $cart_item_data;
		}
		$calculator = PWCP_Database::pwcp_get_calculator($calculator_id);
		if (!$calculator) {
			return $cart_item_data;
		}

		// SECURITY: never trust the browser. The line price is worked out here from the customer's
		// own boxes (only this calculator's fields, each inside its limits). The price the page
		// showed is a display hint only and is not read: a request that sent 0 or nothing there
		// went in at the plain shop price before 2.0.8. $base_price is the selected variation's
		// price (or the product's own); how it combines is set per calculator (replace/add/formula).
		$calculator_fields = PWCP_Database::pwcp_get_calculator_fields($calculator_id);
		$field_values      = PWCP_Formula_Engine::visible_values($this->pwcp_posted_field_values(), $calculator_fields);
		$base_price        = $this->pwcp_get_base_price($product_id, $variation_id);
		$server_price      = max(0, round((float) PWCP_Formula_Engine::compute_total($calculator, $field_values, $calculator_fields, $base_price), 2));

		if ($server_price <= 0) {
			return $cart_item_data;
		}

		$cart_item_data['pwcp_calculator_data'] = array(
			'calculator_id' => $calculator_id,
			'calculator_name' => sanitize_text_field($calculator->name ?? ''),
			'calculated_price' => $server_price,
			'field_values' => $field_values,
			'original_price' => $base_price,
			// Built on the product's own price (pwcp_base_price), so a discount plugin may
			// take its discount off this whole price. DiscountWise reads this.
			'line_discounts' => 1,
			'calculation_time' => current_time('mysql')
		);
		
		$cart_item_data['pwcp_unique_key'] = md5(wp_json_encode($field_values) . time());
		
		return $cart_item_data;
	}
	
	/**
	 * Update cart item prices
	 */
	public function pwcp_update_cart_item_prices($cart) {
		if (is_admin() && !defined('DOING_AJAX')) {
			return;
		}
		
		foreach ($cart->get_cart() as $cart_item_key => $cart_item) {
			if (isset($cart_item['pwcp_calculator_data'])) {
				$calculator_data = $cart_item['pwcp_calculator_data'];
				$calculated_price = floatval($calculator_data['calculated_price']);
				
				if ($calculated_price > 0) {
					$cart_item['data']->set_price($calculated_price);
					$cart_item['data']->set_regular_price($calculated_price);
					$cart_item['data']->set_sale_price('');
				}
			}
		}
	}

	/**
	 * DiscountWise 1.0.0 (free and Pro) set every cart line back to the product's own
	 * price after PriceWise had priced it, so a made-to-order item was charged its plain
	 * price. From 1.0.1 it discounts the calculated price instead. While the old one
	 * runs, put the calculated price back.
	 *
	 * @param WC_Cart $cart Cart.
	 * @return void
	 */
	public function pwcp_keep_price_after_old_discountwise($cart) {
		if ((is_admin() && !defined('DOING_AJAX')) || !function_exists('discountwise')) {
			return;
		}
		$version = defined('DISCOUNTWISE_VERSION') ? DISCOUNTWISE_VERSION : (defined('DW_VERSION') ? DW_VERSION : '');
		if ('' === $version || version_compare($version, '1.0.1', '>=')) {
			return;
		}
		foreach ($cart->get_cart() as $cart_item) {
			$calculated_price = isset($cart_item['pwcp_calculator_data']['calculated_price']) ? floatval($cart_item['pwcp_calculator_data']['calculated_price']) : 0;
			if ($calculated_price > 0) {
				$cart_item['data']->set_price($calculated_price);
			}
		}
	}

	/**
	 * Tell DiscountWise which products a calculator prices, so its quantity table shows
	 * what comes off each item instead of the product's own price.
	 *
	 * @param bool       $calculated Whether another plugin already said so.
	 * @param WC_Product $product    Product.
	 * @return bool
	 */
	public function pwcp_is_calculated_product($calculated, $product) {
		if ($calculated || !is_a($product, 'WC_Product')) {
			return $calculated;
		}
		$product_id = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
		return !empty($this->pwcp_get_product_calculators($product_id));
	}

	/**
	 * Display calculator data in cart
	 */
	public function pwcp_display_calculator_data_in_cart($item_data, $cart_item) {
		if (!isset($cart_item['pwcp_calculator_data'])) {
			return $item_data;
		}
		
		$calculator_data = $cart_item['pwcp_calculator_data'];
		
		if (!empty($calculator_data['calculator_name'])) {
			$item_data[] = array(
				'key' => esc_html__('Calculator', 'pricewise-calculator-pro'),
				'value' => sanitize_text_field($calculator_data['calculator_name']),
				'display' => ''
			);
		}
		
		$item_data[] = array(
			'key' => esc_html__('Calculated Price', 'pricewise-calculator-pro'),
			'value' => wc_price($calculator_data['calculated_price']),
			'display' => ''
		);
		
		if (!empty($calculator_data['field_values'])) {
			$fields = $this->pwcp_get_calculator_fields($calculator_data['calculator_id']);
			$field_labels = array();
			
			foreach ($fields as $field) {
				$field_labels[sanitize_key($field->field_key)] = sanitize_text_field($field->field_label);
			}
			
			foreach ($calculator_data['field_values'] as $key => $value) {
				$label = isset($field_labels[$key]) ? $field_labels[$key] : ucwords(str_replace('_', ' ', $key));
				
				$value = $this->pwcp_label_for_value($value, $key, $calculator_data['calculator_id']);
				
				$item_data[] = array(
					'key' => $this->pwcp_label_before_colon($label),
					'value' => $value,
					'display' => $this->pwcp_is_uploaded_file_url($value) ? $this->pwcp_file_link_html($value) : ''
				);
			}
		}

		// Note: block cart/checkout get the "Edit options" link from the Store API
		// edit_url field + block-cart-edit.js, since the block strips <a> tags out of
		// item meta. The classic cart uses the woocommerce_after_cart_item_name hook.

		return $item_data;
	}

	/**
	 * Save calculator data to order
	 */
	public function pwcp_save_calculator_data_to_order($item, $cart_item_key, $values, $order) {
		if (!isset($values['pwcp_calculator_data'])) {
			return;
		}
		
		$calculator_data = $values['pwcp_calculator_data'];
		
		$item->add_meta_data('_pwcp_calculator_id', $calculator_data['calculator_id'], true);
		$item->add_meta_data('_pwcp_calculator_name', $calculator_data['calculator_name'], true);
		$item->add_meta_data('_pwcp_calculated_price', $calculator_data['calculated_price'], true);
		$item->add_meta_data('_pwcp_calculation_time', $calculator_data['calculation_time'], true);
		
		if (!empty($calculator_data['field_values'])) {
			$fields = $this->pwcp_get_calculator_fields($calculator_data['calculator_id']);
			$field_labels = array();
			
			foreach ($fields as $field) {
				$field_labels[sanitize_key($field->field_key)] = sanitize_text_field($field->field_label);
			}
			
			foreach ($calculator_data['field_values'] as $key => $value) {
				$label = isset($field_labels[$key]) ? $field_labels[$key] : ucwords(str_replace('_', ' ', $key));
				
				$value = $this->pwcp_label_for_value($value, $key, $calculator_data['calculator_id']);
				
				$item->add_meta_data($label, $value, true);
			}
		}
		
		$this->pwcp_log_order_calculation($order->get_id(), $item->get_id(), $calculator_data);
	}

	/**
	 * Resolve a stored field value to a human-readable string for the cart and order.
	 * Choice + add-on selections are stored as "opt_0", "opt_1", … (the option's
	 * index); map those back to the option label ("Red", "Gift wrap"). Everything
	 * else (measurements, dates, grid labels, slider values) is shown as-is.
	 */
	private function pwcp_label_for_value($value, $field_key, $calculator_id) {
		$opt_labels = array();
		foreach ($this->pwcp_get_calculator_fields($calculator_id) as $f) {
			if (sanitize_key($f->field_key ?? '') !== $field_key) {
				continue;
			}
			$lines = preg_split('/\r\n|\r|\n/', (string) ($f->field_options ?? ''));
			foreach ($lines as $line) {
				$line = trim($line);
				if ('' === $line) {
					continue;
				}
				$parts = explode('|', $line);
				$opt_labels[] = trim($parts[0]);
			}
			break;
		}

		$map = function ($v) use ($opt_labels) {
			$v = (string) $v;
			if (preg_match('/^opt_(\d+)$/', $v, $m) && isset($opt_labels[(int) $m[1]])) {
				return $opt_labels[(int) $m[1]];
			}
			return sanitize_text_field($v);
		};

		if (is_array($value)) {
			return implode(', ', array_map($map, $value));
		}
		return $map($value);
	}

	/**
	 * Is this stored value a file uploaded through the calculator's upload field?
	 * Those files live in /wp-content/uploads/pwcp-uploads/ and are stored as a
	 * full URL, so we can turn them into a clickable link in the cart and order.
	 *
	 * @param mixed $value Stored field value.
	 * @return bool
	 */
	private function pwcp_is_uploaded_file_url($value) {
		return is_string($value)
			&& preg_match('#^https?://#i', $value)
			&& false !== strpos($value, '/pwcp-uploads/');
	}

	/**
	 * Render an uploaded file as a link whose visible text is the file name.
	 *
	 * @param string $url File URL.
	 * @return string Safe HTML anchor.
	 */
	private function pwcp_file_link_html($url) {
		$path = wp_parse_url($url, PHP_URL_PATH);
		$name = $path ? rawurldecode(basename($path)) : $url;
		return '<a href="' . esc_url($url) . '" target="_blank" rel="noopener nofollow">' . esc_html($name) . '</a>';
	}
	
	/**
	 * Format order meta key display
	 */
	public function pwcp_format_order_meta_key($display_key, $meta, $item) {
		$hidden_keys = array(
			'_pwcp_calculator_id',
			'_pwcp_calculated_price',
			'_pwcp_calculation_time'
		);
		
		if (in_array($meta->key, $hidden_keys, true)) {
			return null;
		}
		
		if ($meta->key === '_pwcp_calculator_name') {
			return esc_html__('Calculator Used', 'pricewise-calculator-pro');
		}
		
		// A calculator answer's label, on a calculator line only: WooCommerce adds the colon itself.
		if ($item && is_callable(array($item, 'get_meta')) && $item->get_meta('_pwcp_calculator_id')) {
			return $this->pwcp_label_before_colon($display_key);
		}

		return $display_key;
	}
	
	/**
	 * Format order meta value display
	 */
	public function pwcp_format_order_meta_value($display_value, $meta, $item) {
		if ($this->pwcp_is_uploaded_file_url($meta->value)) {
			return $this->pwcp_file_link_html($meta->value);
		}

		if ($meta->key === '_pwcp_calculator_name' && is_admin()) {
			$calculator_id = $item->get_meta('_pwcp_calculator_id');
			if ($calculator_id) {
				$edit_url = admin_url('admin.php?page=pwcp-add-calculator&action=edit&calculator_id=' . $calculator_id);
				return '<a href="' . esc_url($edit_url) . '">' . esc_html($display_value) . '</a>';
			}
		}
		
		return $display_value;
	}

	/**
	 * Hide PriceWise's internal item meta on the admin order screen.
	 * That screen lists every item meta key (including the underscore-prefixed
	 * "hidden" ones), so without this the calculator id, the stored price and
	 * the calculation timestamp each show up as a blank-label row. We keep
	 * _pwcp_calculator_name visible - it renders as the "Calculator Used" link.
	 *
	 * @param array $keys Meta keys WooCommerce hides on the order screen.
	 * @return array
	 */
	public function pwcp_hide_admin_order_itemmeta($keys) {
		$keys[] = '_pwcp_calculator_id';
		$keys[] = '_pwcp_calculated_price';
		$keys[] = '_pwcp_calculation_time';
		return $keys;
	}
	
	/**
	 * Get calculator fields
	 */
	private function pwcp_get_calculator_fields($calculator_id) {
		if (!class_exists('PWCP_Database')) {
			return array();
		}
		
		return PWCP_Database::pwcp_get_calculator_fields($calculator_id);
	}
	
	/**
	 * Log order calculation
	 */
	private function pwcp_log_order_calculation($order_id, $item_id, $calculator_data) {
		if (!class_exists('PWCP_Database')) {
			return;
		}
		
		$log_data = array(
			'calculator_id' => $calculator_data['calculator_id'],
			'product_id' => 0,
			'field_values' => $calculator_data['field_values'],
			'calculated_price' => $calculator_data['calculated_price'],
			'session_id' => 'order_' . $order_id . '_item_' . $item_id
		);
		
		PWCP_Database::pwcp_save_calculation_log($log_data);
	}
}

// Initialize WooCommerce integration
if (class_exists('WooCommerce')) {
	new PWCP_WooCommerce_Integration();
}