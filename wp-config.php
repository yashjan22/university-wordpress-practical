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
define( 'DB_NAME', 'university' );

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
define( 'AUTH_KEY',         'um>hp{[t6)K]V088z=aiv@C0BGT9<O^4HT`q=. =vl&JoddFRP1js[ XHK}$-G|{' );
define( 'SECURE_AUTH_KEY',  '}:kOrp`,fe6?h?^R;.zA?cf;V5yU36Iy565k?s}w@.mR3?BA9Q6oFrj*LJ=.[#)L' );
define( 'LOGGED_IN_KEY',    '=/-MiAU:?AN7HrnC4z `U/bcCGFHtKNKwJ+!j#xN[@Eb}d]H|2MpC!I* f`g=tqX' );
define( 'NONCE_KEY',        'MFIOEB45%]-?f/g+.>2N!T8mcqa)S|Ld=p;zN7&(%x=EZ4XeW.}t+fz}Z_pA^>Nr' );
define( 'AUTH_SALT',        'F{mLB8qlVuj$zdwe`;dgHiIt+,AEfoZj-CZGpL%3NrbD.n-Bv_+brByX)*5Jf$op' );
define( 'SECURE_AUTH_SALT', 'y(-Cr<ROI%P|BDw//a#fV<Kl6RF:j:9c$w]8_x8o=[q#$t[9S>;ABCTS|VM`)!@(' );
define( 'LOGGED_IN_SALT',   ']Y$g+h2|q314o~IHfv~|+tR!WqUb.M@T;LB*(qr_?C+s7-T=#. S4)1C7N9_o!yq' );
define( 'NONCE_SALT',       '%j~l&e]6eV@KA/S~osJgB?,7&{l=Bk%9)AQ8.&+e`j[_w*Cx0e+|Sn3g*8B_ca5&' );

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

// Local admissions form SMTP settings. Keep these values out of Git.
define( 'UNIVERSITY_SMTP_HOST', 'smtp.gmail.com' );
define( 'UNIVERSITY_SMTP_PORT', 587 );
define( 'UNIVERSITY_SMTP_ENCRYPTION', 'tls' );
define( 'UNIVERSITY_SMTP_USER', 'yash2272000@gmail.com' );
define( 'UNIVERSITY_SMTP_PASS', 'gybo njle wwau yhad' );
define( 'UNIVERSITY_SMTP_RECIPIENT', 'yash2272000@gmail.com' );



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
