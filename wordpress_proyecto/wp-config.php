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
define( 'DB_NAME', 'wordpress_proyecto' );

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
define( 'AUTH_KEY',         '>VW9ka*$uSb.eg8F*M0ITlHIRUu/RS+A4[g0sO,Np7.8/lYqeIDb]scLihLk1]7h' );
define( 'SECURE_AUTH_KEY',  '}qo[;2Q11KgxpN=NO5x3=[sQ8Bz@^]V<E?Q>FpdA~&;PE)c4fUSv9v[.XV.WE{nw' );
define( 'LOGGED_IN_KEY',    'u7JfsvQoF&q`6B<S(>>DA<4dm>J8EZM`%t36lPk2e6&F$@oN4>(H9OQa[UMP8@CW' );
define( 'NONCE_KEY',        'uM<3OjOgQ3}Y.xqPPsFDurZtO4jmiM2R{@P>.~gQ9/GsyUzMqyYKwDnV4$s-^L?M' );
define( 'AUTH_SALT',        'Sr.&8gZ;*+^.8h>GNz;vc/c[l4)Za;YNlK5^W?zc2dCzKRzzgdLd!IW)N74<UPCP' );
define( 'SECURE_AUTH_SALT', 'JP~HX-ESU}Wx>VTO@:n}HqFgxwj9aQiKV#+n@0v(@^$J(QKx8)-Y+]QdQDgkUKD)' );
define( 'LOGGED_IN_SALT',   'C@5fWP3!s`gK08Toy_LPX;9KE:NDpse_!uvFqnUBuT,FCx9AY;A/I)x--o6OK^T[' );
define( 'NONCE_SALT',       'Djb`:Ls/kI45BWf`)_u,C3kML0j2kAT&vGYkf4EH(<p%.eY!&I~Zq8@k:6ZMi-?!' );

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
