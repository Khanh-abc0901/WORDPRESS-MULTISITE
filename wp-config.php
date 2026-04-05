<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wp_multisite_lab' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'NB^&pNU96nsn*`!@OshotQF];l86DzV0|kTA6!;!wnH?73l9BIKK_y1A[S:&R~ZR' );
define( 'SECURE_AUTH_KEY',  '.Qh<Ko6CK7c5.H[;N0~9#8S|@-c::j2$&JV05mKxL>Y;*rCxgQfgIK$lGr=H_~)y' );
define( 'LOGGED_IN_KEY',    'k}C2F1v7JQFPPKX.x^[UY|tAPs;VOgFVyF1/FgoRD[Lul %um,?U%Q0roDr|2wlg' );
define( 'NONCE_KEY',        '1.x-;Ls-;de@6}$EB^^Q.NcSCI6VF;?Dw{kYP8r:YzxLW*J(-.D+U/.aq:LRc0%H' );
define( 'AUTH_SALT',        '_>$Z:uTBb0*brA5/0u.1tA};tjP|Is+TCtQFD(eOkD zj^gx8;`,1Gb?Yc5>UTXo' );
define( 'SECURE_AUTH_SALT', 'Y GaWjhvk{Rxd%av+JH78/b?9 ;!{`IVt[d;=hn^=mtnc!t>Fezm/&1`/Crr}s/7' );
define( 'LOGGED_IN_SALT',   'rlb<<&K8%1<}*O+T!y]Len4]K%a_v(,=&4W;)&CvHJFg>s27fWmln8Yt%Hp#+Ey>' );
define( 'NONCE_SALT',       '[g$nF$jOc=,`V10ZO)6bjnIX++n4~W[x/U(^-6N/b!tj: `1M^mes^1+cjY~+V9]' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */


define( 'WP_ALLOW_MULTISITE', true );
define( 'MULTISITE', true );
define( 'SUBDOMAIN_INSTALL', false );
define( 'DOMAIN_CURRENT_SITE', 'localhost' );
define( 'PATH_CURRENT_SITE', '/wp-multisite-lab/' );
define( 'SITE_ID_CURRENT_SITE', 1 );
define( 'BLOG_ID_CURRENT_SITE', 1 );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
