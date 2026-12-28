=== Tribeca 2026 ===
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
License: GPLv2 or later

Contenus et identité du site Tribeca actuel, dans une mise en page modernisée. Thème bloc, sans Elementor ni JavaScript ajouté.

== Installation (sur une copie de test) ==

1. Apparence > Thèmes > Ajouter > Téléverser le zip, puis activer.
2. Apparence > Pages Tribeca > « Créer les pages manquantes ». Les pages déjà présentes ne sont jamais modifiées ;
   pour une page existante, insérer la composition « Tribeca 2026 » correspondante à la main.
3. Contact : créer dans Contact Form 7 un formulaire nommé exactement « Contact Tribeca ».
   Il remplace automatiquement l'aperçu inactif de la page Contact.

== Bandeau d'appel ==

* Le numéro se modifie dans le paragraphe du bandeau (classe « phone ») : le texte et le lien « tel: ».
* Les chiffres défilent à l'arrivée à l'écran et au survol (assets/appel.js, inc/appel.php), sauf si le visiteur
  a demandé à réduire les animations.

== Actualités ==

* La page Actualités met à la une l'article épinglé (option « Épingler » de l'éditeur), sinon le plus récent.
* Sans image mise en avant, un visuel automatique s'affiche selon le thème : l'identifiant de la catégorie contient
  « cyber », « reseau » ou « equipe » ; un visuel neutre sert pour les autres.
* Le style de liste « Liens et documents » présente les vidéos et fichiers à télécharger.

== Faire écrire les employés ==

1. Comptes > Ajouter : un compte par employé, rôle « Contributeur ». La personne qui relit a le rôle « Éditeur ».
2. L'employé : Articles > Ajouter. Il remplit la trame, choisit un thème, ajoute une photo s'il en a une,
   puis clique sur « Soumettre à la relecture ». Il ne peut pas publier lui-même.
3. Un e-mail part à l'adresse d'administration (Réglages > Général). Pour une autre adresse :
   add_filter( 'tb26_relecteur', function () { return 'relecture@exemple.fr'; } );
4. La personne qui relit : Articles > En attente de relecture, corrige si besoin, puis publie.
Une fois l'article publié, son auteur ne peut plus le modifier.

== Mouvement ==

Changement de page : View Transitions natives (Chrome, Edge, Safari récents). Les autres navigateurs changent de page
normalement. Rien ne bouge si le visiteur a activé « réduire les animations ».

== Crédits ==

Police Livvic, SIL Open Font License (assets/fonts/OFL.txt). Photos et logo : site Tribeca actuel ; vérifier les licences des photos.
