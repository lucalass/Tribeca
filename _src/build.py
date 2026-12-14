import json, os, sys, shutil
OUT = sys.argv[1]
os.makedirs(OUT, exist_ok=True)
shutil.copy(os.path.join(os.path.dirname(__file__), "style.css"), os.path.join(OUT, "style.css"))
BASE = "https://www.tribeca-it.fr/"
TEL, TEL_INT = "09 70 77 00 30", "+33970770030"
MAIL = "contact@tribeca-it.fr"
PORTAL = "https://tribeca-it.atlassian.net/servicedesk/customer/portals"
LINKEDIN = "https://www.linkedin.com/company/tribeca-it-fr"

ICONS = {
 "net": '<circle cx="12" cy="5" r="2.5"/><circle cx="5" cy="19" r="2.5"/><circle cx="19" cy="19" r="2.5"/><path d="M12 7.5v4M12 11.5 6.5 17M12 11.5l5.5 5.5"/>',
 "sec": '<path d="M12 3 4 6v6c0 4.5 3.4 8.3 8 9 4.6-.7 8-4.5 8-9V6z"/><path d="m8.5 12 2.5 2.5 4.5-5"/>',
 "uc": '<path d="M4 5h11a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2H9l-4 3v-3H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z"/><path d="M17 9h3a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-1v2l-3-2h-4"/>',
 "sup": '<path d="M3 12h4l3-7 4 14 3-7h4"/>',
}
def icon(k): return f'<div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24">{ICONS[k]}</svg></div>'

SERVICES = [
 ("reseaux-it", "Réseaux IT", "net", "Audit, architecture, salles informatiques, fibre et cuivre : un réseau simple, stable et hautement disponible."),
 ("cybersecurite", "Cybersécurité", "sec", "Audit, conception sécurisée, tests d'intrusion et plan de crise, jusqu'aux réseaux industriels et à l'IoT."),
 ("communications-unifiees", "Communications unifiées", "uc", "Téléphonie SIP, IPBX sur site, VoIP cloud ou hybride : des outils pensés pour la mobilité et le télétravail."),
 ("maintenance-supervision", "Maintenance et supervision", "sup", "Supervision de l'infrastructure, maintenance préventive et support réactif, avec un suivi transparent des tickets."),
]

LOGO = '<svg viewBox="0 0 40 40" aria-hidden="true"><rect width="40" height="40" rx="10" fill="#0b70e1"/><path d="M11 13h18M20 13v16" stroke="#fff" stroke-width="4" stroke-linecap="round"/><circle cx="29" cy="27" r="3" fill="#00c2a8"/></svg>'

ORG = {
 "@context": "https://schema.org", "@type": "ProfessionalService", "@id": BASE + "#organisation",
 "name": "Tribeca", "url": BASE, "telephone": TEL_INT, "email": MAIL,
 "description": "Intégrateur IT à Metz : réseaux, cybersécurité, communications unifiées, maintenance et supervision.",
 "address": {"@type": "PostalAddress", "streetAddress": "19, rue de Sarre", "postalCode": "57070", "addressLocality": "Metz", "addressRegion": "Grand Est", "addressCountry": "FR"},
 "openingHoursSpecification": [{"@type": "OpeningHoursSpecification", "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday"], "opens": "09:00", "closes": "17:00"}],
 "sameAs": [LINKEDIN],
 "hasOfferCatalog": {"@type": "OfferCatalog", "name": "Services", "itemListElement": [{"@type": "Offer", "itemOffered": {"@type": "Service", "name": s[1], "url": BASE + s[0] + ".html"}} for s in SERVICES]},
}

def nav(cur):
    short = {"reseaux-it":"Réseaux","cybersecurite":"Cybersécurité","communications-unifiees":"Communications","maintenance-supervision":"Supervision"}
    items = [(s[0] + ".html", short[s[0]]) for s in SERVICES] + [("contact.html", "Contact")]
    li = "".join(f'<li><a href="{h}"{" aria-current=\"page\"" if h == cur else ""}>{t}</a></li>' for h, t in items)
    return li + f'<li><a class="btn pri" href="{PORTAL}" rel="noopener">Portail client</a></li>'

