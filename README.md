# WooCommerce BaseCommerce Payment Gateway

A WooCommerce payment gateway plugin that integrates BaseCommerce payment processing for accepting credit card payments.

## Description

This plugin allows you to accept credit card payments directly on your WooCommerce store using the BaseCommerce payment gateway. It supports both sandbox (testing) and production environments.

## Features

- Accept credit card payments via BaseCommerce
- Support for sandbox/test mode
- Process refunds directly from WooCommerce
- Detailed transaction logging
- Secure payment processing with TripleDES encryption
- AVS (Address Verification System) support
- Support for SALE, REFUND, and VOID transactions

## Requirements

- WordPress 5.0 or higher
- WooCommerce 4.0 or higher
- PHP 7.4 or higher
- SSL certificate (required for processing live payments)
- BaseCommerce merchant account

## Installation

1. Upload the `wc-basecommerce-gateway` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to WooCommerce > Settings > Payments
4. Click on "BaseCommerce" to configure the payment gateway

## Configuration

### Settings

1. **Enable/Disable**: Enable or disable the payment gateway
2. **Title**: Payment method title shown to customers during checkout (default: "Credit Card")
3. **Description**: Payment method description shown to customers (default: "Pay securely using your credit card.")
4. **Test Mode**: Enable to use sandbox environment for testing
5. **API Username**: Your BaseCommerce API username
6. **API Password**: Your BaseCommerce API password
7. **API Key**: Your BaseCommerce API key
8. **Debug Log**: Enable detailed logging for troubleshooting

### Getting API Credentials

1. Log in to your BaseCommerce merchant account
2. Navigate to Settings > API Credentials
3. Copy your API Username, Password, and Key
4. Paste them into the plugin settings

## Testing

To test the gateway:

1. Enable "Test Mode" in the gateway settings
2. Enter your sandbox API credentials
3. Use test card numbers provided by BaseCommerce
4. Process test transactions

## Supported Features

### Payment Processing
- Credit card payments (Visa, MasterCard, American Express, Discover)
- Real-time transaction processing
- Secure card data handling

### Refunds
- Full refunds
- Partial refunds
- Refund processing directly from WooCommerce order page

### Transaction Management
- Transaction ID storage
- Order notes for all transactions
- Admin order meta display

## Security

- PCI DSS compliant (card data is never stored)
- TripleDES encryption for all API communications
- SSL/TLS encryption required
- Secure credential storage

## Troubleshooting

### Enable Debug Logging

1. Go to WooCommerce > Settings > Payments > BaseCommerce
2. Enable "Debug log"
3. View logs at: WooCommerce > Status > Logs
4. Look for logs with source "basecommerce"

### Common Issues

**Payment fails with "Connection error"**
- Check your API credentials
- Verify your server can make outbound HTTPS requests
- Check if test mode setting matches your credentials (sandbox vs production)

**"Invalid Credentials" error**
- Double-check API Username, Password, and Key
- Ensure you're using the correct credentials for your environment (test/production)

**Card declined**
- Verify billing address matches card details
- Check with card issuer for decline reason
- Review transaction in BaseCommerce merchant portal

## API Endpoints

- Production: `https://gateway.basecommerce.com`
- Sandbox: `https://gateway.basecommercesandbox.com`

## Developer Information

### Hooks and Filters

The plugin provides the following hooks for customization:

```php
// Modify gateway settings
add_filter( 'woocommerce_basecommerce_settings', 'custom_basecommerce_settings' );

// Modify transaction data before processing
add_filter( 'woocommerce_basecommerce_transaction_data', 'custom_transaction_data', 10, 2 );
```

### Transaction Statuses

- `CAPTURED`: Transaction successful
- `DECLINED`: Card declined by issuer
- `FAILED`: Transaction failed
- `VOIDED`: Transaction voided

## File Structure

```
wc-basecommerce-gateway/
├── wc-basecommerce-gateway.php          # Main plugin file
├── README.md                             # This file
├── includes/
│   ├── class-wc-basecommerce-gateway.php # Gateway class
│   └── basecommerce/                     # BaseCommerce PHP SDK
│       ├── BaseCommerceClient.php
│       ├── BankCardTransaction.php
│       ├── Address.php
│       ├── TripleDESService.php
│       └── [other SDK files]
```

## Support

For plugin support:
- Create an issue in the plugin repository
- Contact your BaseCommerce account manager

For BaseCommerce API support:
- Visit https://basecommerce.com/support
- Email: support@basecommerce.com

## Changelog

### 1.0.0
- Initial release
- Support for credit card payments
- Refund functionality
- Test/Production mode
- Debug logging

## License

This plugin is licensed under the GPL v2 or later.

## Credits

Built based on the BaseCommerce PHP SDK and WooCommerce payment gateway API.
