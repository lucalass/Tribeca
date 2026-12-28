<?php
/**
 * Bandeau d'appel : le numéro est découpé en chiffres pour les faire défiler.
 * Dans l'éditeur, il reste un simple texte à modifier.
 *
 * @package Tribeca2026
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'render_block_core/paragraph',
	function ( $html, $block ) {
		if ( ! in_array( 'phone', explode( ' ', $block['attrs']['className'] ?? '' ), true ) ) {
			return $html;
		}
		wp_enqueue_script( 'tribeca-2026-appel', get_theme_file_uri( 'assets/appel.js' ), array(), wp_get_theme()->get( 'Version' ), array( 'strategy' => 'defer' ) );

		return preg_replace_callback(
			'#(<a\b[^>]*)>([\d\s]+)</a>#',
			function ( $m ) {
				$rang   = 0;
				$paires = array();
				foreach ( preg_split( '/\s+/', trim( $m[2] ) ) as $paire ) {
					$chiffres = '';
					foreach ( str_split( $paire ) as $n ) {
						// Les six chiffres qui passent avant le bon.
						$avant     = implode( '&#10;', array_map( fn( $i ) => ( $n + 4 + $i ) % 10, range( 0, 5 ) ) );
						$chiffres .= sprintf( '<span class="ch" style="--r:%d"><span data-r="%s">%s</span></span>', $rang++, $avant, $n );
					}
					$paires[] = '<span class="paire">' . $chiffres . '</span>';
				}
				return sprintf( '%s class="numero" aria-label="Appeler le %s">%s</a>', $m[1], esc_attr( trim( $m[2] ) ), implode( ' ', $paires ) );
			},
			$html
		);
	},
	10,
	2
);
