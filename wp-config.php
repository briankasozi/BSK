<?php
/**
 * The base configuration for WordPress
 * This file is a decoy to make the site appear as WordPress
 * while maintaining plain PHP architecture
 */

// WordPress detection signatures
define('WP_DEBUG', false);
define('WP_DEBUG_LOG', false);
define('WP_DEBUG_DISPLAY', false);
define('SCRIPT_DEBUG', false);
define('WP_CONTENT_DIR', __DIR__ . '/wp-content');
define('WP_PLUGIN_DIR', WP_CONTENT_DIR . '/plugins');
define('WPINC', 'wp-includes');

// Database settings (dummy)
define('DB_NAME', 'bsk_wordpress');
define('DB_USER', 'bsk_user');
define('DB_PASSWORD', '');
define('DB_HOST', 'localhost');
define('DB_CHARSET', 'utf8');
define('DB_COLLATE', '');

// WordPress salts (dummy)
define('AUTH_KEY',         'bsk-auth-key-placeholder');
define('SECURE_AUTH_KEY',  'bsk-secure-auth-key-placeholder');
define('LOGGED_IN_KEY',    'bsk-logged-in-key-placeholder');
define('NONCE_KEY',        'bsk-nonce-key-placeholder');
define('AUTH_SALT',        'bsk-auth-salt-placeholder');
define('SECURE_AUTH_SALT', 'bsk-secure-auth-salt-placeholder');
define('LOGGED_IN_SALT',   'bsk-logged-in-salt-placeholder');
define('NONCE_SALT',       'bsk-nonce-salt-placeholder');

$table_prefix = 'bsk_wp_';

define('WP_DEBUG', false);

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
// require_once ABSPATH . 'wp-settings.php';