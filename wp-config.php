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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',         'PX|lYM^T(>vLE[{aVX|JxFSs,0b@FAbxJA+rC8*5]8kh<6w@|OwEd?kc2Q7W;:,<' );
define( 'SECURE_AUTH_KEY',  '|#8eji&J_qS];fG@r Hkbt/lD3 `rlM0&v3O^15Jv%>Y:@ASonmV]M(e3n>}9DzA' );
define( 'LOGGED_IN_KEY',    'ARJMQhe31}`nyoAST1(@oiQE{hX<t-nx]-G_v|lUe%Qp#~=-e0PPv:nik:(0G}!D' );
define( 'NONCE_KEY',        '/X#U+P<{#R5vn|5ryn)HPHBy?MF&aph~Oon%%JjvIe}bV/l3&i=EMnrE;zI4T@B@' );
define( 'AUTH_SALT',        'QQj|bUy<vq<~;M(^Xf]z7Jt!;ZCW>K|vivd=UhDw,to?fT`FG>/^=zWrKFZ&pyAG' );
define( 'SECURE_AUTH_SALT', 'n$>ts`)><Qx*`l`Go<r}~KuuSvJjb]0_pZ;h^<bC?Um*D&ovO;b$wfaX1Q%$?1Zg' );
define( 'LOGGED_IN_SALT',   '1o`?sFpEiM(?|IkxDOI~pGBvcvd&ak26(&c)qKsCjz)aS#Z Op0>rL_jhG*I8nGY' );
define( 'NONCE_SALT',       'F/t9n??HSGI&@FFD3<f]O3V*3F`QO!g!k-ufG/L)S_I!Y*L:hv<aDO{yy(qA^ ]8' );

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