def page(file, title, desc, body, crumbs=None, extra_ld=None):
    lds = [ORG]
    if crumbs:
        lds.append({"@context": "https://schema.org", "@type": "BreadcrumbList", "itemListElement": [
            {"@type": "ListItem", "position": i + 1, "name": n, "item": BASE + (h if h != "index.html" else "")} for i, (h, n) in enumerate(crumbs)]})
    if extra_ld: lds.append(extra_ld)
    canon = BASE + ("" if file == "index.html" else file)
    ld = "\n".join(f'<script type="application/ld+json">{json.dumps(x, ensure_ascii=False)}</script>' for x in lds)
    html = f'''<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{title}</title>
<meta name="robots" content="noindex"><!-- maquette : à retirer à la mise en ligne -->
<meta name="description" content="{desc}">
<link rel="canonical" href="{canon}">
<meta property="og:type" content="website"><meta property="og:locale" content="fr_FR"><meta property="og:site_name" content="Tribeca">
<meta property="og:title" content="{title}"><meta property="og:description" content="{desc}"><meta property="og:url" content="{canon}">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#061340">
<link rel="icon" href="data:image/svg+xml,{LOGO.replace('#', '%23').replace('"', "'")}">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@700;800&display=swap">
<link rel="stylesheet" href="style.css">
{ld}
</head>
<body>
<a class="skip" href="#contenu">Aller au contenu</a>
<div class="note" role="note">Maquette de démonstration — contenu repris du site actuel, formulaires non connectés.</div>
<header class="top"><div class="wrap">
<a class="logo" href="index.html" aria-label="Tribeca, accueil">{LOGO}tribeca</a>
<button class="burger" aria-expanded="false" aria-controls="menu" aria-label="Ouvrir le menu"><svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg></button>
<nav aria-label="Navigation principale"><ul class="menu" id="menu">{nav(file)}</ul></nav>
</div></header>
<main id="contenu" tabindex="-1">
{body}
</main>
<footer><div class="wrap">
<div><a class="logo" href="index.html" aria-label="Tribeca, accueil">{LOGO}tribeca</a>
<p style="margin-top:14px">Intégrateur informatique à Metz depuis plus de 20 ans : réseaux, cybersécurité, communications unifiées, maintenance et supervision.</p></div>
<nav aria-labelledby="f-serv"><h2 id="f-serv">Services</h2><ul>{"".join(f'<li><a href="{s[0]}.html">{s[1]}</a></li>' for s in SERVICES)}</ul></nav>
<div><h2>Nous joindre</h2><address style="font-style:normal">19, rue de Sarre<br>57070 Metz<br><a href="tel:{TEL_INT}">{TEL}</a><br><a href="mailto:{MAIL}">{MAIL}</a><br>Lun.–ven., 9 h – 17 h</address></div>
<div><h2>Liens</h2><ul><li><a href="contact.html">Contact et devis</a></li><li><a href="{PORTAL}" rel="noopener">Portail client</a></li><li><a href="{LINKEDIN}" rel="noopener">LinkedIn</a></li><li><a href="mentions-legales.html">Mentions légales</a></li></ul></div>
</div>
<div class="legal"><div class="wrap"><span>© <span id="y">2026</span> Tribeca. Tous droits réservés.</span><span>Conception et maquette : LUCA</span><span><a href="mentions-legales.html">Mentions légales et confidentialité</a></span></div></div>
</footer>
<script>{{
const b=document.querySelector('.burger'),m=document.getElementById('menu');
b.addEventListener('click',()=>{{const o=m.classList.toggle('open');b.setAttribute('aria-expanded',o);b.setAttribute('aria-label',o?'Fermer le menu':'Ouvrir le menu')}});
document.addEventListener('keydown',e=>{{if(e.key==='Escape'&&m.classList.contains('open')){{m.classList.remove('open');b.setAttribute('aria-expanded','false');b.focus()}}}});
document.getElementById('y').textContent=new Date().getFullYear();
const f=document.getElementById('form');
if(f)f.addEventListener('submit',e=>{{e.preventDefault();if(!f.reportValidity())return;const o=document.getElementById('ok');o.hidden=false;o.focus();f.reset()}});
}}</script>
</body>
</html>
'''
    open(os.path.join(OUT, file), "w", encoding="utf-8").write(html)

