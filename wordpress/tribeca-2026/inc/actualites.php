<?php
/**
 * Actualités : article à la une, filtre par thème et visuels automatiques.
 *
 * @package Tribeca2026
 */

defined( 'ABSPATH' ) || exit;

/**
 * Article à la une : le premier article épinglé, sinon le plus récent.
 *
 * @return int
 */
function tb26_une_id() {
	static $id = null;
	if ( null === $id ) {
		$args   = array( 'numberposts' => 1, 'fields' => 'ids', 'post_status' => 'publish' );
		$sticky = array_filter( (array) get_option( 'sticky_posts' ) );
		$found  = $sticky ? get_posts( $args + array( 'post__in' => $sticky ) ) : array();
		$found  = $found ? $found : get_posts( $args );
		$id     = $found ? (int) $found[0] : 0;
	}
	return $id;
}

// La liste ne répète pas l'article à la une.
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( ! is_admin() && $query->is_main_query() && $query->is_home() ) {
			$query->set( 'ignore_sticky_posts', true );
			$query->set( 'post__not_in', array( tb26_une_id() ) );
		}
	}
);

// Boucles « À la une » et « À lire aussi » des gabarits.
add_filter(
	'query_loop_block_query_vars',
	function ( $vars, $block ) {
		$mode = $block->context['query']['tb26'] ?? '';
		if ( 'une' === $mode ) {
			$vars['post__in'] = array( tb26_une_id() );
		} elseif ( 'autres' === $mode ) {
			$vars['post__not_in'] = array( get_queried_object_id() );
		}
		if ( $mode ) {
			$vars['ignore_sticky_posts'] = true;
		}
		return $vars;
	},
	10,
	2
);

// La une n'apparaît que sur la première page des actualités.
add_filter(
	'render_block_core/group',
	function ( $html, $block ) {
		$class = $block['attrs']['className'] ?? '';
		return false !== strpos( $class, 'une-zone' ) && ( ! is_home() || is_paged() ) ? '' : $html;
	},
	10,
	2
);

// Filtre par thème : ajoute « Tout » à la liste des catégories.
add_filter(
	'render_block_core/categories',
	function ( $html, $block ) {
		if ( false === strpos( $block['attrs']['className'] ?? '', 'filtre' ) ) {
			return $html;
		}
		$blog = get_option( 'page_for_posts' );
		$all  = sprintf(
			'<li class="cat-item%s"><a href="%s"%s>Tout</a></li>',
			is_home() ? ' current-cat' : '',
			esc_url( $blog ? get_permalink( $blog ) : home_url( '/' ) ),
			is_home() ? ' aria-current="page"' : ''
		);
		$html = preg_replace( '#\s*<li class="cat-item cat-item-' . tb26_non_classe() . '[" ].*?</li>#s', '', $html );
		return preg_replace( '/(<ul[^>]*>)/', '$1' . $all, $html, 1 );
	},
	10,
	2
);

/**
 * Visuel d'un thème : couleur et pictogramme.
 *
 * @param int $post_id Article.
 * @return array
 */
function tb26_theme_visuel( $post_id ) {
	$visuels = array(
		'cyber'  => '<path d="M20 28v-7a12 12 0 0 1 24 0v7" stroke="#03228f" stroke-width="6" fill="none"/><rect x="12" y="27" width="40" height="29" rx="7" fill="#03228f"/><circle cx="32" cy="41" r="5.5" fill="#e0705a"/>',
		'reseau' => '<path d="M32 18v14M14 46V34h36v12" stroke="#a9cdf7" stroke-width="5" fill="none"/><rect x="20" y="4" width="24" height="18" rx="5" fill="#03228f"/><rect x="4" y="42" width="20" height="16" rx="5" fill="#0b66d0"/><rect x="40" y="42" width="20" height="16" rx="5" fill="#0b66d0"/><circle cx="32" cy="13" r="4" fill="#e0705a"/>',
		'equipe' => '<circle cx="42" cy="20" r="9" fill="#a9cdf7"/><path d="M28 56c0-14 6-22 14-22s16 8 16 22Z" fill="#a9cdf7"/><circle cx="24" cy="18" r="11" fill="#03228f"/><path d="M5 57c0-15 8-24 19-24s19 9 19 24Z" fill="#03228f"/>',
	);
	foreach ( (array) get_the_category( $post_id ) as $category ) {
		foreach ( $visuels as $cle => $svg ) {
			if ( false !== strpos( $category->slug, $cle ) ) {
				return array( $cle, $svg );
			}
		}
	}
	return array( 'autre', '<rect x="8" y="8" width="48" height="48" rx="7" fill="#03228f"/><path d="M18 22h28M18 33h28M18 44h16" stroke="#fff" stroke-width="5" stroke-linecap="round"/><circle cx="45" cy="44" r="4" fill="#e0705a"/>' );
}

