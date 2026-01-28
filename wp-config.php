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
define( 'DB_NAME', 'optima' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '123456' );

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
define( 'AUTH_KEY',         'RMVk)GZn@*tpV01L:hejkPwb+8$un}j~bn/k_{BK>Cgu(&,yi8`Bd/b:v.&;p`qs' );
define( 'SECURE_AUTH_KEY',  '51K[ BVc*|:w]$c@-85 yf`JTKpSM=CQXV@7LL(g/R!af@2[:37mOqn>[w@j+4Ak' );
define( 'LOGGED_IN_KEY',    '!Z#:rIAh/qt,*,E@gJ>Z65.}1b50$W>`qC,{HDBT80niJzk<WAz8 r=4o5Rf {,Z' );
define( 'NONCE_KEY',        'Oy{OkWw|WaE,m&yrS:wmX5y-=EffJ]Pn3:c=Q#k<(5OlIH[wNT<rjHbV*x{{>f.#' );
define( 'AUTH_SALT',        'aK>#3*5X!PpgJS`6&[ob|;`6bBuJdv`7:(!Uh0r_I;Ur>v<*VLxT!3hOJ#w@H[+B' );
define( 'SECURE_AUTH_SALT', 'xCEUH^E]hdUXVkBjy$*?39=<[<7nL92@7pAq%*6:tN;P5xv}VRT>sQsArcmOI{<U' );
define( 'LOGGED_IN_SALT',   '94z#ouz]UaB^q0*35aO]Q*ZMV.:W%+T+ttu5`8;WPe_r)Poy$|Q%x^xX+Cq+O^$Q' );
define( 'NONCE_SALT',       '&W}T^WT/ryKX(&DUp9~KiPeA5A91JYD0D~3#PjX13d*:hK1gi7 z~PCPgx04_/K>' );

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



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
