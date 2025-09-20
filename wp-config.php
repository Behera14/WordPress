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
define( 'DB_NAME', 'word2' );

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
define( 'AUTH_KEY',         'B`7v9]rbV8h62T0?UT>{m6KwSxA^O*Rt(rE*.4Lwl8e=-df>rYHnoSD`y)h#vkFW' );
define( 'SECURE_AUTH_KEY',  'rf?oVlG7`?J)y{82~wW6^}*LYtzPP>OB/6K%C~tF(z<UYd|2&VM1T3):rp}Yg__:' );
define( 'LOGGED_IN_KEY',    '}#Jq(N5ZSe/nXPC_}Aok%ae21:FHekWQlC.Bn]E%H,,L6IY%^[/wfKTz&;NI&u>$' );
define( 'NONCE_KEY',        '-~8 S)QcA!YjYjLx%3gW_?(1S!& :$x?T9/?io#++G-~W{GMxgc,|u!t!aTg.V)~' );
define( 'AUTH_SALT',        ' h`~LjkbC*;Kv~PmuTg2[`>l]|:*PP/%2{MN|/6ucl4y<!_1D,8bfi3D{B(3%N#q' );
define( 'SECURE_AUTH_SALT', '2gXQ,|#5aapGGq-liRbJEt7E8#7m%s,|$h>beJ~C,~6 Qlf<pHCQb)#1mbxkG$x=' );
define( 'LOGGED_IN_SALT',   'KD6Xfm,EG?c6v/[0-y}5BXAUHyf;:qO/J%?R+.-pP.<R{l}i2<)^u9+]c-21^@!(' );
define( 'NONCE_SALT',       'ZBFVoob5: ]r~1HK8wA<ks(UC/5.oB/?[T,Vg94PkQ,Fh((WRnbmTPR+u$$4W1rt' );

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