HERO_ART = '''<svg viewBox="0 0 520 420" role="img" aria-labelledby="art-t">
<title id="art-t">Schéma : le système d'information au centre, relié aux quatre pôles de Tribeca</title>
<defs><radialGradient id="g" cx="50%" cy="50%" r="50%"><stop offset="0" stop-color="#0b70e1" stop-opacity=".55"/><stop offset="1" stop-color="#0b70e1" stop-opacity="0"/></radialGradient></defs>
<circle cx="260" cy="210" r="200" fill="url(#g)"/>
<g stroke="#2d63c7" stroke-width="1" fill="none" opacity=".6">
<circle cx="260" cy="210" r="120"/><circle cx="260" cy="210" r="185" stroke-dasharray="3 7"/></g>
<g stroke="#5aa2ff" stroke-width="2.5">
<line x1="260" y1="210" x2="110" y2="85"/><line x1="260" y1="210" x2="420" y2="85"/><line x1="260" y1="210" x2="110" y2="340"/><line x1="260" y1="210" x2="420" y2="340"/></g>
<g fill="#00c2a8"><circle class="pulse" cx="185" cy="147" r="5"/><circle class="pulse" cx="340" cy="275" r="5" style="animation-delay:1.2s"/><circle class="pulse" cx="340" cy="147" r="5" style="animation-delay:.6s"/><circle class="pulse" cx="185" cy="275" r="5" style="animation-delay:1.8s"/></g>
<g font-family="Inter,sans-serif" font-weight="600" font-size="15" fill="#fff" text-anchor="middle">
<rect x="205" y="168" width="110" height="84" rx="18" fill="#0b70e1"/><text x="260" y="205" font-size="13" fill="#d7e6ff">Votre</text><text x="260" y="226" font-size="17">SI</text>
<rect x="40" y="55" width="140" height="60" rx="14" fill="#0e1d49" stroke="#5aa2ff"/><text x="110" y="91">Réseaux IT</text>
<rect x="350" y="55" width="140" height="60" rx="14" fill="#0e1d49" stroke="#5aa2ff"/><text x="420" y="91">Cybersécurité</text>
<rect x="30" y="310" width="160" height="60" rx="14" fill="#0e1d49" stroke="#5aa2ff"/><text x="110" y="336">Communications</text><text x="110" y="356">unifiées</text>
<rect x="345" y="310" width="150" height="60" rx="14" fill="#0e1d49" stroke="#5aa2ff"/><text x="420" y="336">Maintenance</text><text x="420" y="356">et supervision</text>
</g></svg>'''

def sub_hero(slug, name, intro, k):
    return f'''<section class="hero sub"><div class="wrap"><div>
<nav class="crumbs" aria-label="Fil d'Ariane"><ol><li><a href="index.html">Accueil</a></li><li><a href="index.html#services">Services</a></li><li aria-current="page">{name}</li></ol></nav>
<h1>{name}</h1><p>{intro}</p>
<div class="ctas"><a class="btn pri" href="contact.html?sujet={slug}">Parler de votre projet</a><a class="btn sec" href="tel:{TEL_INT}">Appeler le {TEL}</a></div></div>
<div aria-hidden="true" style="justify-self:center"><svg viewBox="0 0 24 24" width="220" height="220" fill="none" stroke="#5aa2ff" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round">{ICONS[k]}</svg></div>
</div></section>'''

