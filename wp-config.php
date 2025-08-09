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
define( 'DB_NAME', 'priority-wp' );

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
define( 'AUTH_KEY',         'hgeeofp17x)1~}6iA06hdyv6e B&::k;q=]4s2{Xg;++eNh``*$KlN)r9a`+EOQj' );
define( 'SECURE_AUTH_KEY',  'l{-m R3e.4SsE!Q9PB^^v>tfDGVjO#jROz{LQ`XHC@TChaMVpM%_Lk[h+DeqMha)' );
define( 'LOGGED_IN_KEY',    '/myfqr0`,@8,_qgtcN3hldm>z O8}if_+0SBR|g%E;L;<)e82+dy)HtP?H-nKdd+' );
define( 'NONCE_KEY',        'T>%?;<We0;esTjW#4h2 _QKe>hBru/=$3L-}ann]6Lo54<L_[+4@am]SD2*QClQj' );
define( 'AUTH_SALT',        'l)5{jrV3AfSF>v<1hPbPlm_Og0$;3SLp}PPt_U`>,]dz /@Z}oXuYn;9hx&DWYuu' );
define( 'SECURE_AUTH_SALT', 'dyua-K.(St=+3*/N,{=U%7;@/z.6mK-4F1`uKc_tTRLvV$q(|n]huJwSypVb8=~?' );
define( 'LOGGED_IN_SALT',   '#38(p<oK`~WSR]ld@M-_WT`KYlGH#92,=_Dtb@2![sP+Km2mre>~||]@&J[)=3Z7' );
define( 'NONCE_SALT',       ';j4d69.bE%x/2}kyUva|`6e1f@I^EDC-;[Wz9dtvCLS4>#/{n*l|wEzJvsq$HuKJ' );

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
