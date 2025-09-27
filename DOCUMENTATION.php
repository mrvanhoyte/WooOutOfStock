<?php
/**
 * Documentation for Auto Draft Out of Stock WooCommerce Products Plugin
 *
 * -----------------------------------------------------------------------------
 * This plugin automatically changes WooCommerce products to "Draft" status when
 * their stock reaches zero. It works in two ways:
 *   1. Automatically after checkout, for products in the order that are now out of stock.
 *   2. Manually, via an admin page, which scans all products and drafts any that are out of stock.
 *
 * Usage:
 *   - Install and activate the plugin.
 *   - Products will be auto-drafted after checkout if their stock is zero.
 *   - Use the admin menu ("Out of Stock Draft") to manually run the cleanup.
 *
 * Requirements:
 *   - WooCommerce must be active.
 *   - User must have 'manage_woocommerce' capability to access the admin page.
 * -----------------------------------------------------------------------------
 */

/**
 * Automatically drafts WooCommerce products after checkout if their stock is zero.
 *
 * Hooks into the 'woocommerce_thankyou' action. For each product in the order,
 * if its stock quantity is zero or less, sets its post status to 'draft'.
 *
 * @param int $order_id The WooCommerce order ID.
 * @return void
 */

/**
 * Registers the "Out of Stock Draft" admin menu page in WordPress.
 *
 * Adds a menu item for users with 'manage_woocommerce' capability, allowing manual
 * cleanup of out-of-stock products via the admin interface.
 *
 * @return void
 */

/**
 * Renders the admin page for manual out-of-stock cleanup.
 *
 * Displays a button to trigger a scan of all products, setting out-of-stock ones to draft.
 * Shows a message with the result after running the manual cleanup.
 *
 * @return void
 */

/**
 * Scans all published WooCommerce products and drafts those that are out of stock.
 *
 * Used by the manual admin page. Queries the database for published products with
 * stock less than or equal to zero, and sets their post status to 'draft'.
 *
 * @global wpdb $wpdb WordPress database abstraction object.
 * @return void
 */
