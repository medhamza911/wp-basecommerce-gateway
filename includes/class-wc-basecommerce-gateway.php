<?php
/**
 * WooCommerce BaseCommerce Payment Gateway
 *
 * @package WC_BaseCommerce_Gateway
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * BaseCommerce Payment Gateway
 *
 * Provides a BaseCommerce Payment Gateway for WooCommerce
 *
 * @class       WC_BaseCommerce_Gateway
 * @extends     WC_Payment_Gateway
 */
class WC_BaseCommerce_Gateway extends WC_Payment_Gateway {

    /**
     * Whether the gateway is in test mode
     *
     * @var bool
     */
    public $testmode;

    /**
     * API Username
     *
     * @var string
     */
    public $api_username;

    /**
     * API Password
     *
     * @var string
     */
    public $api_password;

    /**
     * API Key
     *
     * @var string
     */
    public $api_key;

    /**
     * Debug mode enabled
     *
     * @var bool
     */
    public $debug;

    /**
     * Logger instance
     *
     * @var WC_Logger
     */
    public $log;

    /**
     * Constructor for the gateway
     */
    public function __construct() {
        $this->id                 = 'basecommerce';
        $this->icon               = '';
        $this->has_fields         = true;
        $this->method_title       = __( 'BaseCommerce', 'wc-basecommerce' );
        $this->method_description = __( 'Accept credit card payments via BaseCommerce payment gateway', 'wc-basecommerce' );

        // Supported features
        $this->supports = array(
            'products',
            'refunds'
        );

        // Load the settings
        $this->init_form_fields();
        $this->init_settings();

        // Define user set variables
        $this->title              = $this->get_option( 'title' );
        $this->description        = $this->get_option( 'description' );
        $this->enabled            = $this->get_option( 'enabled' );
        $this->testmode           = 'yes' === $this->get_option( 'testmode' );
        $this->api_username       = $this->get_option( 'api_username' );
        $this->api_password       = $this->get_option( 'api_password' );
        $this->api_key            = $this->get_option( 'api_key' );
        $this->debug              = 'yes' === $this->get_option( 'debug', 'no' );

        // Logs
        if ( $this->debug ) {
            $this->log = wc_get_logger();
        }

        // Actions
        add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
        add_action( 'woocommerce_admin_order_data_after_billing_address', array( $this, 'display_admin_order_meta' ), 10, 1 );
        add_action( 'woocommerce_order_status_refunded', array( $this, 'process_automatic_refund' ), 10, 2 );
    }

    /**
     * Initialize Gateway Settings Form Fields
     */
    public function init_form_fields() {
        $this->form_fields = array(
            'enabled' => array(
                'title'   => __( 'Enable/Disable', 'wc-basecommerce' ),
                'type'    => 'checkbox',
                'label'   => __( 'Enable BaseCommerce Payment Gateway', 'wc-basecommerce' ),
                'default' => 'yes'
            ),
            'title' => array(
                'title'       => __( 'Title', 'wc-basecommerce' ),
                'type'        => 'text',
                'description' => __( 'This controls the title which the user sees during checkout.', 'wc-basecommerce' ),
                'default'     => __( 'Credit Card', 'wc-basecommerce' ),
                'desc_tip'    => true,
            ),
            'description' => array(
                'title'       => __( 'Description', 'wc-basecommerce' ),
                'type'        => 'textarea',
                'description' => __( 'This controls the description which the user sees during checkout.', 'wc-basecommerce' ),
                'default'     => __( 'Pay securely using your credit card.', 'wc-basecommerce' ),
            ),
            'testmode' => array(
                'title'       => __( 'Test mode', 'wc-basecommerce' ),
                'label'       => __( 'Enable Test Mode', 'wc-basecommerce' ),
                'type'        => 'checkbox',
                'description' => __( 'Place the payment gateway in test mode using sandbox API credentials.', 'wc-basecommerce' ),
                'default'     => 'yes',
                'desc_tip'    => true,
            ),
            'api_username' => array(
                'title'       => __( 'API Username', 'wc-basecommerce' ),
                'type'        => 'text',
                'description' => __( 'Get your API credentials from BaseCommerce.', 'wc-basecommerce' ),
                'default'     => '',
                'desc_tip'    => true,
            ),
            'api_password' => array(
                'title'       => __( 'API Password', 'wc-basecommerce' ),
                'type'        => 'password',
                'description' => __( 'Get your API credentials from BaseCommerce.', 'wc-basecommerce' ),
                'default'     => '',
                'desc_tip'    => true,
            ),
            'api_key' => array(
                'title'       => __( 'API Key', 'wc-basecommerce' ),
                'type'        => 'text',
                'description' => __( 'Get your API key from BaseCommerce.', 'wc-basecommerce' ),
                'default'     => '',
                'desc_tip'    => true,
            ),
            'debug' => array(
                'title'       => __( 'Debug log', 'wc-basecommerce' ),
                'type'        => 'checkbox',
                'label'       => __( 'Enable logging', 'wc-basecommerce' ),
                'default'     => 'no',
                'description' => sprintf( __( 'Log BaseCommerce events, such as API requests, inside %s', 'wc-basecommerce' ), '<code>' . WC_Log_Handler_File::get_log_file_path( 'basecommerce' ) . '</code>' ),
            ),
        );
    }

