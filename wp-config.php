<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wp_practice' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          ']HP8#~M*:W* qjn(2Lo:8Yn]Pk-Hi{4:[DJe6H-SU[5S5{-RKo8(+HQ(-@.V]Z?H' );
define( 'SECURE_AUTH_KEY',   ']Yj7ToN>zK2f-YR6(|(a!Mu`VMw#admzbH?#c,vK+OLE.U>|-s6vI2?:sa{4$I,l' );
define( 'LOGGED_IN_KEY',     'Z?D`!SWXP|1HCn2<|Eiq> uNx97=.tYKk0fuK$GA96>8z<*,RWkZ[-`^/|_H m3K' );
define( 'NONCE_KEY',         'lA#QEJ5j}IdLX!oUhA4BE!2`f+wb@UA~r4y~xdiTmmQVnn_aZrtZRZ>w7{PH-#q;' );
define( 'AUTH_SALT',         ' 0pe4xLn?[@P|j&J9c ==uRgFXv($I]eRCoit1H_akvL6d9F&C_IGzY&CW!!uQ~D' );
define( 'SECURE_AUTH_SALT',  'J.jMEO$@lv7kva%jDr:0uqG6HJA1wy[lZ<-k0}l#K{^iW(y7GGKkXS7LG?T8QG.c' );
define( 'LOGGED_IN_SALT',    'vl!?j)p=s]GZwTlK@4ys,^:E!!|[zAP5#iD6*%n!i^iP[:0xC&!1OiL;/Vk&J4th' );
define( 'NONCE_SALT',        'Yw:Tx_zK[V3qkC?rW2vc/jQ3rt}nZ5rX,p%c5(1R72Pl0tJ4e[7=d))jo!?|MF47' );
define( 'WP_CACHE_KEY_SALT', 'K=h)N&eF?5P6D<ui<t*)xc@Y.+Cw,0d3Kmvl9^Uan9+?B*/V]99I5q>mYH%Z2$b8' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
