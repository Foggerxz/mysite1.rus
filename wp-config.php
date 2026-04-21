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
define( 'DB_NAME', 'news_1' );

/** Database username */
define( 'DB_USER', 'Fogg' );

/** Database password */
define( 'DB_PASSWORD', 'fogger123xz!!!' );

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
define( 'AUTH_KEY',         '@#Fnv/<uU$ my]=wRr(?#BQ.h%x!A?MC{iuk7Up4- t6 y]Ol;a#S1e0]|N %9>7' );
define( 'SECURE_AUTH_KEY',  'UrR(Q;zuYnL D$4GB0TkwN>XtRj+Cj@n{/V|,c!ve/92zN>6lfX~n;^ssaeP:^<2' );
define( 'LOGGED_IN_KEY',    'Q$RQ{MrnF?A3h]f,yv([Z};3SR5q_^mQ4J/Q~k]B]7z(m 0_9Z>`hX1y$;n4J~fZ' );
define( 'NONCE_KEY',        'yWI8A~p{hm+-F)vnAnPey+Dn.]&VIp9s{s1A`C.0XffLax:iRXSx[e<6D6kMdgwT' );
define( 'AUTH_SALT',        'i+z{4}Arm.>-@$f?9K9[c->RS6g8YmW=RSRk+(&_`c{N;c~IaU-SVJ1L]F[--L!G' );
define( 'SECURE_AUTH_SALT', '/#A9rQRgnLQQ1D ]/wD[135t]AAj7$m3T:[i<VcTCKrC&p4h|n882TQq4=G7dXl3' );
define( 'LOGGED_IN_SALT',   'R-&B sp~Ze{gRtU5VGIpF]J]c$iY1`RfsKreG5v6rE+GGLiXDoO=ZO33M,_!yxyf' );
define( 'NONCE_SALT',       'S<mw*Jbn9Uu`Rf=)V2v{F6LQyj#;4ED^~+/lLhtbC5UlxFAr??QZ6fpKW[&b8/_U' );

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
