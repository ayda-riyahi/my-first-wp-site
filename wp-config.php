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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',          '7R[VN$er>rRq7o0q9=lzeaN`whluhQp#vsDANr8md*@S[Layi3Mp=C[nAep24K{V' );
define( 'SECURE_AUTH_KEY',   '.PBA~Ym-sF$1*YV##f|.MApT5~#H=o$@oL!^Wt%D]+KTmD+75&R_>P~R8o`45+J3' );
define( 'LOGGED_IN_KEY',     'I~sqIkd6LGpWmQJi@Eeam7YIpY2NZU nS&]kY^J(EA=+.`ZDwjq*M@#9R>|Ggt +' );
define( 'NONCE_KEY',         '_cw$7A6%.Zbu1Z7q|Y=(Y}knw$04L[mr[2  .H?xsHOF@ZT]*BuL[7@ #K*6@3lQ' );
define( 'AUTH_SALT',         'UnuC|sU{G1SDnZ:(`6Mdi:a@;kRcC04$lcbKY]q4UVE-lG(2%W a_UGD3cwpXl2i' );
define( 'SECURE_AUTH_SALT',  '`u8]JoGn7.[0s={9Buu27v2B5s/6F+ayl4Ytr:-)_{RNu!az^=[:(6USHVseQAMw' );
define( 'LOGGED_IN_SALT',    'GP8TsGCIIQ/wQ!zX@7pvs//kY8OM5o!8lT^3{fc`[,sy[ob=vem@8?`{c$+Yxa%f' );
define( 'NONCE_SALT',        'fr~7=H$leCGSe+JtE`Myv@{^3/w?oxin)Sfe=+OonYz8EyITGb|,gegrwR*gc(wu' );
define( 'WP_CACHE_KEY_SALT', 'JMbN5V,a7AEo_o1CMGs_h<C3QOgU}7xrzL]ljCg8q]2&8aT|j{uKL#d}1h.Rk]lH' );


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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
