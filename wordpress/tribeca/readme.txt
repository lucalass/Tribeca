=== Tribeca ===
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
License: GPLv2 or later

Thème bloc sur mesure pour Tribeca. Léger, accessible et pensé pour le référencement local.
Testé sur WordPress 7.2 : toutes les pages se chargent dans l'éditeur sans bloc invalide.

== Contenu du thème ==

* Gabarits : accueil, page, page composée (pleine largeur), article, actualités, archives, recherche, 404.
* En-tête collant avec menu Services déroulant, Actualités, Contact et bouton « Portail client ».
* Pied de page avec coordonnées, liens et signature.
* Compositions prêtes à l'emploi (Ajouter une page > choisir une composition « Tribeca ») :
  accueil, Réseaux IT, Cybersécurité, Communications unifiées, Maintenance et supervision,
  Contact, Mentions légales, ainsi que les sections « Grille des services », « Questions fréquentes »
  et « Appel à l'action ».
* Styles de blocs : Carte (groupe), Coches et Étapes (listes).
* Polices Inter et Sora hébergées dans le thème : aucun appel à Google Fonts, donc pas de transfert de données hors UE.
* Données structurées : ProfessionalService (accueil), Service (pages enfants de « Services »),
  FAQPage (blocs Détails portant la classe « faq »). Désactivables avec le filtre tribeca_disable_json_ld.
* Allègement : emojis, generator, RSD et shortlink retirés.

== Mise en place sur le site existant ==

Faire d'abord une sauvegarde complète (fichiers et base), idéalement sur une copie de préproduction.

1. Apparence > Thèmes > Ajouter > Téléverser le zip, puis activer « Tribeca ».
2. Pour chaque page existante (même adresse, pour garder le référencement) :
   ouvrir la page, supprimer l'ancien contenu Elementor, insérer la composition Tribeca correspondante,
   choisir le modèle « Page composée (pleine largeur) », puis mettre à jour.
   Adresses conservées : /, /services/, /services/reseaux-it/, /services/cybersecurite/,
   /services/communications-unifiees/, /services/maintenance-et-supervision/, /contact/.
3. Créer une page « Actualités » (/actualites/) et la définir comme page des articles
   (Réglages > Lecture). Les articles existants (NIS 2, CNIL…) gardent leur adresse.
4. Créer une page « Mentions légales » (/mentions-legales/) à partir de sa composition et la compléter.
5. Logo : Apparence > Éditeur > En-tête, bloc Logo du site. Si le logo contient déjà le nom,
   supprimer le bloc Titre du site à côté.
6. Formulaire de contact : dans Contact Form 7, créer un formulaire nommé exactement
   « Contact Tribeca » avec le modèle ci-dessous. La page Contact l'affiche automatiquement.
7. Une fois tout vérifié, désactiver puis supprimer Elementor, Slider Revolution, rselements et les thèmes
   Braintech. Garder All in One SEO (titres, descriptions, sitemap) et Complianz si un outil de mesure
   d'audience avec cookies est conservé.
8. Vider les caches, puis contrôler les pages dans Google Search Console.

== Modèle Contact Form 7 accessible ==

<label for="cf-nom">Nom et prénom *</label>
[text* nom id:cf-nom autocomplete:name]

<label for="cf-societe">Société</label>
[text societe id:cf-societe autocomplete:organization]

<label for="cf-email">E-mail professionnel *</label>
[email* email id:cf-email autocomplete:email]

<label for="cf-tel">Téléphone</label>
[tel tel id:cf-tel autocomplete:tel]

<label for="cf-sujet">Sujet *</label>
[select* sujet id:cf-sujet first_as_label "Choisissez un sujet" "Demande d'audit" "Réseaux IT" "Cybersécurité" "Communications unifiées" "Maintenance et supervision" "Autre demande"]

<label for="cf-message">Votre message *</label>
[textarea* message id:cf-message]

[acceptance rgpd] J'accepte que mes données soient utilisées pour traiter ma demande, conformément à la <a href="/mentions-legales/">politique de confidentialité</a>. [/acceptance]

[submit "Envoyer ma demande"]

== Personnaliser les coordonnées des données structurées ==

add_filter( 'tribeca_business', function ( $b ) {
	$b['telephone'] = '+33970770030';
	return $b;
} );