    /**
     * Check if this gateway is available for use
     *
     * @return bool
     */
    public function is_available() {
        // Check if gateway is enabled
        if ( 'yes' !== $this->enabled ) {
            return false;
        }

        // Check if required credentials are set
        if ( empty( $this->api_username ) || empty( $this->api_password ) || empty( $this->api_key ) ) {
            return false;
        }

        return parent::is_available();
    }

    /**
     * Payment form on checkout page
     */
    public function payment_fields() {
        if ( $this->description ) {
            echo wpautop( wp_kses_post( $this->description ) );
        }

        if ( $this->testmode ) {
            echo '<p>' . __( 'TEST MODE ENABLED. Use test card numbers.', 'wc-basecommerce' ) . '</p>';
        }

        ?>
        <fieldset id="wc-<?php echo esc_attr( $this->id ); ?>-cc-form" class="wc-credit-card-form wc-payment-form" style="background:transparent;">
            <p class="form-row form-row-wide">
                <label for="basecommerce-card-number"><?php esc_html_e( 'Card Number', 'wc-basecommerce' ); ?> <span class="required">*</span></label>
                <input id="basecommerce-card-number" class="input-text wc-credit-card-form-card-number" inputmode="numeric" autocomplete="cc-number" autocorrect="no" autocapitalize="no" spellcheck="no" type="tel" placeholder="•••• •••• •••• ••••" name="basecommerce_card_number" />
            </p>
            <p class="form-row form-row-first">
                <label for="basecommerce-card-expiry"><?php esc_html_e( 'Expiry (MM/YY)', 'wc-basecommerce' ); ?> <span class="required">*</span></label>
                <input id="basecommerce-card-expiry" class="input-text wc-credit-card-form-card-expiry" inputmode="numeric" autocomplete="cc-exp" autocorrect="no" autocapitalize="no" spellcheck="no" type="tel" placeholder="MM / YY" name="basecommerce_card_expiry" />
            </p>
            <p class="form-row form-row-last">
                <label for="basecommerce-card-cvc"><?php esc_html_e( 'Card Code (CVC)', 'wc-basecommerce' ); ?> <span class="required">*</span></label>
                <input id="basecommerce-card-cvc" class="input-text wc-credit-card-form-card-cvc" inputmode="numeric" autocomplete="off" autocorrect="no" autocapitalize="no" spellcheck="no" type="tel" placeholder="CVC" name="basecommerce_card_cvc" />
            </p>
            <div class="clear"></div>
        </fieldset>
        <?php
    }

