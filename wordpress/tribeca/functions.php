<?php
/**
 * Thème Tribeca : fonctions.
 *
 * @package Tribeca
 */

defined( 'ABSPATH' ) || exit;

define( 'TRIBECA_VERSION', '1.2.0' );

/**
 * Réglages du thème.
 */
function tribeca_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/theme.css' );
	add_theme_support( 'responsive-embeds' );
}
add_action( 'after_setup_theme', 'tribeca_setup' );

/**
 * Feuille de style complémentaire (une seule, légère).
 */
function tribeca_assets() {
	wp_enqueue_style( 'tribeca', get_theme_file_uri( 'assets/theme.css' ), array(), TRIBECA_VERSION );
	wp_enqueue_script( 'tribeca-reveal', get_theme_file_uri( 'assets/reveal.js' ), array(), TRIBECA_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
}
add_action( 'wp_enqueue_scripts', 'tribeca_assets' );

/**
 * Styles de blocs propres au thème.
 */
function tribeca_block_styles() {
	register_block_style( 'core/group', array( 'name' => 'card', 'label' => __( 'Carte', 'tribeca' ) ) );
	register_block_style( 'core/list', array( 'name' => 'ticks', 'label' => __( 'Coches', 'tribeca' ) ) );
	register_block_style( 'core/list', array( 'name' => 'steps', 'label' => __( 'Étapes', 'tribeca' ) ) );
}
add_action( 'init', 'tribeca_block_styles' );

/**
 * Catégorie de compositions.
 */
function tribeca_pattern_category() {
	register_block_pattern_category( 'tribeca', array( 'label' => __( 'Tribeca', 'tribeca' ) ) );
}
add_action( 'init', 'tribeca_pattern_category' );

/**
 * Allègement : retire ce que WordPress charge par défaut et qui ne sert pas ici.
 */
function tribeca_cleanup() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	add_filter( 'emoji_svg_url', '__return_false' );
}
add_action( 'init', 'tribeca_cleanup' );

/**
 * Coordonnées de l'entreprise, modifiables par filtre.
 *
 * @return array
 */
function tribeca_business() {
	return apply_filters(
		'tribeca_business',
		array(
			'name'      => 'Tribeca',
			'telephone' => '+33970770030',
			'email'     => 'contact@tribeca-it.fr',
			'street'    => '19, rue de Sarre',
			'zip'       => '57070',
			'city'      => 'Metz',
			'region'    => 'Grand Est',
			'linkedin'  => 'https://www.linkedin.com/company/tribeca-it-fr',
		)
	);
}

/**
 * Données structurées : fiche entreprise locale sur l'accueil,
 * service sur les pages enfants de « Services », FAQ si la page en contient.
 */
function tribeca_json_ld() {
	if ( apply_filters( 'tribeca_disable_json_ld', false ) ) {
		return;
	}
	$b      = tribeca_business();
	$graphs = array();

	if ( is_front_page() ) {
		$graphs[] = array(
			'@context'                  => 'https://schema.org',
			'@type'                     => 'ProfessionalService',
			'@id'                       => home_url( '/#organisation' ),
			'name'                      => $b['name'],
			'url'                       => home_url( '/' ),
			'description'               => get_bloginfo( 'description' ),
			'telephone'                 => $b['telephone'],
			'email'                     => $b['email'],
			'address'                   => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => $b['street'],
				'postalCode'      => $b['zip'],
				'addressLocality' => $b['city'],
				'addressRegion'   => $b['region'],
				'addressCountry'  => 'FR',
			),
			'openingHoursSpecification' => array(
				array(
					'@type'     => 'OpeningHoursSpecification',
					'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ),
					'opens'     => '09:00',
					'closes'    => '17:00',
				),
			),
			'sameAs'                    => array( $b['linkedin'] ),
		);
	}

	if ( is_page() ) {
		$post   = get_queried_object();
		$parent = $post && $post->post_parent ? get_post( $post->post_parent ) : null;
		if ( $parent && 'services' === $parent->post_name ) {
			$graphs[] = array(
				'@context'    => 'https://schema.org',
				'@type'       => 'Service',
				'name'        => get_the_title( $post ),
				'serviceType' => get_the_title( $post ),
				'url'         => get_permalink( $post ),
				'areaServed'  => 'FR',
				'provider'    => array( '@id' => home_url( '/#organisation' ) ),
			);
		}
	}

	global $tribeca_faq;
	if ( ! empty( $tribeca_faq ) ) {
		$graphs[] = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => $tribeca_faq,
		);
	}

	foreach ( $graphs as $g ) {
		echo '<script type="application/ld+json">' . wp_json_encode( $g, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "</script>\n";
	}
}
add_action( 'wp_footer', 'tribeca_json_ld' );

/**
 * Collecte les blocs « Détails » portant la classe faq pour la FAQ structurée.
 *
 * @param string $content Rendu du bloc.
 * @param array  $block   Bloc.
 * @return string
 */
function tribeca_collect_faq( $content, $block ) {
	if ( 'core/details' !== $block['blockName'] || empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'faq' ) ) {
		return $content;
	}
	if ( preg_match( '#<summary[^>]*>(.*?)</summary>(.*)</details>#s', $content, $m ) ) {
		global $tribeca_faq;
		$tribeca_faq[] = array(
			'@type'          => 'Question',
			'name'           => wp_strip_all_tags( $m[1] ),
			'acceptedAnswer' => array( '@type' => 'Answer', 'text' => trim( wp_strip_all_tags( $m[2] ) ) ),
		);
	}
	return $content;
}
add_filter( 'render_block', 'tribeca_collect_faq', 10, 2 );
