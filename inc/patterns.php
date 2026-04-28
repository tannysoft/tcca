<?php
/**
 * Pattern category registration. Patterns themselves live in /patterns
 * and are auto-discovered by WordPress.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', static function () {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category( 'tcca', [
			'label'       => __( 'TCCA Sections', 'tcca' ),
			'description' => __( 'Design sections converted from the Next.js TCCA site.', 'tcca' ),
		] );
	}
} );