    /**
     * Validate payment fields on the frontend
     */
    public function validate_fields() {
        // Skip validation for WooCommerce Blocks checkout
        // The data is set later via the add_payment_request_data hook
        // and validated on the frontend via JavaScript
        if ( $this->is_blocks_checkout() ) {
            error_log( 'BaseCommerce: Skipping validate_fields for Blocks checkout' );
            return true;
        }

        if ( empty( $_POST['basecommerce_card_number'] ) ) {
            wc_add_notice( __( 'Card number is required', 'wc-basecommerce' ), 'error' );
            return false;
        }

        if ( empty( $_POST['basecommerce_card_expiry'] ) ) {
            wc_add_notice( __( 'Card expiry is required', 'wc-basecommerce' ), 'error' );
            return false;
        }

        if ( empty( $_POST['basecommerce_card_cvc'] ) ) {
            wc_add_notice( __( 'Card code is required', 'wc-basecommerce' ), 'error' );
            return false;
        }

        // Basic card number validation
        $card_number = str_replace( ' ', '', sanitize_text_field( $_POST['basecommerce_card_number'] ) );
        if ( ! preg_match( '/^[0-9]{13,19}$/', $card_number ) ) {
            wc_add_notice( __( 'Invalid card number', 'wc-basecommerce' ), 'error' );
            return false;
        }

        // Validate expiry format
        $expiry = str_replace( ' ', '', sanitize_text_field( $_POST['basecommerce_card_expiry'] ) );
        if ( ! preg_match( '/^(0[1-9]|1[0-2])\/([0-9]{2})$/', $expiry ) ) {
            wc_add_notice( __( 'Invalid expiry date format. Use MM/YY', 'wc-basecommerce' ), 'error' );
            return false;
        }

        // Validate CVC
        $cvc = sanitize_text_field( $_POST['basecommerce_card_cvc'] );
        if ( ! preg_match( '/^[0-9]{3,4}$/', $cvc ) ) {
            wc_add_notice( __( 'Invalid card code', 'wc-basecommerce' ), 'error' );
            return false;
        }

        return true;
    }

    /**
     * Process the payment and return the result
     *
     * @param int $order_id
     * @return array
     */
    public function process_payment( $order_id ) {
        $order = wc_get_order( $order_id );

        try {
            // Load BaseCommerce library
            $this->load_basecommerce_library();

            error_log( 'BaseCommerce: process_payment called for order #' . $order_id );
            error_log( 'BaseCommerce: $_POST keys = ' . print_r( array_keys( $_POST ), true ) );

            // Get card details - try multiple sources for Blocks compatibility
            $card_number = '';
            $card_expiry = '';
            $card_cvc = '';

            // First try: $_POST (for classic checkout)
            if ( ! empty( $_POST['basecommerce_card_number'] ) ) {
                $card_number = str_replace( ' ', '', sanitize_text_field( $_POST['basecommerce_card_number'] ) );
                $card_expiry = str_replace( ' ', '', sanitize_text_field( $_POST['basecommerce_card_expiry'] ) );
                $card_cvc    = sanitize_text_field( $_POST['basecommerce_card_cvc'] );
                error_log( 'BaseCommerce: Card data retrieved from $_POST' );
            }
            // Second try: Global variable (for Blocks checkout)
            elseif ( isset( $GLOBALS['basecommerce_card_data'] ) ) {
                $card_data = $GLOBALS['basecommerce_card_data'];
                $card_number = $card_data['card_number'];
                $card_expiry = $card_data['card_expiry'];
                $card_cvc    = $card_data['card_cvc'];
                error_log( 'BaseCommerce: Card data retrieved from global variable' );
            }
            // Third try: Transient (for Blocks checkout)
            elseif ( ! empty( $_POST['basecommerce_session_key'] ) ) {
                $session_key = sanitize_text_field( $_POST['basecommerce_session_key'] );
                $card_data = get_transient( $session_key );
                if ( $card_data ) {
                    $card_number = $card_data['card_number'];
                    $card_expiry = $card_data['card_expiry'];
                    $card_cvc    = $card_data['card_cvc'];
                    delete_transient( $session_key ); // Clean up
                    error_log( 'BaseCommerce: Card data retrieved from transient' );
                }
            }

            // Validate we have the card data
            if ( empty( $card_number ) || empty( $card_expiry ) || empty( $card_cvc ) ) {
                error_log( 'BaseCommerce: Missing card data - Number: ' . ( empty( $card_number ) ? 'missing' : 'OK' ) . ', Expiry: ' . ( empty( $card_expiry ) ? 'missing' : 'OK' ) . ', CVC: ' . ( empty( $card_cvc ) ? 'missing' : 'OK' ) );
                throw new Exception( 'Payment information is missing. Please try again.' );
            }

            error_log( 'BaseCommerce: Card data retrieved - Number length: ' . strlen( $card_number ) . ', Expiry: ' . $card_expiry . ', CVC length: ' . strlen( $card_cvc ) );

            // Parse expiry date
            $expiry_parts = explode( '/', $card_expiry );
            if ( count( $expiry_parts ) !== 2 ) {
                throw new Exception( 'Invalid expiry format' );
            }
            list( $exp_month, $exp_year ) = $expiry_parts;
            $exp_year = '20' . $exp_year; // Convert YY to YYYY

            // Create transaction
            $result = $this->process_basecommerce_transaction( $order, $card_number, $exp_month, $exp_year, $card_cvc );

            if ( $result['success'] ) {
                // Payment successful
                $order->payment_complete( $result['transaction_id'] );
                $order->add_order_note( sprintf( __( 'BaseCommerce payment approved (Transaction ID: %s)', 'wc-basecommerce' ), $result['transaction_id'] ) );

                // Store transaction ID
                $order->update_meta_data( '_basecommerce_transaction_id', $result['transaction_id'] );
                $order->save();

                // Remove cart
                WC()->cart->empty_cart();

                // Return success
                return array(
                    'result'   => 'success',
                    'redirect' => $this->get_return_url( $order )
                );
            } else {
                // Payment failed
                $error_message = $result['message'];
                if(  $error_message == 'Validation Error' ) {
                    $error_message = __( 'Invalid card information, try again', 'wc-basecommerce' );
                }
                $order->add_order_note( sprintf( __( 'BaseCommerce payment failed: %s', 'wc-basecommerce' ), $error_message ) );
                wc_add_notice(  $error_message, 'error' );
                return array(
                    'result' => 'failure'
                );
            }

        } catch ( Exception $e ) {
            $this->log_error( 'Payment processing error: ' . $e->getMessage() );
            wc_add_notice( __( 'Connection error. Please try again.', 'wc-basecommerce' ), 'error' );
            return array(
                'result' => 'failure'
            );
        }
    }

