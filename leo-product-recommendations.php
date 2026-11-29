<?php
/**
 * Plugin Name: Leo Product Recommendations: Upsell & Cross-sell Popup for WooCommerce
 * Plugin URI: https://leocoder.com/leo-product-recommendations
 * Description: Shows upsell and cross-sell products in a popup right after add to cart, so shoppers can add more to their order in one click.
 * Version: 3.7.2
 * Requires at least: 6.6
 * Requires PHP: 8.0
 * Author: Md Hasanuzzaman
 * Author URI: https://leocoder.com/
 * Text Domain: leo-product-recommendations
 * Domain Path: /languages
 * WC requires at least: 7.0
 * WC tested up to: 11.2.1
 * License: GPL-3.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * WooCommerce feature compatibility: HPOS (order tables) and the Cart & Checkout blocks.
 */
add_action('before_woocommerce_init', function(){
    if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
    }
});

/**
 * Shared settings framework API (3.4.0+).
 * Pro 3.2.0+ checks this to know it can register its settings with the free plugin.
 */
if (!defined('LPR_SETTINGS_API_VERSION')) {
    define('LPR_SETTINGS_API_VERSION', 1);
}

/**
 * Display API (3.6.0+): the front-end "lpr_before_popup" event and the
 * lpr_ajax_add_to_cart_always filter. Pro checks this before offering the cart drawer.
 */
if (!defined('LPR_DISPLAY_API_VERSION')) {
    define('LPR_DISPLAY_API_VERSION', 1);
}

/**
 * Data block filter (3.7.2+): the lpr_datalayer_data filter on the JSON block printed with
 * every recommendation list. Pro's analytics signs the products in it, and checks this
 * before it asks for those signatures.
 */
if (!defined('LPR_DATALAYER_DATA_FILTER')) {
    define('LPR_DATALAYER_DATA_FILTER', 1);
}

/**
 * Settings UI (3.6.0+): swatches and stepper field types, "More options" rows
 * (field key advanced) and the live preview. Pro uses the simple layout only with it.
 */
if (!defined('LPR_SETTINGS_UI_VERSION')) {
    define('LPR_SETTINGS_UI_VERSION', 1);
}

use LoeCoder\Plugin\ProductRecommendations\Product_Recommendations;

if (!class_exists(Product_Recommendations::class)) {
   require plugin_dir_path(__FILE__) . 'includes/class-product-recommendations.php';
}

/**
 * Plugin execution
 * @since    1.0.0
 */
function leo_product_recommendations() {
    return Product_Recommendations::init(__FILE__);
}
leo_product_recommendations();