def cta(t="Un projet, une question ?", p="Nos équipes vous répondent du lundi au vendredi, de 9 h à 17 h."):
    return f'''<section class="cta" aria-labelledby="cta-t"><div class="wrap"><div><h2 id="cta-t">{t}</h2><p>{p}</p></div>
<div style="display:flex;gap:12px;flex-wrap:wrap"><a class="btn" style="background:#fff;color:#061340" href="contact.html">Demander un échange</a><a class="btn sec" href="tel:{TEL_INT}">{TEL}</a></div></div></section>'''

def others(cur):
    return '<section class="band alt" aria-labelledby="oth"><div class="wrap"><h2 id="oth">Nos autres expertises</h2><div class="grid">' + "".join(
        f'<article class="card">{icon(s[2])}<h3>{s[1]}</h3><p>{s[3]}</p><a class="more" href="{s[0]}.html">Découvrir<span class="sr"> {s[1]}</span> →</a></article>' for s in SERVICES if s[0] != cur) + '</div></div></section>'

# ---------- ACCUEIL
FAQ = [
 ("Dans quels domaines Tribeca intervient-elle ?", "Tribeca accompagne les entreprises sur quatre pôles : les réseaux IT, la cybersécurité, les communications unifiées, ainsi que la maintenance et la supervision des infrastructures."),
 ("Comment se déroule un premier projet ?", "Tout commence par une phase de découverte et, si besoin, un audit de l'existant. Nous planifions ensuite l'intervention, l'exécutons, puis finalisons avec vous la recette et la documentation."),
 ("Comment suivre mes demandes de support ?", "Chaque client dispose d'un portail de support où il peut ouvrir des tickets et suivre en temps réel l'avancement des incidents et des actions menées."),
 ("Pouvez-vous intervenir sur site ?", "Oui. Selon votre contrat de maintenance, nos techniciens interviennent sur site dans les délais prévus par le niveau de service (SLA) convenu."),
]
FAQ_LD = {"@context": "https://schema.org", "@type": "FAQPage", "mainEntity": [{"@type": "Question", "name": q, "acceptedAnswer": {"@type": "Answer", "text": a}} for q, a in FAQ]}

