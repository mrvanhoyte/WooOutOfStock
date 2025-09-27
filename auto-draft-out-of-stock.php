<?php
/**
 * Plugin Name: Auto Draft Out of Stock WooCommerce Products
 * Plugin URI:  https://vanhoyte.com/plugins/auto-draft-out-of-stock-woocommerce-products/
 * Description: Automatically sets WooCommerce products to "Draft" status when their stock reaches zero. Includes a manual admin page to run cleanup.
 * Version:     1.1.0
 * Author:      Vanhoyte
 * Author URI:  https://vanhoyte.com
 * License:     GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: auto-draft-out-of-stock
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Auto-draft products after checkout if stock is zero
 */
function ados_auto_draft_if_sold_out( $order_id ) {
    if ( ! $order_id ) {
        return;
    }

    $order = wc_get_order( $order_id );
    if ( ! $order ) {
        return;
    }

    foreach ( $order->get_items() as $item ) {
        $product = wc_get_product( $item->get_product_id() );

        if ( $product && $product->get_stock_quantity() <= 0 ) {
            wp_update_post( array(
                'ID'          => $product->get_id(),
                'post_status' => 'draft',
            ) );
        }
    }
}
add_action( 'woocommerce_thankyou', 'ados_auto_draft_if_sold_out', 10, 1 );


/**
 * Add admin menu page
 */
function ados_register_admin_menu() {
    add_menu_page(
        'Out of Stock Draft',
        'Out of Stock Draft',
        'manage_woocommerce',
        'ados-out-of-stock',
        'ados_admin_page_callback',
        'dashicons-update',
        56
    );
}
add_action( 'admin_menu', 'ados_register_admin_menu' );

/**
 * Callback for admin page
 */
function ados_admin_page_callback() {
    if ( isset( $_POST['ados_run_manual'] ) ) {
        ados_run_manual_draft();
    }

    ?>
    <div class="wrap">
        <h1>Out of Stock → Draft</h1>
        <p>Click the button below to scan all products and set out-of-stock ones to <strong>Draft</strong>.</p>
        <form method="post">
            <?php submit_button( 'Run Now', 'primary', 'ados_run_manual' ); ?>
        </form>
    </div>
    <?php
}

/**
 * Manual scan and draft update
 */
function ados_run_manual_draft() {
    global $wpdb;

    $product_ids = $wpdb->get_col("
        SELECT p.ID 
        FROM {$wpdb->posts} p
        INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
        WHERE p.post_type = 'product'
        AND p.post_status = 'publish'
        AND pm.meta_key = '_stock'
        AND CAST(pm.meta_value AS SIGNED) <= 0
    ");

    if ( $product_ids ) {
        foreach ( $product_ids as $product_id ) {
            wp_update_post( array(
                'ID'          => $product_id,
                'post_status' => 'draft',
            ) );
        }
        echo '<div class="updated"><p>' . count($product_ids) . ' products were moved to Draft.</p></div>';
    } else {
        echo '<div class="updated"><p>No out-of-stock products found.</p></div>';
    }
}
