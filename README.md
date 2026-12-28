# Maquette – refonte du site Tribeca

Maquette statique (HTML/CSS, sans framework) de la refonte de https://www.tribeca-it.fr/.

- 7 pages : accueil, 4 services, contact, mentions légales
- SEO : titles/descriptions dédiés, canonical, Open Graph, JSON-LD (ProfessionalService, Service, BreadcrumbList, FAQPage), sitemap.xml, robots.txt
- Accessibilité visée RGAA / WCAG 2.2 AA

## Publication GitHub Pages
Settings → Pages → Source : « Deploy from a branch », branche `main`, dossier `/ (root)`.

## Régénérer les pages
`python3 _src/build.py .` (les pages sont produites à partir de `_src/build.py` et `_src/style.css`).

## Avant la mise en production
Retirer `<meta name="robots" content="noindex">` et le bandeau « maquette », brancher le formulaire, compléter les mentions légales.

## Thème WordPress
Le dossier `wordpress/tribeca/` contient le thème bloc WordPress issu de cette maquette (sans Elementor).
Installation et migration : voir `wordpress/tribeca/readme.txt`.

## Nouvelle maquette (Tribeca 2026)
- Thème WordPress : `wordpress/tribeca-2026/`
- Aperçu statique pour GitHub Pages : `tribeca-2026/index.html`, publié sur https://lucalass.github.io/Tribeca/tribeca-2026/
  (GitHub Pages n'exécute pas WordPress : l'aperçu est un export du rendu du thème)
