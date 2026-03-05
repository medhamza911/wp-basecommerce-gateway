<?php
/**
 * Gateway Debug Test Script
 *
 * Add this code to your theme's functions.php temporarily to test if the gateway is loaded
 * Remove after testing
 */

add_action('wp_footer', function() {
    if (!is_checkout()) {
        return;
    }

    ?>
    <script>
    console.log('=== BaseCommerce Gateway Debug ===');
    console.log('WC Blocks Registry:', window.wc?.wcBlocksRegistry);
    console.log('WC Settings:', window.wc?.wcSettings);
    console.log('BaseCommerce Data:', window.wc?.wcSettings?.getSetting?.('basecommerce_data'));
    console.log('All Payment Settings:', window.wc?.wcSettings?.allSettings);
    </script>
    <?php
});

add_action('init', function() {
    if (class_exists('WC_Payment_Gateways')) {
        $gateways = WC()->payment_gateways->payment_gateways();
        error_log('=== BaseCommerce Gateway Test ===');
        error_log('All registered gateways: ' . implode(', ', array_keys($gateways)));

        if (isset($gateways['basecommerce'])) {
            error_log('✓ BaseCommerce gateway IS registered');
            error_log('Gateway enabled: ' . $gateways['basecommerce']->enabled);
            error_log('Gateway title: ' . $gateways['basecommerce']->title);
            error_log('Has fields: ' . ($gateways['basecommerce']->has_fields ? 'yes' : 'no'));
            error_log('Is available: ' . ($gateways['basecommerce']->is_available() ? 'YES' : 'NO'));

            if (!$gateways['basecommerce']->is_available()) {
                error_log('  - Enabled setting: ' . $gateways['basecommerce']->enabled);
                error_log('  - API Username: ' . (empty($gateways['basecommerce']->api_username) ? 'EMPTY' : 'SET'));
                error_log('  - API Password: ' . (empty($gateways['basecommerce']->api_password) ? 'EMPTY' : 'SET'));
                error_log('  - API Key: ' . (empty($gateways['basecommerce']->api_key) ? 'EMPTY' : 'SET'));
            }
        } else {
            error_log('✗ BaseCommerce gateway NOT registered');
        }
    }
}, 100);
