<?php
/**
 * Thème Tribeca 2026.
 *
 * @package Tribeca2026
 */

defined( 'ABSPATH' ) || exit;

require get_theme_file_path( 'inc/pages.php' );
require get_theme_file_path( 'inc/actualites.php' );
require get_theme_file_path( 'inc/redaction.php' );
require get_theme_file_path( 'inc/appel.php' );

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/theme.css' );
		add_theme_support( 'responsive-embeds' );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'tribeca-2026', get_theme_file_uri( 'assets/theme.css' ), array(), wp_get_theme()->get( 'Version' ) );
	}
);

add_action(
	'init',
	function () {
		register_block_pattern_category( 'tribeca-2026', array( 'label' => 'Tribeca 2026' ) );
		register_block_style( 'core/list', array( 'name' => 'coches', 'label' => 'Coches' ) );
		register_block_style( 'core/list', array( 'name' => 'ressources', 'label' => 'Liens et documents' ) );
		add_shortcode( 'tribeca_contact', 'tb26_contact_form' );
	}
);

/**
 * Formulaire de contact : le formulaire Contact Form 7 nommé « Contact Tribeca »
 * s'il existe, sinon un aperçu inactif avec les mêmes champs que le site actuel.
 *
 * @return string
 */
function tb26_contact_form() {
	if ( class_exists( 'WPCF7_ContactForm' ) ) {
		foreach ( WPCF7_ContactForm::find( array( 'title' => 'Contact Tribeca' ) ) as $form ) {
			if ( 'Contact Tribeca' === $form->title() ) {
				return do_shortcode( '[contact-form-7 id="' . $form->id() . '"]' );
			}
		}
	}
	ob_start();
	?>
	<div class="contact-form" role="group" aria-label="Vos coordonnées">
		<label>Nom <input type="text" autocomplete="name"></label>
		<label>Email <input type="email" autocomplete="email"></label>
		<label>Numéro de téléphone <input type="tel" autocomplete="tel"></label>
		<label>Site internet <input type="url" autocomplete="url"></label>
		<label class="full">Votre message <textarea rows="6"></textarea></label>
		<div class="full"><button type="button" class="wp-element-button" disabled>Envoyer</button>
		<p class="form-note">Aperçu : l'envoi sera actif une fois le formulaire « Contact Tribeca » créé dans Contact Form 7.</p></div>
	</div>
	<?php
	// Sans retours à la ligne : wpautop ajouterait des <br> entre les champs.
	return preg_replace( '/\s*\n\s*/', '', ob_get_clean() );
}