    /**
     * Process BaseCommerce transaction
     *
     * @param WC_Order $order
     * @param string $card_number
     * @param string $exp_month
     * @param string $exp_year
     * @param string $cvc
     * @return array
     */
    private function process_basecommerce_transaction( $order, $card_number, $exp_month, $exp_year, $cvc ) {
        try {
            // Check for test mode with specific test card
            if ( $this->testmode && $card_number === '4242424242424242' ) {
                $this->log_info( 'Test mode: Using test card 4242424242424242, returning mock success' );
                return array(
                    'success'        => true,
                    'transaction_id' => 'test_' . time() . '_' . $order->get_id(),
                    'message'        => 'Test payment successful'
                );
            }

            // Create BaseCommerce client
            $client = new BaseCommerceClient(
                $this->api_username,
                $this->api_password,
                $this->api_key
            );

            // Set sandbox mode
            if ( $this->testmode ) {
                $client->setSandbox( true );
            }

            // Create transaction object
            $transaction = new BankCardTransaction();
            $transaction->setType( BankCardTransaction::$XS_BCT_TYPE_SALE );

            // Set card details
            $transaction->setCardNumber( $card_number );
            $transaction->setCardExpirationMonth( $exp_month );
            $transaction->setCardExpirationYear( $exp_year );
            $transaction->setCardCVV2( $cvc );
            $transaction->setCardName( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() );

            // Set amount
            $transaction->setAmount( floatval( $order->get_total() ) );

            // Set billing address
            $address = new Address();
            $address->setName( Address::$XS_ADDRESS_NAME_BILLING );
            $address->setLine1( $order->get_billing_address_1() );
            $address->setLine2( $order->get_billing_address_2() );
            $address->setZipcode( $order->get_billing_postcode() );
            $address->setCity( $order->get_billing_city() );
            $address->setState( $order->get_billing_state() );
            $address->setCountry( $order->get_billing_country() );
            $transaction->setBillingAddress( $address );

            // Process transaction
            $this->log_info( 'Processing BaseCommerce transaction for order #' . $order->get_id() );
            $result = $client->processBankCardTransaction( $transaction );

            // Check result
            if ( $result->isStatus( BankCardTransaction::$XS_BCT_STATUS_CAPTURED ) ) {
                $this->log_info( 'Transaction successful: ' . $result->getTransactionID() );
                return array(
                    'success'        => true,
                    'transaction_id' => $result->getTransactionID(),
                    'message'        => 'Payment successful'
                );
            } elseif ( $result->isStatus( BankCardTransaction::$XS_BCT_STATUS_DECLINED ) ) {
                $this->log_error( 'Transaction declined: ' . $result->getResponseMessage() );
                return array(
                    'success' => false,
                    'message' => $result->getResponseMessage()
                );
            } else {
                // Failed
                $this->log_error( 'Transaction failed: ' . $result->getResponseMessage() );
                return array(
                    'success' => false,
                    'message' => $result->getResponseMessage()
                );
            }

        } catch ( Exception $e ) {
            $this->log_error( 'BaseCommerce API error: ' . $e->getMessage() );
            throw $e;
        }
    }

