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
define( 'DB_NAME', 'colegiobd' );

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
define( 'AUTH_KEY',         '.`w|/&SAWl-Lr1k`^UUL<t- vHLy.G^/1hDwU1.4x%X#}L$Wly4dges4>|~|!IT!' );
define( 'SECURE_AUTH_KEY',  '3jc=2,b]dJ{s6 &]=&8Hk(pyP5mE.Q!.j*FM3j7L(V`*>AktjT{9 {F}!F%ZP|cw' );
define( 'LOGGED_IN_KEY',    'rD^&aVK3jg17^Ik0}v3m&B|BuI;*s:IdS_YPN!d-%PV|9cBYcAV!s/$?b/nk I1j' );
define( 'NONCE_KEY',        'm-d%TNAUt:2V^E2f:`lH}~65m Abk7Vzis= /ZyG<ZpiRu<r79#lqJm ozyAEnon' );
define( 'AUTH_SALT',        ',T7eNp_!MEU3[F)V/x.?vJHeGr~E(j_Ye]bBV#%8iMhN!lXt{CgE>$rx&FNQOkEp' );
define( 'SECURE_AUTH_SALT', '?H5p3!j%(FETE[QaZ[bq-jaLZ```+qe>lN!U5Hwv1yq)tzD[@6Akt(+fv<6hv4z8' );
define( 'LOGGED_IN_SALT',   'w4_)eGY];Wk{N?`yPjQjGEUH{^npshp*MofW~#s#WMK{qX>bfkH L:/J@8dT/7*V' );
define( 'NONCE_SALT',       'Xy|4?Ae:k%C[EhukH28c_:8]rh|$x>}8P)GVDO%w`3*w,Jc.9>L,beK;fUhk=BLp' );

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
$table_prefix = 'cola_';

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
