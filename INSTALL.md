# Installation Guide - WooCommerce BaseCommerce Payment Gateway

## Quick Start

### Step 1: Install the Plugin

The plugin is located at:
```
/wp-content/plugins/wc-basecommerce-gateway/
```

1. **Activate the Plugin**
   - Go to WordPress Admin Dashboard
   - Navigate to Plugins > Installed Plugins
   - Find "WooCommerce BaseCommerce Payment Gateway"
   - Click "Activate"

### Step 2: Configure the Gateway

1. Go to **WooCommerce > Settings > Payments**
2. Find "BaseCommerce" in the list of payment methods
3. Click "Manage" or "Set up"
4. Configure the following settings:

   **Basic Settings:**
   - Enable/Disable: Check to enable the gateway
   - Title: "Credit Card" (or your preferred title)
   - Description: "Pay securely using your credit card."

   **API Credentials:**
   - API Username: [Your BaseCommerce API Username]
   - API Password: [Your BaseCommerce API Password]
   - API Key: [Your BaseCommerce API Key]

   **Testing:**
   - Test Mode: Enable for testing (uses sandbox)
   - Debug Log: Enable to troubleshoot issues

5. Click "Save changes"

### Step 3: Test the Gateway

1. **Enable Test Mode**
   - Check the "Enable Test Mode" option
   - Use sandbox API credentials

2. **Place a Test Order**
   - Add a product to cart
   - Proceed to checkout
   - Select "Credit Card" as payment method
   - Use a test card number provided by BaseCommerce
   - Complete the order

3. **Verify the Transaction**
   - Check the order status (should be "Processing" or "Completed")
   - View order notes for transaction ID
   - Log in to BaseCommerce sandbox to verify the transaction

### Step 4: Go Live

1. **Get Production Credentials**
   - Log in to your BaseCommerce merchant account
   - Get your production API credentials

2. **Update Settings**
   - Disable "Test Mode"
   - Enter production API credentials
   - Save changes

3. **Verify SSL Certificate**
   - Ensure your site has a valid SSL certificate
   - WooCommerce will show a warning if SSL is not configured

## File Structure

```
wc-basecommerce-gateway/
├── wc-basecommerce-gateway.php          # Main plugin file
├── README.md                             # Documentation
├── INSTALL.md                            # This file
├── includes/
│   ├── class-wc-basecommerce-gateway.php # Gateway class
│   └── basecommerce/                     # BaseCommerce PHP SDK
│       ├── BaseCommerceClient.php       # API client
│       ├── BankCardTransaction.php      # Transaction class
│       ├── Address.php                  # Address class
│       ├── TripleDESService.php         # Encryption
│       ├── CryptInfo.php                # Crypto utilities
│       ├── SettlementBatch.php          # Settlement handling
│       └── [other SDK files]
```

## Troubleshooting

### Plugin Not Showing

- Ensure WooCommerce is installed and activated
- Check if the plugin is activated
- Verify file permissions

### Payment Not Processing

- Enable Debug Log in gateway settings
- Check logs: WooCommerce > Status > Logs
- Look for "basecommerce" log file
- Verify API credentials are correct
- Ensure test mode matches credentials (sandbox vs production)

### SSL Warning

- WooCommerce requires SSL for payment processing
- Install an SSL certificate on your server
- Update WordPress site URL to use https://

### Connection Errors

- Check server allows outbound HTTPS connections
- Verify firewall settings
- Contact your hosting provider if needed

## API Endpoints

- **Production:** https://gateway.basecommerce.com
- **Sandbox:** https://gateway.basecommercesandbox.com

## Support

- Plugin issues: Check the README.md file
- BaseCommerce API: https://basecommerce.com/support
- WooCommerce: https://woocommerce.com/support

## Security Notes

- Never store credit card numbers
- Always use SSL in production
- Keep API credentials secure
- Use strong passwords for WordPress admin
- Regularly update WordPress, WooCommerce, and this plugin

## Next Steps

After installation:

1. Test thoroughly in sandbox mode
2. Review all transactions in BaseCommerce dashboard
3. Configure order status settings in WooCommerce
4. Set up email notifications
5. Test refund functionality
6. Train staff on order management

For detailed documentation, see README.md
