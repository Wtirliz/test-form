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
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

define( 'WP_HOME', 'https://mira.wpwp.dev' );
define( 'WP_SITEURL', 'https://mira.wpwp.dev' );

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'mira_db' );

/** Database username */
define( 'DB_USER', 'mira_db' );

/** Database password */
define( 'DB_PASSWORD', 'H/]bYaTy9$#PCjbrOls:SpO-^o:1roKb' );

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
define('AUTH_KEY',         'wbA+H,-b[-*=kq!==!#kg_w|ST|B;0Ebp{TX`38o)?KcbV g|2`e4n11f$_~Pfmu');
define('SECURE_AUTH_KEY',  '|t#PdiGGM%Nm`z;5iiC1U?jk#)+<HZ@ECprUJ!kMRe&u$ !EVu+LIi9|ZVZ]{$S]');
define('LOGGED_IN_KEY',    '$(V[ET@NWL]:&/eZB+Nxw=..Sl.EKx_4d@{&IcG?Z:y;]X.Pob_!J`Mk)rl|0H83');
define('NONCE_KEY',        'dj:4#5kG(c,v8 w]2[Ctdz*Mn?;d#]sP|:)w!,zO3sLdaQXI.+5V>>):1L=+O6^^');
define('AUTH_SALT',        ';C^]=>j:GpH_/~Vb0]zcyYaUP45 ?6R.6!_]|)&*EyW`QhmGxDZ1-`Q-7VN+Q0(]');
define('SECURE_AUTH_SALT', '(~:D[#CXq+f]W-s8<8Vn6g8wfQs|A+h :hhxLXb:3&+P91&~uQ_4c:fUws)%*UAd');
define('LOGGED_IN_SALT',   'DJI]4ju&bUx4==Jt7W7jZ?N$j8n?r}|AStw.Vg dWHQ!d4SvWUXd(),;+]!#I|IP');
define('NONCE_SALT',       'UYQY7tP(h4o|}:cJn4bu^y1}f>f`TSHXo1V0H@#|U_^Eo^[I#gcU+,FdUnFN9A`l');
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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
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