home = f'''<section class="hero" aria-labelledby="h1"><div class="wrap"><div>
<h1 id="h1">Votre informatique, fiable et sécurisée, de l'audit au support</h1>
<p>Intégrateur IT basé à Metz, Tribeca conçoit, sécurise et maintient les réseaux, la téléphonie et les infrastructures des entreprises depuis plus de 20 ans.</p>
<div class="ctas"><a class="btn pri" href="contact.html">Demander un audit</a><a class="btn sec" href="#services">Voir nos services</a></div>
<div class="facts"><div><b>20 ans+</b><span>d'expérience terrain</span></div><div><b>4 pôles</b><span>d'expertise complémentaires</span></div><div><b>1 portail</b><span>pour suivre vos tickets en temps réel</span></div></div>
</div><div>{HERO_ART}</div></div></section>

<section class="band" id="services" aria-labelledby="s-t"><div class="wrap">
<h2 id="s-t">Quatre expertises pour un système d'information sans faille</h2>
<p class="lead">Conseil, conception, mise en œuvre, exploitation : nous vous accompagnons à chaque étape du cycle de vie de vos infrastructures.</p>
<div class="grid" style="margin-top:32px">{"".join(f'<article class="card">{icon(s[2])}<h3>{s[1]}</h3><p>{s[3]}</p><a class="more" href="{s[0]}.html" aria-label="En savoir plus : {s[1]}">En savoir plus →</a></article>' for s in SERVICES)}</div>
</div></section>

<section class="band alt" aria-labelledby="a-t"><div class="wrap two">
<div><h2 id="a-t">Vous accompagner dans tous vos projets</h2>
<p class="lead">Des équipes certifiées par des constructeurs et éditeurs reconnus, avec un seul objectif : la disponibilité de vos services.</p>
<a class="btn pri" href="contact.html" style="margin-top:12px">Discutons de votre besoin</a></div>
<ul class="ticks">
<li><strong>Audit</strong> : analyse de vos infrastructures et des axes d'amélioration.</li>
<li><strong>Architecture</strong> : un réseau simple, fiable, stable et hautement disponible.</li>
<li><strong>Expertise</strong> : des ingénieurs certifiés sur les technologies du marché.</li>
<li><strong>Gestion de projet</strong> : une réponse sur mesure et des coûts maîtrisés à chaque étape.</li>
<li><strong>Maintenance</strong> : firmwares, mises à jour, analyse de performance, obsolescence, intervention sur site selon SLA, tests de coupure planifiés.</li>
</ul></div></section>

<section class="band" aria-labelledby="m-t"><div class="wrap">
<h2 id="m-t">Comment travaillons-nous avec nos clients ?</h2>
<p class="lead">Une méthode en quatre étapes, claire et partagée dès le premier rendez-vous.</p>
<ol class="steps">
<li><h3>Découverte</h3><p>Nous écoutons vos enjeux, vos contraintes et l'existant.</p></li>
<li><h3>Planification</h3><p>Nous construisons la solution, le budget et le calendrier.</p></li>
<li><h3>Exécution</h3><p>Nos équipes déploient, testent et sécurisent.</p></li>
<li><h3>Finalisation</h3><p>Recette, documentation et passage en maintenance.</p></li>
</ol></div></section>

<section class="band alt" aria-labelledby="n-t"><div class="wrap">
<h2 id="n-t">Actualités et veille</h2>
<div class="news" style="margin-top:24px">
<article><time datetime="2023-05-26">26 mai 2023</time><h3><a href="#">NIS 2 : ce que la directive change pour votre entreprise</a></h3><p>Les nouvelles obligations de cybersécurité européennes et comment s'y préparer.</p></article>
<article><time datetime="2023-04-07">7 avril 2023</time><h3><a href="#">CNIL : le guide RGPD 2023</a></h3><p>Les recommandations de la CNIL pour sécuriser les données personnelles.</p></article>
<article><time datetime="2023-01-02">2 janvier 2023</time><h3><a href="#">Une année 2023 pleine de surprises</a></h3><p>Retour sur les tendances qui transforment les infrastructures IT.</p></article>
</div></div></section>

<section class="band" aria-labelledby="q-t"><div class="wrap two">
<div><h2 id="q-t">Questions fréquentes</h2><p class="lead">Vous ne trouvez pas votre réponse ? <a href="contact.html">Écrivez-nous</a>.</p></div>
<div>{"".join(f'<details><summary>{q}</summary><p>{a}</p></details>' for q, a in FAQ)}</div>
</div></section>
{cta()}'''
page("index.html", "Tribeca | Intégrateur réseaux, cybersécurité et téléphonie à Metz",
     "Tribeca, intégrateur IT à Metz depuis plus de 20 ans : réseaux, cybersécurité, communications unifiées, maintenance et supervision. Demandez un audit.",
     home, extra_ld=FAQ_LD)

# ---------- SERVICES
def service(slug, name, k, title, desc, intro, blocks, side_title, side):
    body = sub_hero(slug, name, intro, k)
    body += '<section class="band"><div class="wrap two"><div>' + "".join(f'<h2>{h}</h2>{c}' for h, c in blocks) + '</div>'
    body += f'<aside class="card" aria-labelledby="side-t" style="position:sticky;top:96px"><h2 id="side-t" style="font-size:22px">{side_title}</h2><ul class="ticks">{"".join(f"<li>{x}</li>" for x in side)}</ul><a class="btn pri" href="contact.html?sujet={slug}">Demander un devis</a></aside></div></section>'
    body += others(slug) + cta()
    page(slug + ".html", title, desc, body, crumbs=[("index.html", "Accueil"), (slug + ".html", name)],
         extra_ld={"@context": "https://schema.org", "@type": "Service", "name": name, "serviceType": name, "provider": {"@id": BASE + "#organisation"}, "areaServed": "France", "url": BASE + slug + ".html", "description": desc})