// Article sans image mise en avant : visuel automatique selon le thème.
add_filter(
	'render_block_core/post-featured-image',
	function ( $html, $block, $instance ) {
		if ( trim( $html ) || false !== strpos( $block['attrs']['className'] ?? '', 'shield' ) ) {
			return $html;
		}
		list( $cle, $svg ) = tb26_theme_visuel( $instance->context['postId'] ?? get_the_ID() );
		return '<div class="visuel visuel-' . $cle . '" aria-hidden="true"><span><svg viewBox="0 0 64 64">' . $svg . '</svg></span></div>';
	},
	10,
	3
);

// Chapô de la page article : seulement s'il a été rédigé, pour ne pas répéter le texte.
add_filter(
	'render_block_core/post-excerpt',
	function ( $html, $block ) {
		$class = $block['attrs']['className'] ?? '';
		return false !== strpos( $class, 'chapo' ) && ! has_excerpt() ? '' : $html;
	},
	10,
	2
);

// Résumé non rédigé : le premier paragraphe de l'article, sans les sous-titres.
add_filter(
	'get_the_excerpt',
	function ( $excerpt, $post ) {
		if ( '' !== trim( $excerpt ) || 'post' !== $post->post_type || post_password_required( $post ) ) {
			return $excerpt;
		}
		foreach ( parse_blocks( $post->post_content ) as $block ) {
			$text = 'core/paragraph' === $block['blockName'] ? trim( wp_strip_all_tags( $block['innerHTML'] ) ) : '';
			if ( '' !== $text ) {
				return $text;
			}
		}
		return $excerpt;
	},
	9,
	2
);

/**
 * Catégorie par défaut de WordPress (« Non classé »), qui n'est pas un thème.
 *
 * @return int
 */
function tb26_non_classe() {
	$term = get_term( (int) get_option( 'default_category' ), 'category' );
	return $term instanceof WP_Term && in_array( $term->slug, array( 'uncategorized', 'non-classe' ), true ) ? $term->term_id : 0;
}

// « Non classé » n'apparaît ni sur les cartes, ni sur l'article, ni dans le filtre.
add_filter(
	'get_the_terms',
	function ( $terms, $post_id, $taxonomy ) {
		if ( is_admin() || wp_is_serving_rest_request() || 'category' !== $taxonomy || ! is_array( $terms ) ) {
			return $terms;
		}
		return array_values( wp_list_filter( $terms, array( 'term_id' => tb26_non_classe() ), 'NOT' ) );
	},
	10,
	3
);

// Trame non remplie jusqu'au bout : les titres, textes et listes vides ne s'affichent pas.
add_filter(
	'render_block',
	function ( $html, $block ) {
		$types = array( 'core/paragraph', 'core/heading', 'core/list', 'core/list-item' );
		return in_array( $block['blockName'], $types, true ) && 'post' === get_post_type() && is_singular( 'post' )
			&& '' === trim( wp_strip_all_tags( $html ) ) && ! preg_match( '/<(img|svg|video|audio|iframe)/', $html ) ? '' : $html;
	},
	10,
	2
);
