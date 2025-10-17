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
 * * ABSPATH
 *
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'trendylms' );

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
define( 'AUTH_KEY',         '88rlW -!Qwzsja:k.u}@0ZK^8RVAgp7cs4$OO7u6`.TCWqkVJ8usk(amJCEF1v0u' );
define( 'SECURE_AUTH_KEY',  '1Vvhua}>uHyTHE78la.Nx&DvL]f%5GW~ ibGYIb+n*C PPU/:XUF]^Ff-#&*i[!4' );
define( 'LOGGED_IN_KEY',    '@i )/lK#CTA*R%m}J@`W&R4/8ElJ*>E;tet-(g|G#EnN5^pvxyipjA9UqI$x>?!U' );
define( 'NONCE_KEY',        '^!kmhv${byGj6j2Z&](./_2/Ich;[}`nn!N:!R}8su(M@hg&6^bB-@2xv<_He)pm' );
define( 'AUTH_SALT',        'j|&x@-.9!i%u`Uxq9W~NDBWF)etB!Jtj t5{Ltpt? h*o4p|DOwBPVZd1D60%{>]' );
define( 'SECURE_AUTH_SALT', '+0lyblyr:/xdwI_vq3o|-rNev>6@$+CB|g+0)@!oC6Di6XEB>%;|/%}PxQ^el0mz' );
define( 'LOGGED_IN_SALT',   '?hNCC+||x5`HdcR0~v^(kvqe59ddzlm!tJG-pv8yl>a]s*yW5h*`a>_b5!F)In^2' );
define( 'NONCE_SALT',       ']]7FtN:ek<s{0hQ-jVkH2/Hi3D7j&WYj|!xc5yxVZsbJ4Aw#Qc5?1Z9?w~3wT$$A' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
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