service("reseaux-it", "Réseaux IT", "net",
 "Réseaux informatiques à Metz : audit, architecture et maintenance | Tribeca",
 "Audit, conception et maintenance de réseaux d'entreprise à Metz : salles informatiques, fibre et cuivre, réseaux actifs, haute disponibilité.",
 "Avec le cloud, vos applications vivent hors de l'entreprise : votre réseau devient critique. Nous le concevons simple, fiable, stable et hautement disponible.",
 [("Audit de vos infrastructures", "<p>Nous analysons votre réseau pour identifier les axes d'amélioration et les problèmes qui pénalisent la performance de vos applications.</p>"),
  ("Une architecture pensée pour durer", "<p>Plus de 20 ans d'expérience dans la conception de salles informatiques et d'infrastructures. Cybersécurité et haute disponibilité sont intégrées dès la conception, y compris pour la supervision d'objets connectés (IoT).</p>"),
  ("Gestion de projet et conception", "<p>Chaque besoin est analysé pour une réponse personnalisée, avec conseil et maîtrise des coûts à chaque étape.</p><ul class='ticks'><li>Création de salles informatiques</li><li>Réseaux fibre ou cuivre</li><li>Étude et mise en place de réseaux actifs</li><li>Analyse de performance</li></ul>"),
  ("Maintenance préventive", "<p>Anticiper plutôt que subir les interruptions de service.</p>")],
 "La maintenance préventive comprend", ["Suivi des firmwares", "Mises à jour applicatives", "Analyse de performance des équipements", "Gestion du cycle de vie et de l'obsolescence", "Tests de coupure d'alimentation et de redondance"])

service("cybersecurite", "Cybersécurité", "sec",
 "Cybersécurité des entreprises à Metz : audit, tests d'intrusion, NIS 2 | Tribeca",
 "Audit de sécurité, conception sécurisée, tests d'intrusion, plan de gestion de crise et sécurité des réseaux industriels (OT, IoT) pour les entreprises.",
 "À quoi sert un pare-feu si la porte de la salle serveur reste ouverte ? La cybersécurité concerne toute l'entreprise, pas seulement l'équipe informatique.",
 [("Audit et sensibilisation", "<p>Nous aidons nos clients à protéger leur système d'information et de production contre les attaques internes et externes, et à sensibiliser leurs équipes. La sécurité devient un enjeu transversal, intégré à chaque étape de la conception d'un SI et de ses applications.</p>"),
  ("Expertise et conception", "<p>Nos experts certifiés accompagnent la conception et l'architecture de vos installations en intégrant votre métier, pour que la sécurité ne freine jamais le développement de l'entreprise.</p>"),
  ("Industrie 4.0 et IoT", "<p>Longtemps fermés, les réseaux industriels s'ouvrent à l'IP et à Internet. Nous vous aidons à rendre votre outil de production communicant sans compromettre sa sécurité, grâce à notre expérience des réseaux industriels.</p>")],
 "Maintenir votre niveau de sécurité", ["Mises à jour des systèmes", "Revue des règles et évolution de la politique de sécurité", "Anticipation des évolutions technologiques", "Tests d'intrusion", "Plan de gestion de crise en cas d'incident"])

