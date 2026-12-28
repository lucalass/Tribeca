<?php
/**
 * Rédaction par les employés : rôle « Contributeur » de WordPress, simplifié.
 * Ils écrivent et illustrent leurs articles, un responsable relit et publie.
 *
 * @package Tribeca2026
 */

defined( 'ABSPATH' ) || exit;

// Trame proposée à l'ouverture d'un nouvel article.
add_filter(
	'register_post_type_args',
	function ( $args, $type ) {
		if ( 'post' === $type ) {
			$args['template'] = array(
				array( 'core/paragraph', array( 'fontSize' => 'large', 'placeholder' => 'Résumez l’article en une ou deux phrases.' ) ),
				array( 'core/heading', array( 'placeholder' => 'Premier sous-titre' ) ),
				array( 'core/paragraph', array( 'placeholder' => 'Racontez : le contexte, ce qui change, ce que cela veut dire pour nos clients.' ) ),
				array( 'core/heading', array( 'placeholder' => 'Ce qu’il faut retenir' ) ),
				array( 'core/list', array( 'className' => 'is-style-coches' ), array( array( 'core/list-item', array( 'placeholder' => 'Un point clé par ligne' ) ) ) ),
			);
		}
		return $args;
	},
	10,
	2
);

// Blocs utiles à un article, sans les outils de mise en page.
add_filter(
	'allowed_block_types_all',
	function ( $allowed, $context ) {
		if ( ! empty( $context->post ) && 'post' === $context->post->post_type && ! current_user_can( 'publish_posts' ) ) {
			return array( 'core/paragraph', 'core/heading', 'core/list', 'core/list-item', 'core/image', 'core/gallery', 'core/quote', 'core/file', 'core/embed', 'core/buttons', 'core/button' );
		}
		return $allowed;
	},
	10,
	2
);

// Les contributeurs peuvent envoyer des images.
add_filter(
	'user_has_cap',
	function ( $caps, $needed, $args, $user ) {
		if ( in_array( 'contributor', (array) $user->roles, true ) ) {
			$caps['upload_files'] = true;
		}
		return $caps;
	},
	10,
	4
);

// Menu réduit à l'essentiel : Articles, Médias, Profil.
add_action(
	'admin_menu',
	function () {
		if ( ! current_user_can( 'publish_posts' ) ) {
			remove_menu_page( 'edit-comments.php' );
			remove_menu_page( 'tools.php' );
		}
	},
	99
);

// Prévient le relecteur quand un article est soumis (adresse : Réglages > Général, ou filtre tb26_relecteur).
add_action(
	'transition_post_status',
	function ( $new, $old, $post ) {
		if ( 'pending' !== $new || 'pending' === $old || 'post' !== $post->post_type ) {
			return;
		}
		$title = wp_specialchars_decode( get_the_title( $post ), ENT_QUOTES );
		wp_mail(
			apply_filters( 'tb26_relecteur', get_option( 'admin_email' ), $post ),
			'Article à relire : ' . $title,
			sprintf( "%s a soumis un article : %s\n\nLe relire et le publier : %s", get_the_author_meta( 'display_name', $post->post_author ), $title, admin_url( 'post.php?action=edit&post=' . $post->ID ) )
		);
	},
	10,
	3
);