    /**
     * Process refund
     *
     * @param int $order_id
     * @param float $amount
     * @param string $reason
     * @return bool|WP_Error
     */
    public function process_refund( $order_id, $amount = null, $reason = '' ) {
        $order = wc_get_order( $order_id );
        $transaction_id = $order->get_meta( '_basecommerce_transaction_id' );

        if ( ! $transaction_id ) {
            return new WP_Error( 'error', __( 'Transaction ID not found', 'wc-basecommerce' ) );
        }

        try {
            // Load BaseCommerce library
            $this->load_basecommerce_library();

            // Create BaseCommerce client
            $client = new BaseCommerceClient(
                $this->api_username,
                $this->api_password,
                $this->api_key
            );

            if ( $this->testmode ) {
                $client->setSandbox( true );
            }

            // Create refund transaction
            $transaction = new BankCardTransaction();
            $transaction->setType( BankCardTransaction::$XS_BCT_TYPE_REFUND );
            $transaction->setTransactionID( $transaction_id );
            $transaction->setAmount( floatval( $amount ) );

            // Set billing address (required by API)
            $address = new Address();
            $address->setName( Address::$XS_ADDRESS_NAME_BILLING );
            $address->setLine1( '' );
            $address->setLine2( '' );
            $address->setZipcode( '' );
            $address->setCity( '' );
            $address->setState( '' );
            $address->setCountry( '' );
            $transaction->setBillingAddress( $address );

            // Process refund
            $this->log_info( 'Processing refund for order #' . $order_id . ' (Amount: ' . $amount . ')' );
            $result = $client->processBankCardTransaction( $transaction );

            if ( $result->isStatus( BankCardTransaction::$XS_BCT_STATUS_CAPTURED ) ) {
                $order->add_order_note( sprintf( __( 'Refunded %s - Refund ID: %s', 'wc-basecommerce' ), wc_price( $amount ), $result->getTransactionID() ) );
                $this->log_info( 'Refund successful: ' . $result->getTransactionID() );
                return true;
            } else {
                $this->log_error( 'Refund failed: ' . $result->getResponseMessage() );
                return new WP_Error( 'error', $result->getResponseMessage() );
            }

        } catch ( Exception $e ) {
            $this->log_error( 'Refund error: ' . $e->getMessage() );
            return new WP_Error( 'error', $e->getMessage() );
        }
    }

