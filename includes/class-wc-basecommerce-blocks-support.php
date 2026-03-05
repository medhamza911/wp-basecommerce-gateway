<?php
/**
 * WooCommerce Blocks Support for BaseCommerce Gateway
 *
 * @package WC_BaseCommerce_Gateway
 */

use Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * BaseCommerce Blocks integration
 */
final class WC_BaseCommerce_Blocks_Support extends AbstractPaymentMethodType {

    /**
     * Payment method name defined by payment methods extending this class.
     *
     * @var string
     */
    protected $name = 'basecommerce';

    /**
     * Gateway instance
     *
     * @var WC_BaseCommerce_Gateway
     */
    private $gateway;

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'woocommerce_rest_checkout_process_payment_with_context', array( $this, 'add_payment_request_data' ), 10, 2 );
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_styles' ) );
    }

    /**
     * Enqueue payment form styles
     */
    public function enqueue_styles() {
        if ( is_checkout() ) {
            wp_enqueue_style(
                'wc-basecommerce-checkout',
                WC_BASECOMMERCE_PLUGIN_URL . 'assets/css/checkout.css',
                array(),
                WC_BASECOMMERCE_VERSION
            );
        }
    }

    /**
     * Initializes the payment method type.
     */
    public function initialize() {
        $this->settings = get_option( 'woocommerce_basecommerce_settings', array() );
        $gateways       = WC()->payment_gateways->payment_gateways();

        if ( isset( $gateways['basecommerce'] ) ) {
            $this->gateway = $gateways['basecommerce'];
        } else {
            error_log( 'BaseCommerce Blocks: Gateway not found in payment gateways' );
        }
    }

    /**
     * Returns if this payment method should be active. If false, the scripts will not be enqueued.
     *
     * @return boolean
     */
    public function is_active() {
        return ! empty( $this->gateway ) && $this->gateway->is_available();
    }

    /**
     * Returns an array of scripts/handles to be registered for this payment method.
     *
     * @return array
     */
    public function get_payment_method_script_handles() {
        $script_asset_path = WC_BASECOMMERCE_PLUGIN_PATH . 'assets/js/blocks/checkout.asset.php';
        $script_asset      = file_exists( $script_asset_path )
            ? require $script_asset_path
            : array(
                'dependencies' => array(),
                'version'      => WC_BASECOMMERCE_VERSION,
            );

        $script_url = WC_BASECOMMERCE_PLUGIN_URL . 'assets/js/blocks/checkout.js';

        error_log( 'BaseCommerce Blocks: Registering script at ' . $script_url );
        error_log( 'BaseCommerce Blocks: Script dependencies = ' . print_r( $script_asset['dependencies'], true ) );

        wp_register_script(
            'wc-basecommerce-blocks',
            $script_url,
            $script_asset['dependencies'],
            $script_asset['version'],
            true
        );

        // Enqueue the script data
        if ( function_exists( 'wp_set_script_translations' ) ) {
            wp_set_script_translations( 'wc-basecommerce-blocks', 'wc-basecommerce' );
        }

        error_log( 'BaseCommerce Blocks: Script registered successfully' );

        return array( 'wc-basecommerce-blocks' );
    }

    /**
     * Returns an array of key=>value pairs of data made available to the payment methods script.
     *
     * @return array
     */
    public function get_payment_method_data() {
        $data = array(
            'title'       => ! empty( $this->gateway ) ? $this->gateway->title : 'Credit Card',
            'description' => ! empty( $this->gateway ) ? $this->gateway->description : '',
            'supports'    => $this->get_supported_features(),
            'testMode'    => ! empty( $this->gateway ) && isset( $this->gateway->testmode ) ? $this->gateway->testmode : false,
        );

        error_log( 'BaseCommerce Blocks: Payment method data = ' . print_r( $data, true ) );

        return $data;
    }

    /**
     * Get supported features
     *
     * @return array
     */
    public function get_supported_features() {
        $gateway_supports = $this->gateway->supports;
        $supported_features = array();

        if ( in_array( 'products', $gateway_supports, true ) ) {
            $supported_features[] = 'products';
        }

        return $supported_features;
    }

    /**
     * Add payment request data to the request
     *
     * @param \PaymentContext $context Payment context.
     * @param \PaymentResult  $result  Payment result.
     */
    public function add_payment_request_data( $context, &$result ) {
        error_log( 'BaseCommerce Blocks: add_payment_request_data hook called' );
        error_log( 'BaseCommerce Blocks: Payment method = ' . $context->payment_method );

        if ( 'basecommerce' === $context->payment_method ) {
            $data = $context->payment_data;

            error_log( 'BaseCommerce Blocks: Raw payment data received = ' . print_r( $data, true ) );

            // Data is already in the correct format, just use it directly
            $payment_data = $data;

            error_log( 'BaseCommerce Blocks: Using payment data = ' . print_r( $payment_data, true ) );

            // Store data in both $_POST and a transient for reliability
            // WooCommerce Blocks may not preserve $_POST between hooks
            $card_data = array(
                'card_number' => ! empty( $payment_data['basecommerce-card-number'] ) ? sanitize_text_field( $payment_data['basecommerce-card-number'] ) : '',
                'card_expiry' => ! empty( $payment_data['basecommerce-card-expiry'] ) ? sanitize_text_field( $payment_data['basecommerce-card-expiry'] ) : '',
                'card_cvc'    => ! empty( $payment_data['basecommerce-card-cvc'] ) ? sanitize_text_field( $payment_data['basecommerce-card-cvc'] ) : '',
            );

            // Store in transient with user session key
            $session_key = 'basecommerce_payment_' . md5( WC()->session->get_customer_id() . time() );
            set_transient( $session_key, $card_data, 300 ); // 5 minutes

            // Also store in a global variable as fallback
            global $basecommerce_card_data;
            $basecommerce_card_data = $card_data;

            // Set POST data for backward compatibility
            $_POST['basecommerce_card_number'] = $card_data['card_number'];
            $_POST['basecommerce_card_expiry'] = $card_data['card_expiry'];
            $_POST['basecommerce_card_cvc']    = $card_data['card_cvc'];
            $_POST['basecommerce_session_key'] = $session_key;

            error_log( 'BaseCommerce Blocks: Card data stored - Session key: ' . $session_key );
            error_log( 'BaseCommerce Blocks: Card number length: ' . strlen( $card_data['card_number'] ) );
            error_log( 'BaseCommerce Blocks: Card expiry: ' . $card_data['card_expiry'] );
            error_log( 'BaseCommerce Blocks: Card CVC length: ' . strlen( $card_data['card_cvc'] ) );
        }
    }
}
