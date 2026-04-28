<?php
/**
 * Article-time helpers — slugify <h2>s in rendered post content so the TOC
 * pattern can deep-link to them.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function tcca_slugify_heading( string $text, int $i ): string {
	$slug = sanitize_title( $text );
	if ( $slug === '' ) {
		$slug = 'section-' . ( $i + 1 );
	}
	return $slug;
}

add_filter( 'the_content', static function ( $content ) {
	if ( ! is_singular( 'post' ) ) return $content;

	$i = 0;
	$used = [];
	return preg_replace_callback(
		'#<h2(?P<attrs>[^>]*)>(?P<inner>.*?)</h2>#is',
		static function ( $m ) use ( &$i, &$used ) {
			$attrs = $m['attrs'];
			$inner = $m['inner'];

			// Already has an id — leave it untouched.
			if ( preg_match( '#\bid=([\'"])([^\'"]+)\1#', $attrs ) ) {
				$i++;
				return $m[0];
			}

			$plain = trim( wp_strip_all_tags( html_entity_decode( $inner, ENT_QUOTES, 'UTF-8' ) ) );
			$slug  = tcca_slugify_heading( $plain, $i );

			// Disambiguate if the same heading appears twice.
			$base = $slug;
			$n    = 2;
			while ( isset( $used[ $slug ] ) ) {
				$slug = $base . '-' . $n++;
			}
			$used[ $slug ] = true;
			$i++;

			return '<h2' . $attrs . ' id="' . esc_attr( $slug ) . '">' . $inner . '</h2>';
		},
		$content
	);
}, 9 );