service("communications-unifiees", "Communications unifiées", "uc",
 "Téléphonie d'entreprise et communications unifiées à Metz : SIP, IPBX, VoIP | Tribeca",
 "Téléphonie IP, trunk SIP, IPBX sur site, VoIP cloud ou hybride, visioconférence : des communications unifiées pour la mobilité et le télétravail.",
 "Mobilité, télétravail, visio, espaces collaboratifs : les usages ont changé. Nous vous aidons à choisir et déployer les bons outils de communication.",
 [("Un marché complexe, des choix clairs", "<p>Les technologies de communication restent difficiles à standardiser. Fort de sa connaissance du marché et des standards ouverts, Tribeca accompagne la numérisation de vos communications.</p>"),
  ("Sur site, cloud ou hybride", "<p>Nous vous conseillons la solution adaptée : IPBX sur site, VoIP dans le cloud ou approche hybride, en mettant l'accent sur la mobilité des outils, l'intégration à votre système d'information et la sécurité des échanges.</p>")],
 "Technologies maîtrisées", ["Trunk SIP", "IPBX sur site (on-premise)", "VoIP cloud", "Solutions hybrides", "Intégration au SI et sécurité des échanges"])

service("maintenance-supervision", "Maintenance et supervision", "sup",
 "Maintenance informatique et supervision d'infrastructure à Metz | Tribeca",
 "Supervision de votre infrastructure IT, maintenance et support : distinguer un bug d'une cyberattaque et réagir vite, avec un portail de suivi transparent.",
 "Les incidents se multiplient et les experts se font rares. La supervision protège vos investissements humains et financiers, à condition d'être pilotée par une équipe expérimentée.",
 [("Superviser pour anticiper", "<p>La supervision de l'infrastructure est indispensable pour résoudre les problèmes au plus vite. Mais un outil ne remplace pas un service technique capable de distinguer un bug d'une cyberattaque.</p>"),
  ("Un support sans opacité", "<p>Nous vous accompagnons dans votre projet de supervision et de maintenance, avec plusieurs points d'entrée pour le support. Votre portail client vous donne une visibilité en temps réel sur les incidents et les actions menées.</p><p><a class='btn sec' href='" + PORTAL + "' rel='noopener'>Accéder au portail client</a></p>")],
 "Ce que vous obtenez", ["Supervision continue de l'infrastructure", "Analyse et résolution des incidents", "Intervention sur site selon SLA", "Suivi des tickets en temps réel", "Rapports et recommandations"])

