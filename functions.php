<?php
/**
 * Theme bootstrap.
 *
 * @package ZAAN_Speaker_Directory
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ZAAN_SDT_THEME_VERSION', '1.0.0' );
define( 'ZAAN_SDT_THEME_DIR', trailingslashit( get_template_directory() ) );
define( 'ZAAN_SDT_THEME_URI', trailingslashit( get_template_directory_uri() ) );

require_once ZAAN_SDT_THEME_DIR . 'inc/setup.php';
require_once ZAAN_SDT_THEME_DIR . 'inc/post-types.php';
require_once ZAAN_SDT_THEME_DIR . 'inc/meta-boxes.php';
require_once ZAAN_SDT_THEME_DIR . 'inc/template-tags.php';
require_once ZAAN_SDT_THEME_DIR . 'inc/rest-api.php';
require_once ZAAN_SDT_THEME_DIR . 'inc/admin-columns.php';
require_once ZAAN_SDT_THEME_DIR . 'inc/demo-data.php';
