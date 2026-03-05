<?php
/**
 * Debug Information Script
 *
 * Add this to your functions.php temporarily to debug why the gateway isn't showing
 * Remove after debugging
 */

// Debug: Check if gateway is registered
add_action( 'init', function() {
    if ( class_exists( 'WC_Payment_Gateways' ) ) {
        $gateways = WC()->payment_gateways->payment_gateways();
        error_log( 'Available Payment Gateways: ' . print_r( array_keys( $gateways ), true ) );

        if ( isset( $gateways['basecommerce'] ) ) {
            error_log( 'BaseCommerce Gateway Found!' );
            error_log( 'Gateway Enabled: ' . $gateways['basecommerce']->enabled );
            error_log( 'Gateway Available: ' . ( $gateways['basecommerce']->is_available() ? 'YES' : 'NO' ) );
            error_log( 'Gateway Settings: ' . print_r( $gateways['basecommerce']->settings, true ) );
        } else {
            error_log( 'BaseCommerce Gateway NOT Found!' );
        }
    }
}, 100 );

// Debug: Check plugin constants
add_action( 'init', function() {
    if ( defined( 'WC_BASECOMMERCE_VERSION' ) ) {
        error_log( 'BaseCommerce Plugin Loaded - Version: ' . WC_BASECOMMERCE_VERSION );
        error_log( 'Plugin Path: ' . WC_BASECOMMERCE_PLUGIN_PATH );
    } else {
        error_log( 'BaseCommerce Plugin Constants NOT defined!' );
    }
}, 99 );
