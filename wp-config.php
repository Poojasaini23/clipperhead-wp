<?php
define( 'WP_CACHE', true );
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
define( 'DB_NAME', 'u521485282_StPuA' );

/** Database username */
define( 'DB_USER', 'u521485282_9nf3w' );

/** Database password */
define( 'DB_PASSWORD', '7CefKAew0f' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          'qKC}8db(r}7kAb8Ki^D]lZ$7YO~.x]4~-[]Q1i<9,t2PRBN3nuo.S+8(Gu=(Lc}7' );
define( 'SECURE_AUTH_KEY',   'j2I`&$/?5V16r5{%=h+b]@]li{y,i%jJTQeQM# 2N?<ID]=Wguh#IYf}j<i[N*7~' );
define( 'LOGGED_IN_KEY',     'Z}R<X,$e~M/J=2_jQD/+Zp.1o0wn3?HmfES WE6|BP7]Uo;9qQuC~zg.ai(J PvL' );
define( 'NONCE_KEY',         'x`LVu){_1+T{BE,}Ng)M[DKP Hslm11V#%|$9DtWW(j;n:K5OX_/wTvGu]]3,UHA' );
define( 'AUTH_SALT',         '([/h Idp$ITV.}=9%ipy@Ga>V*[%$9m/9)ZC[tVWx(`>!%fXP_LZ;wU*0OigSy3$' );
define( 'SECURE_AUTH_SALT',  'Yy h]}ZP`L1$n*3MU@@iGM*P6[kARU&*+#5!:pu?+3yiSc/hOn}+7;UZ<nYNwT]u' );
define( 'LOGGED_IN_SALT',    '!@K +;xt|ZhGCdgso]o%;#VLZrNp81F-:Km{!fFTpPfc)^Js/e~(&@{b>]/T)z?N' );
define( 'NONCE_SALT',        'cX+P]./dQ&/czj~WP+~U{q>]Bnih85L<UyVign(4B7MBw8RTD;A7?=mV8$b6Tinu' );
define( 'WP_CACHE_KEY_SALT', ':h4a-0^r6_qEQztlbP=xeVDSfPwk~@|qzRnGiAttblZNVafMKJ+Cd,m?5VU`;qMP' );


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

define( 'FS_METHOD', 'direct' );
define( 'WP_AUTO_UPDATE_CORE', false );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
