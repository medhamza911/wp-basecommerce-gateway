# BaseCommerce Gateway Troubleshooting Guide

## Payment Method Not Showing on Checkout

If the BaseCommerce payment method is not appearing on your checkout page, follow these steps:

### Step 1: Check Plugin Activation

1. Go to **WordPress Admin > Plugins**
2. Verify "WooCommerce BaseCommerce Payment Gateway" is **Active**
3. If not, click **Activate**

### Step 2: Verify WooCommerce is Active

1. Ensure WooCommerce plugin is installed and active
2. If you see an error notice about WooCommerce being required, install WooCommerce first

### Step 3: Enable the Gateway in Settings

**This is the most common issue!**

1. Go to **WooCommerce > Settings > Payments**
2. Look for "BaseCommerce" in the payment methods list
3. **Toggle the switch to ON** (it should turn blue/enabled)
4. Click **"Manage"** or **"Set up"**
5. Check the box: **☑ Enable BaseCommerce Payment Gateway**
6. Fill in ALL required fields:
   - **Title**: Credit Card (or your preferred name)
   - **Description**: Pay securely using your credit card
   - **API Username**: Your BaseCommerce API username
   - **API Password**: Your BaseCommerce API password
   - **API Key**: Your BaseCommerce API key
7. Click **"Save changes"**

### Step 4: Check API Credentials

The gateway will NOT show if any of the three API credentials are missing:
- API Username
- API Password
- API Key

Make sure all three fields are filled in correctly.

###Step 5: Clear All Caches

1. **WordPress Cache**: If using a caching plugin (W3 Total Cache, WP Super Cache, etc.), clear it
2. **Browser Cache**: Hard refresh your browser (Ctrl+Shift+R or Cmd+Shift+R)
3. **Server Cache**: If using server-level caching (Redis, Memcached), clear it

### Step 6: Deactivate & Reactivate Plugin

1. Go to **Plugins**
2. **Deactivate** the BaseCommerce plugin
3. Wait 2 seconds
4. **Activate** it again

### Step 7: Check Debug Logs

1. The plugin automatically enables WordPress debug logging
2. Check `/wp-content/debug.log` for errors
3. Look for lines containing "basecommerce" or "payment"

Common errors:
```
PHP Deprecated: Creation of dynamic property...
```
This is normal and has been fixed - just warnings, not errors.

### Step 8: Verify Checkout Block Compatibility

If you're using **WooCommerce Blocks checkout** (the new block-based checkout):

1. The plugin now supports both classic and Blocks checkout
2. Make sure you've saved the settings after activating
3. JavaScript console should show no errors

To check if you're using Blocks:
1. Edit your Checkout page
2. If you see blocks like `<!-- wp:woocommerce/checkout-payment-block -->`, you're using Blocks ✓

### Step 9: Test with Default Theme

Sometimes theme conflicts can hide payment methods:

1. Temporarily switch to a default WordPress theme (Twenty Twenty-Four)
2. Check if the payment method appears
3. If it does, there's a theme conflict

### Step 10: Check for Plugin Conflicts

Disable other plugins temporarily:

1. Deactivate ALL plugins except:
   - WooCommerce
   - BaseCommerce Gateway
2. Check if payment method appears
3. Reactivate plugins one by one to find the conflict

## JavaScript Console Errors

Open browser console (F12) and check for errors. Common issues:

### "Cannot read property 'wcBlocksRegistry' of undefined"

**Solution**: WooCommerce Blocks is not loaded properly
- Make sure WooCommerce is up to date
- Try clearing cache

### "basecommerce_data is not defined"

**Solution**: Gateway settings not saved properly
- Go to WooCommerce > Settings > Payments > BaseCommerce
- Click "Save changes" even if nothing changed

## Database Check

Run this SQL query in phpMyAdmin to verify settings exist:

```sql
SELECT * FROM wp_options WHERE option_name = 'woocommerce_basecommerce_settings';
```

You should see a result. If the `enabled` value is `'no'`, that's why it's not showing.

To enable via database:
```sql
UPDATE wp_options
SET option_value = REPLACE(option_value, 's:7:"enabled";s:2:"no"', 's:7:"enabled";s:3:"yes"')
WHERE option_name = 'woocommerce_basecommerce_settings';
```

## Still Not Working?

### Enable Full Debug Mode

Add to `wp-config.php`:
```php
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
define( 'SCRIPT_DEBUG', true );
```

### Check Gateway Registration

Add this to your theme's `functions.php` temporarily:

```php
add_action('init', function() {
    if (class_exists('WC_Payment_Gateways')) {
        $gateways = WC()->payment_gateways->payment_gateways();
        error_log('Registered gateways: ' . print_r(array_keys($gateways), true));

        if (isset($gateways['basecommerce'])) {
            error_log('BaseCommerce is REGISTERED');
            error_log('Is available: ' . ($gateways['basecommerce']->is_available() ? 'YES' : 'NO'));
        } else {
            error_log('BaseCommerce NOT registered');
        }
    }
}, 100);
```

Check `/wp-content/debug.log` for the output.

## Quick Checklist

- [ ] Plugin is activated
- [ ] WooCommerce is installed and active
- [ ] Gateway is ENABLED in WooCommerce > Settings > Payments (toggle is ON)
- [ ] "Enable BaseCommerce Payment Gateway" checkbox is checked
- [ ] All 3 API credentials are filled in (Username, Password, Key)
- [ ] Settings have been saved
- [ ] Cache has been cleared
- [ ] Browser has been refreshed (hard refresh)
- [ ] No JavaScript console errors
- [ ] Checkout page is using either classic or Blocks checkout

## Contact Support

If none of these solutions work:

1. Check the plugin's `debug.log` file
2. Note any error messages
3. Document which steps you've tried
4. Contact support with:
   - WordPress version
   - WooCommerce version
   - PHP version
   - List of active plugins
   - Whether using Blocks or classic checkout
   - Any error messages from debug.log
