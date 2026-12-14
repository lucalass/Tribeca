<?php
/**
 * Title: Page d'accueil
 * Slug: tribeca/page-accueil
 * Categories: tribeca
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"backgroundColor":"navy","textColor":"base","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"},"tagName":"section"} -->
<section class="wp-block-group alignfull has-base-color has-text-color has-navy-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","verticalAlignment":"center"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"width":"55%","verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%"><!-- wp:heading {"textColor":"base","level":1} -->
<h1 class="wp-block-heading has-base-color has-text-color">Votre informatique, fiable et sécurisée, de l'audit au support</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"on-navy","fontSize":"large"} -->
<p class="has-large-font-size has-on-navy-color has-text-color">Intégrateur IT basé à Metz, Tribeca conçoit, sécurise et maintient les réseaux, la téléphonie et les infrastructures des entreprises depuis plus de 20 ans.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact/">Demander un audit</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#services">Voir nos services</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:group {"className":"hero-facts","layout":{"type":"flex","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"32px"}}} -->
<div class="wp-block-group hero-facts"><!-- wp:paragraph {"textColor":"on-navy"} -->
<p class="has-on-navy-color has-text-color"><strong style="font-size:32px">20 ans+</strong><br>d'expérience terrain</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"on-navy"} -->
<p class="has-on-navy-color has-text-color"><strong style="font-size:32px">4 pôles</strong><br>d'expertise complémentaires</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"on-navy"} -->
<p class="has-on-navy-color has-text-color"><strong style="font-size:32px">1 portail</strong><br>pour suivre vos tickets</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/hero.svg' ) ); ?>" alt="Schéma : votre système d'information au centre, relié aux quatre pôles de Tribeca (réseaux IT, cybersécurité, communications unifiées, maintenance et supervision)"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"},"anchor":"services","tagName":"section"} -->
<section id="services" class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Quatre expertises pour un système d'information sans faille</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large","textColor":"muted"} -->
<p class="has-large-font-size has-muted-color has-text-color">Conseil, conception, mise en œuvre, exploitation : nous vous accompagnons à chaque étape du cycle de vie de vos infrastructures.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"layout":{"type":"grid","minimumColumnWidth":"260px"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card","style":{"spacing":{"padding":{"top":"28px","right":"28px","bottom":"28px","left":"28px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card" style="padding-top:28px;padding-right:28px;padding-bottom:28px;padding-left:28px"><!-- wp:image {"width":"52px","height":"52px","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/icon-net.svg' ) ); ?>" alt="" style="width:52px;height:52px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Réseaux IT</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-small-font-size has-muted-color has-text-color">Audit, architecture, salles informatiques, fibre et cuivre : un réseau simple, stable et hautement disponible.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="/services/reseaux-it/">En savoir plus<span class="screen-reader-text"> : Réseaux IT</span> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","style":{"spacing":{"padding":{"top":"28px","right":"28px","bottom":"28px","left":"28px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card" style="padding-top:28px;padding-right:28px;padding-bottom:28px;padding-left:28px"><!-- wp:image {"width":"52px","height":"52px","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/icon-sec.svg' ) ); ?>" alt="" style="width:52px;height:52px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Cybersécurité</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-small-font-size has-muted-color has-text-color">Audit, conception sécurisée, tests d'intrusion et plan de crise, jusqu'aux réseaux industriels et à l'IoT.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="/services/cybersecurite/">En savoir plus<span class="screen-reader-text"> : Cybersécurité</span> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","style":{"spacing":{"padding":{"top":"28px","right":"28px","bottom":"28px","left":"28px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card" style="padding-top:28px;padding-right:28px;padding-bottom:28px;padding-left:28px"><!-- wp:image {"width":"52px","height":"52px","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/icon-uc.svg' ) ); ?>" alt="" style="width:52px;height:52px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Communications unifiées</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-small-font-size has-muted-color has-text-color">Téléphonie SIP, IPBX sur site, VoIP cloud ou hybride : des outils pensés pour la mobilité et le télétravail.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="/services/communications-unifiees/">En savoir plus<span class="screen-reader-text"> : Communications unifiées</span> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","style":{"spacing":{"padding":{"top":"28px","right":"28px","bottom":"28px","left":"28px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card" style="padding-top:28px;padding-right:28px;padding-bottom:28px;padding-left:28px"><!-- wp:image {"width":"52px","height":"52px","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/icon-sup.svg' ) ); ?>" alt="" style="width:52px;height:52px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Maintenance et supervision</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-small-font-size has-muted-color has-text-color">Supervision de l'infrastructure, maintenance préventive et support réactif, avec un suivi transparent des tickets.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="/services/maintenance-et-supervision/">En savoir plus<span class="screen-reader-text"> : Maintenance et supervision</span> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"backgroundColor":"alt","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"},"tagName":"section"} -->
<section class="wp-block-group alignfull has-alt-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Vous accompagner dans tous vos projets</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large","textColor":"muted"} -->
<p class="has-large-font-size has-muted-color has-text-color">Des équipes certifiées par des constructeurs et éditeurs reconnus, avec un seul objectif : la disponibilité de vos services.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact/">Discutons de votre besoin</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:list {"className":"is-style-ticks"} -->
<ul class="wp-block-list is-style-ticks"><!-- wp:list-item -->
<li><strong>Audit</strong> : analyse de vos infrastructures et des axes d'amélioration.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Architecture</strong> : un réseau simple, fiable, stable et hautement disponible.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Expertise</strong> : des ingénieurs certifiés sur les technologies du marché.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Gestion de projet</strong> : une réponse sur mesure et des coûts maîtrisés à chaque étape.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Maintenance</strong> : firmwares, mises à jour, analyse de performance, obsolescence, intervention sur site selon SLA, tests de coupure planifiés.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"},"tagName":"section"} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Comment travaillons-nous avec nos clients ?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large","textColor":"muted"} -->
<p class="has-large-font-size has-muted-color has-text-color">Une méthode en quatre étapes, claire et partagée dès le premier rendez-vous.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"ordered":true,"className":"is-style-steps"} -->
<ol class="wp-block-list is-style-steps"><!-- wp:list-item -->
<li><strong>Découverte</strong>Nous écoutons vos enjeux, vos contraintes et l'existant.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Planification</strong>Nous construisons la solution, le budget et le calendrier.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Exécution</strong>Nos équipes déploient, testent et sécurisent.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Finalisation</strong>Recette, documentation et passage en maintenance.</li>
<!-- /wp:list-item --></ol>
<!-- /wp:list --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"backgroundColor":"alt","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"},"tagName":"section"} -->
<section class="wp-block-group alignfull has-alt-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Actualités et veille</h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":7,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"260px"}} -->
<!-- wp:post-date {"textColor":"muted","fontSize":"small"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":20} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:paragraph -->
<p><a href="/actualites/">Toutes les actualités →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"},"tagName":"section"} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Questions fréquentes</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large","textColor":"muted"} -->
<p class="has-large-font-size has-muted-color has-text-color">Vous ne trouvez pas votre réponse ? <a href="/contact/">Écrivez-nous</a>.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:details {"className":"faq"} -->
<details class="wp-block-details faq"><summary>Dans quels domaines Tribeca intervient-elle ?</summary><!-- wp:paragraph -->
<p>Tribeca accompagne les entreprises sur quatre pôles : les réseaux IT, la cybersécurité, les communications unifiées, ainsi que la maintenance et la supervision des infrastructures.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"faq"} -->
<details class="wp-block-details faq"><summary>Comment se déroule un premier projet ?</summary><!-- wp:paragraph -->
<p>Tout commence par une phase de découverte et, si besoin, un audit de l'existant. Nous planifions ensuite l'intervention, l'exécutons, puis finalisons avec vous la recette et la documentation.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"faq"} -->
<details class="wp-block-details faq"><summary>Comment suivre mes demandes de support ?</summary><!-- wp:paragraph -->
<p>Chaque client dispose d'un portail de support où il peut ouvrir des tickets et suivre en temps réel l'avancement des incidents et des actions menées.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"faq"} -->
<details class="wp-block-details faq"><summary>Pouvez-vous intervenir sur site ?</summary><!-- wp:paragraph -->
<p>Oui. Selon votre contrat de maintenance, nos techniciens interviennent sur site dans les délais prévus par le niveau de service (SLA) convenu.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"backgroundColor":"blue-solid","textColor":"base","align":"full","className":"tribeca-cta","style":{"spacing":{"padding":{"top":"48px","bottom":"48px"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"},"tagName":"section"} -->
<section class="wp-block-group alignfull tribeca-cta has-base-color has-text-color has-blue-solid-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:48px;padding-bottom:48px"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:columns {"align":"wide","verticalAlignment":"center"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"textColor":"base","level":2} -->
<h2 class="wp-block-heading has-base-color has-text-color">Un projet, une question ?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"base"} -->
<p class="has-base-color has-text-color">Nos équipes vous répondent du lundi au vendredi, de 9 h à 17 h.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"base","textColor":"navy"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-navy-color has-base-background-color has-text-color has-background wp-element-button" href="/contact/">Demander un échange</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="tel:+33970770030">Appeler le 09 70 77 00 30</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
