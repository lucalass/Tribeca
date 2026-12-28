<?php
/**
 * Apparence > Pages Tribeca : crée, à la demande, les pages de la maquette.
 * N'écrase jamais une page ou un article existant.
 *
 * @package Tribeca2026
 */

defined( 'ABSPATH' ) || exit;

/**
 * Crée les pages et articles manquants à partir des compositions du thème.
 *
 * @return string[] Titres créés.
 */
function tb26_create_pages() {
	$registry = WP_Block_Patterns_Registry::get_instance();
	$created  = array();
	$ids      = array();

	$pages = array(
		'accueil'                             => 'Accueil',
		'services'                            => 'Services',
		'services/reseaux-it'                 => 'Réseaux IT',
		'services/cybersecurite'              => 'Cybersécurité',
		'services/communications-unifiees'    => 'Communications Unifiées',
		'services/maintenance-et-supervision' => 'Maintenance et Supervision',
		'contact'                             => 'Contact',
		'blog'                                => 'Actualités',
	);
	foreach ( $pages as $path => $title ) {
		$existing = get_page_by_path( $path );
		if ( $existing ) {
			$ids[ $path ] = $existing->ID;
			continue;
		}
		$slug    = basename( $path );
		$pattern = $registry->get_registered( 'tribeca-2026/page-' . $slug );
		$id      = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_parent'  => $slug === $path ? 0 : ( $ids[ dirname( $path ) ] ?? 0 ),
				'post_content' => wp_slash( $pattern ? $pattern['content'] : '' ),
			)
		);
		$ids[ $path ] = $id;
		$created[]    = $title;
	}

	// Thèmes des actualités : les contributeurs ne peuvent pas en créer eux-mêmes.
	$themes = array();
	foreach ( array( 'cybersecurite' => 'Cybersécurité', 'reseaux' => 'Réseaux', 'vie-equipe' => 'Vie de l’équipe' ) as $slug => $name ) {
		$term = get_term_by( 'slug', $slug, 'category' );
		if ( ! $term ) {
			$new  = wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
			$term = is_wp_error( $new ) ? null : get_term( $new['term_id'] );
		}
		$themes[ $slug ] = $term ? $term->term_id : 0;
	}

	foreach ( require __DIR__ . '/articles.php' as $article ) {
		if ( get_page_by_path( $article['post_name'], OBJECT, 'post' ) ) {
			continue;
		}
		$article['post_status']   = 'publish';
		$article['post_category'] = array_filter( array( $themes[ $article['theme'] ] ) );
		unset( $article['theme'] );
		wp_insert_post( wp_slash( $article ) );
		$created[] = $article['post_title'];
	}

	// La page d'accueil n'est réglée que si le site n'en a pas déjà une.
	if ( 'page' !== get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['accueil'] );
		update_option( 'page_for_posts', $ids['blog'] );
	}
	return $created;
}

add_action(
	'admin_menu',
	function () {
		add_theme_page( 'Pages Tribeca', 'Pages Tribeca', 'manage_options', 'tb26-pages', 'tb26_pages_screen' );
	}
);

/** Écran d'administration. */
function tb26_pages_screen() {
	echo '<div class="wrap"><h1>Pages Tribeca</h1>';
	if ( isset( $_POST['tb26_create'] ) && check_admin_referer( 'tb26_pages' ) ) {
		$created = tb26_create_pages();
		echo '<div class="notice notice-success"><p>' . esc_html( $created ? 'Créé : ' . implode( ', ', $created ) . '.' : 'Tout existe déjà, rien n’a été modifié.' ) . '</p></div>';
	}
	echo '<p>Crée les pages et les trois articles de la maquette. Les contenus déjà présents à la même adresse sont conservés tels quels.</p>';
	echo '<form method="post">';
	wp_nonce_field( 'tb26_pages' );
	submit_button( 'Créer les pages manquantes', 'primary', 'tb26_create' );
	echo '</form></div>';
}