# ---------- CONTACT
opts = "".join(f'<option value="{s[0]}">{s[1]}</option>' for s in SERVICES)
contact = f'''<section class="hero sub"><div class="wrap"><div>
<nav class="crumbs" aria-label="Fil d'Ariane"><ol><li><a href="index.html">Accueil</a></li><li aria-current="page">Contact</li></ol></nav>
<h1>Parlons de votre projet</h1><p>Audit, devis, question technique : décrivez votre besoin, nous vous recontactons sous un jour ouvré. Client sous contrat ? Utilisez le portail pour vos demandes de support.</p>
<div class="ctas"><a class="btn sec" href="{PORTAL}" rel="noopener">Ouvrir un ticket de support</a></div></div></div></section>
<section class="band"><div class="wrap two">
<div><h2>Votre demande</h2>
<form id="form" novalidate>
<p class="hint">Les champs marqués d'un astérisque (*) sont obligatoires.</p>
<div class="row"><div><label for="nom">Nom et prénom *</label><input id="nom" name="nom" autocomplete="name" required></div>
<div><label for="societe">Société</label><input id="societe" name="societe" autocomplete="organization"></div></div>
<div class="row"><div><label for="email">E-mail professionnel *</label><input id="email" name="email" type="email" autocomplete="email" required></div>
<div><label for="tel">Téléphone</label><input id="tel" name="tel" type="tel" autocomplete="tel"></div></div>
<div><label for="sujet">Sujet *</label><select id="sujet" name="sujet" required><option value="">Choisissez un sujet</option><option value="audit">Demande d'audit</option>{opts}<option value="autre">Autre demande</option></select></div>
<div><label for="msg">Votre message *</label><textarea id="msg" name="msg" rows="6" required aria-describedby="msg-h"></textarea><p id="msg-h" class="hint">Contexte, nombre de sites ou d'utilisateurs, échéance souhaitée…</p></div>
<label class="check"><input type="checkbox" required> <span>J'accepte que mes données soient utilisées pour traiter ma demande, conformément à la <a href="mentions-legales.html">politique de confidentialité</a>. *</span></label>
<div><button class="btn pri" type="submit">Envoyer ma demande</button></div>
<div id="ok" class="ok" role="status" tabindex="-1" hidden>Merci, votre demande a bien été préparée. Dans cette maquette, rien n'est envoyé : le formulaire sera relié à la messagerie de Tribeca en production.</div>
</form></div>
<div class="info"><div class="card"><h2 style="font-size:22px">Nos coordonnées</h2><dl>
<div><dt>Téléphone</dt><dd><a href="tel:{TEL_INT}">{TEL}</a></dd></div>
<div><dt>E-mail</dt><dd><a href="mailto:{MAIL}">{MAIL}</a></dd></div>
<div><dt>Adresse</dt><dd>19, rue de Sarre, 57070 Metz</dd></div>
<div><dt>Horaires</dt><dd>Du lundi au vendredi, de 9 h à 17 h</dd></div>
</dl>
<p style="margin-top:20px"><a href="https://www.openstreetmap.org/search?query=19%20rue%20de%20Sarre%2057070%20Metz" rel="noopener">Voir l'itinéraire sur la carte</a></p></div></div>
</div></section>
<script>{{const s=new URLSearchParams(location.search).get('sujet');const el=document.getElementById('sujet');if(s&&[...el.options].some(o=>o.value===s))el.value=s;}}</script>'''
page("contact.html", "Contact et devis | Tribeca, intégrateur IT à Metz",
     "Contactez Tribeca à Metz pour un audit, un devis réseau, cybersécurité ou téléphonie : 09 70 77 00 30, contact@tribeca-it.fr, du lundi au vendredi 9 h-17 h.",
     contact, crumbs=[("index.html", "Accueil"), ("contact.html", "Contact")])

# ---------- MENTIONS
ml = '''<section class="band"><div class="wrap"><h1>Mentions légales et confidentialité</h1>
<p class="lead">Page à compléter avec les informations légales de Tribeca (raison sociale, forme juridique, capital, SIREN, n° de TVA, directeur de la publication, hébergeur).</p>
<h2>Éditeur du site</h2><p>Tribeca, 19, rue de Sarre, 57070 Metz. Téléphone : 09 70 77 00 30. E-mail : contact@tribeca-it.fr.</p>
<h2>Hébergement</h2><p>À préciser selon l'hébergeur retenu.</p>
<h2>Données personnelles</h2><p>Les données transmises via le formulaire de contact servent uniquement à traiter votre demande. Vous disposez d'un droit d'accès, de rectification et de suppression en écrivant à contact@tribeca-it.fr.</p>
<h2>Cookies</h2><p>Ce site est conçu pour ne déposer aucun cookie publicitaire. Une mesure d'audience respectueuse de la vie privée, exemptée de consentement, pourra être ajoutée.</p>
</div></section>'''
page("mentions-legales.html", "Mentions légales et confidentialité | Tribeca",
     "Mentions légales, politique de confidentialité et informations sur les cookies du site Tribeca.", ml,
     crumbs=[("index.html", "Accueil"), ("mentions-legales.html", "Mentions légales")])

# ---------- SEO files
pages = ["", "reseaux-it.html", "cybersecurite.html", "communications-unifiees.html", "maintenance-supervision.html", "contact.html", "mentions-legales.html"]
open(os.path.join(OUT, "sitemap.xml"), "w").write('<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n' + "".join(f"  <url><loc>{BASE}{p}</loc></url>\n" for p in pages) + "</urlset>\n")
open(os.path.join(OUT, "robots.txt"), "w").write(f"User-agent: *\nAllow: /\nSitemap: {BASE}sitemap.xml\n")
print("ok", os.listdir(OUT))