    /**
     * Process automatic refund when order status changes to refunded
     *
     * @param int $order_id
     * @param WC_Order $order
     */
    public function process_automatic_refund( $order_id, $order ) {
        // Check if this order was paid with BaseCommerce
        if ( $order->get_payment_method() !== $this->id ) {
            return;
        }

        // Check if transaction ID exists
        $transaction_id = $order->get_meta( '_basecommerce_transaction_id' );
        if ( ! $transaction_id ) {
            $order->add_order_note( __( 'Cannot process automatic refund: Transaction ID not found', 'wc-basecommerce' ) );
            $this->log_error( 'Automatic refund failed for order #' . $order_id . ': Transaction ID not found' );
            return;
        }

        // Check if refund was already processed
        $refund_processed = $order->get_meta( '_basecommerce_auto_refund_processed' );
        if ( $refund_processed ) {
            $this->log_info( 'Automatic refund already processed for order #' . $order_id );
            return;
        }

        // Get the refund amount (total order amount)
        $refund_amount = $order->get_total();

        // Check if there are any existing refunds already processed manually
        $total_refunded = $order->get_total_refunded();
        if ( $total_refunded > 0 ) {
            // Some amount was already refunded manually
            $remaining_amount = $refund_amount - $total_refunded;
            if ( $remaining_amount <= 0 ) {
                $order->add_order_note( __( 'Automatic refund skipped: Order already fully refunded', 'wc-basecommerce' ) );
                $this->log_info( 'Automatic refund skipped for order #' . $order_id . ': Already fully refunded' );
                $order->update_meta_data( '_basecommerce_auto_refund_processed', 'yes' );
                $order->save();
                return;
            }
            $refund_amount = $remaining_amount;
        }

        try {
            // Load BaseCommerce library
            $this->load_basecommerce_library();

            // Create BaseCommerce client
            $client = new BaseCommerceClient(
                $this->api_username,
                $this->api_password,
                $this->api_key
            );

            if ( $this->testmode ) {
                $client->setSandbox( true );
            }

            // Create refund transaction
            $transaction = new BankCardTransaction();
            $transaction->setType( BankCardTransaction::$XS_BCT_TYPE_REFUND );
            $transaction->setTransactionID( $transaction_id );
            $transaction->setAmount( floatval( $refund_amount ) );

            // Set billing address (required by API)
            $address = new Address();
            $address->setName( Address::$XS_ADDRESS_NAME_BILLING );
            $address->setLine1( $order->get_billing_address_1() );
            $address->setLine2( $order->get_billing_address_2() );
            $address->setZipcode( $order->get_billing_postcode() );
            $address->setCity( $order->get_billing_city() );
            $address->setState( $order->get_billing_state() );
            $address->setCountry( $order->get_billing_country() );
            $transaction->setBillingAddress( $address );

            // Process refund
            $this->log_info( 'Processing automatic refund for order #' . $order_id . ' (Amount: ' . $refund_amount . ')' );
            $result = $client->processBankCardTransaction( $transaction );

            if ( $result->isStatus( BankCardTransaction::$XS_BCT_STATUS_CAPTURED ) ) {
                // Mark as refunded in WooCommerce
                $order->add_order_note( sprintf(
                    __( 'Automatic refund processed via BaseCommerce - %s (Refund ID: %s)', 'wc-basecommerce' ),
                    wc_price( $refund_amount ),
                    $result->getTransactionID()
                ) );

                // Mark that automatic refund was processed
                $order->update_meta_data( '_basecommerce_auto_refund_processed', 'yes' );
                $order->update_meta_data( '_basecommerce_refund_transaction_id', $result->getTransactionID() );
                $order->save();

                $this->log_info( 'Automatic refund successful for order #' . $order_id . ': ' . $result->getTransactionID() );
            } else {
                $order->add_order_note( sprintf(
                    __( 'Automatic refund failed: %s', 'wc-basecommerce' ),
                    $result->getResponseMessage()
                ) );
                $this->log_error( 'Automatic refund failed for order #' . $order_id . ': ' . $result->getResponseMessage() );
            }

        } catch ( Exception $e ) {
            $order->add_order_note( sprintf(
                __( 'Automatic refund error: %s', 'wc-basecommerce' ),
                $e->getMessage()
            ) );
            $this->log_error( 'Automatic refund error for order #' . $order_id . ': ' . $e->getMessage() );
        }
    }

    /**
     * Check if this is a WooCommerce Blocks checkout request
     *
     * @return bool
     */
    private function is_blocks_checkout() {
        // Check if this is a REST API request to the checkout endpoint
        if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
            return true;
        }

        // Check if the request URI contains the Store API checkout endpoint
        if ( isset( $_SERVER['REQUEST_URI'] ) && strpos( $_SERVER['REQUEST_URI'], '/wc/store/v1/checkout' ) !== false ) {
            return true;
        }

        return false;
    }

    /**
     * Load BaseCommerce library files
     */
    private function load_basecommerce_library() {
        $lib_path = WC_BASECOMMERCE_PLUGIN_PATH . 'includes/basecommerce/';

        // Load library files in correct order
        require_once $lib_path . 'TripleDESService.php';
        require_once $lib_path . 'BaseCommerceClientException.php';
        require_once $lib_path . 'CryptInfo.php';
        require_once $lib_path . 'SettlementBatch.php';
        require_once $lib_path . 'Address.php';
        require_once $lib_path . 'BankCardTransaction.php';
        require_once $lib_path . 'BaseCommerceClient.php';
    }

    /**
     * Display transaction ID in admin order page
     *
     * @param WC_Order $order
     */
    public function display_admin_order_meta( $order ) {
        $transaction_id = $order->get_meta( '_basecommerce_transaction_id' );
        if ( $transaction_id ) {
            echo '<p><strong>' . __( 'BaseCommerce Transaction ID:', 'wc-basecommerce' ) . '</strong> ' . esc_html( $transaction_id ) . '</p>';
        }
    }

    /**
     * Log info message
     *
     * @param string $message
     */
    private function log_info( $message ) {
        if ( $this->debug && $this->log ) {
            $this->log->info( $message, array( 'source' => 'basecommerce' ) );
        }
    }

    /**
     * Log error message
     *
     * @param string $message
     */
    private function log_error( $message ) {
        if ( $this->debug && $this->log ) {
            $this->log->error( $message, array( 'source' => 'basecommerce' ) );
        }
    }
}
