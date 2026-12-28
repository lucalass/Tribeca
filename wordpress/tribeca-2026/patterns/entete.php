<?php
/**
 * Title: En-tête
 * Slug: tribeca-2026/entete
 * Inserter: no
 */
?>
<!-- wp:group {"className": "site-header", "layout": {"type": "constrained"}} -->
<div class="wp-block-group site-header"><!-- wp:group {"align": "wide", "style": {"spacing": {"padding": {"top": "14px", "bottom": "14px"}}}, "layout": {"type": "flex", "flexWrap": "nowrap", "justifyContent": "space-between"}} -->
<div class="wp-block-group alignwide" style="padding-top:14px;padding-bottom:14px"><!-- wp:image {"sizeSlug": "full", "linkDestination": "custom", "className": "site-logo"} -->
<figure class="wp-block-image size-full site-logo"><a href="/"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-tribeca.png' ) ); ?>" alt="Tribeca, accueil"/></a></figure>
<!-- /wp:image -->

<!-- wp:navigation {"overlayMenu":"mobile","ariaLabel":"Navigation principale","layout":{"type":"flex","justifyContent":"right"},"style":{"spacing":{"blockGap":"28px"}}} -->
<!-- wp:navigation-link {"label": "Accueil", "url": "/", "kind": "custom"} /-->
<!-- wp:navigation-submenu {"label":"Services","url":"/services/","kind":"custom"} -->
<!-- wp:navigation-link {"label": "Réseaux IT", "url": "/services/reseaux-it/", "kind": "custom"} /-->
<!-- wp:navigation-link {"label": "Cybersécurité", "url": "/services/cybersecurite/", "kind": "custom"} /-->
<!-- wp:navigation-link {"label": "Communications Unifiées", "url": "/services/communications-unifiees/", "kind": "custom"} /-->
<!-- wp:navigation-link {"label": "Maintenance et Supervision", "url": "/services/maintenance-et-supervision/", "kind": "custom"} /-->
<!-- /wp:navigation-submenu -->
<!-- wp:navigation-link {"label": "Actualités", "url": "/blog/", "kind": "custom"} /-->
<!-- wp:navigation-link {"label": "Contact", "url": "/contact/", "kind": "custom"} /-->
<!-- wp:navigation-link {"label": "Portail Client", "url": "https://tribeca-it.atlassian.net/servicedesk/customer/portals", "kind": "custom", "className": "portal"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
