<?php
/**
 * Category Assignment System (FREE VERSION - DISABLED)
 * 
 * @package PriceWise_Calculator_Pro
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * PWCP Category Assignment Class (FREE VERSION)
 * 
 * @since 1.0.0
 */
class PWCP_Category_Assignment {
    
    public function __construct() {
        // Disabled in free version
    }
    
    public function pwcp_get_woocommerce_categories() {
        return array();
    }
    
    public function pwcp_get_assigned_categories($calculator_id) {
        return array();
    }
    
    public function pwcp_save_category_assignments($calculator_id, $categories) {
        return false;
    }
    
    public function pwcp_get_calculators_for_category($category_id) {
        return array();
    }
    
    public function ajax_get_category_assignments() {
        wp_send_json_error(array(
            'message' => __('Category assignment is a premium feature. Visit devtonicstudios.com', 'pricewise-calculator-pro')
        ));
    }
    
    public function ajax_save_category_assignments() {
        wp_send_json_error(array(
            'message' => __('Category assignment is a premium feature. Visit devtonicstudios.com', 'pricewise-calculator-pro')
        ));
    }
    
    public function pwcp_enqueue_category_scripts($hook) {
        // Disabled in free version
    }
    
    public function pwcp_render_category_assignment_section($calculator_id = 0) {
        PWCP_Premium_Helper::render_upgrade_notice(__('Category Assignment', 'pricewise-calculator-pro'));
    }
}