<?php
/**
 * Plugin Name: WooCommerce BaseCommerce Payment Gateway
 * Plugin URI: https://basecommerce.com
 * Description: Accept credit card payments via BaseCommerce payment gateway
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://yoursite.com
 * Text Domain: wc-basecommerce
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.4
 * WC requires at least: 4.0
 * WC tested up to: 8.0
 *
 * @package WC_BaseCommerce_Gateway
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// Define plugin constants
define( 'WC_BASECOMMERCE_VERSION', '1.0.0' );
define( 'WC_BASECOMMERCE_PLUGIN_FILE', __FILE__ );
define( 'WC_BASECOMMERCE_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'WC_BASECOMMERCE_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Declare compatibility with WooCommerce High-Performance Order Storage (HPOS)
 */
add_action( 'before_woocommerce_init', function() {
    if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
    }
} );

/**
 * Initialize the gateway
 */
add_action( 'plugins_loaded', 'wc_basecommerce_gateway_init', 11 );

function wc_basecommerce_gateway_init() {

    if ( ! class_exists( 'WooCommerce' ) ) {
        add_action( 'admin_notices', 'wc_basecommerce_missing_wc_notice' );
        return;
    }

    if ( ! class_exists( 'WC_Payment_Gateway' ) ) {
        return;
    }

    // Include the gateway class
    require_once WC_BASECOMMERCE_PLUGIN_PATH . 'includes/class-wc-basecommerce-gateway.php';

    // Add the gateway to WooCommerce
    add_filter( 'woocommerce_payment_gateways', 'wc_add_basecommerce_gateway' );

    error_log( 'BaseCommerce: Gateway init complete' );

    // Register Blocks support
    // Try to register immediately if Blocks is already loaded
    if ( class_exists( 'Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType' ) ) {
        error_log( 'BaseCommerce: Blocks already loaded, registering immediately' );
        wc_basecommerce_register_blocks_support();
    } else {
        error_log( 'BaseCommerce: Waiting for woocommerce_blocks_loaded hook' );
        add_action( 'woocommerce_blocks_loaded', 'wc_basecommerce_register_blocks_support' );
    }
}

/**
 * WooCommerce missing notice
 */
function wc_basecommerce_missing_wc_notice() {
    echo '<div class="error"><p><strong>' . __( 'WooCommerce BaseCommerce Gateway', 'wc-basecommerce' ) . '</strong> ' . sprintf( __( 'requires WooCommerce to be installed and active. You can download %s here.', 'wc-basecommerce' ), '<a href="https://woocommerce.com/" target="_blank">WooCommerce</a>' ) . '</p></div>';
}

/**
 * Add the gateway to WooCommerce
 *
 * @param array $gateways
 * @return array
 */
function wc_add_basecommerce_gateway( $gateways ) {
    $gateways[] = 'WC_BaseCommerce_Gateway';
    return $gateways;
}

/**
 * Register WooCommerce Blocks support
 */
function wc_basecommerce_register_blocks_support() {
    error_log( 'BaseCommerce: wc_basecommerce_register_blocks_support() called' );

    if ( class_exists( 'Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType' ) ) {
        error_log( 'BaseCommerce: AbstractPaymentMethodType class exists' );

        require_once WC_BASECOMMERCE_PLUGIN_PATH . 'includes/class-wc-basecommerce-blocks-support.php';

        add_action(
            'woocommerce_blocks_payment_method_type_registration',
            function( Automattic\WooCommerce\Blocks\Payments\PaymentMethodRegistry $payment_method_registry ) {
                error_log( 'BaseCommerce: Registering payment method with Blocks' );
                $payment_method_registry->register( new WC_BaseCommerce_Blocks_Support() );
                error_log( 'BaseCommerce: Payment method registered with Blocks' );
            }
        );
    } else {
        error_log( 'BaseCommerce: AbstractPaymentMethodType class NOT found - WooCommerce Blocks may not be active' );
    }
}

/**
 * Add plugin action links
 */
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'wc_basecommerce_action_links' );

function wc_basecommerce_action_links( $links ) {
    $plugin_links = array(
        '<a href="' . admin_url( 'admin.php?page=wc-settings&tab=checkout&section=basecommerce' ) . '">' . __( 'Settings', 'wc-basecommerce' ) . '</a>',
    );
    return array_merge( $plugin_links, $links );
}
