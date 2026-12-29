<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rapide Service - Colis entre le Bénin et la RD Congo</title>
    <link rel="icon" href="/Authentification/img/Rapide service.jpg">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --nuit: #0f1b33; --rouge: #c8102e; --brume: #f2f4f8; --gris: #56607a; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { font: 16px/1.65 Manrope, "Segoe UI", Arial, sans-serif; color: var(--nuit); background: #fff; }
        a { color: inherit; text-decoration: none; }
        .zone { width: min(1120px, 100% - 40px); margin: auto; }
        .barre { position: sticky; top: 0; z-index: 10; background: #fff; box-shadow: 0 1px 0 #e2e5ec; }
        .barre .zone { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 0; }
        .barre img { width: 150px; height: 60px; object-fit: contain; }
        nav { display: flex; flex-wrap: wrap; gap: 24px; font-weight: 700; font-size: 15px; }
        nav a:hover { color: var(--rouge); }
        .hero { color: #fff; padding: 96px 0 64px; background: linear-gradient(90deg, rgba(15,27,51,.95), rgba(15,27,51,.55)), url("/Acceuil/img/Colis image.jpeg") center / cover, var(--nuit); }
        h1 { font-size: clamp(36px, 6vw, 62px); line-height: 1.08; font-weight: 800; max-width: 13ch; }
        .hero p { max-width: 54ch; margin: 20px 0 30px; }
        .btn { display: inline-block; padding: 14px 28px; border-radius: 6px; font-weight: 700; background: var(--rouge); color: #fff; margin: 0 10px 10px 0; }
        .btn.clair { background: transparent; border: 1px solid currentColor; }
        .trajet { display: flex; align-items: center; gap: 16px; margin-top: 56px; font-weight: 800; }
        .trajet i { flex: 1; border-top: 3px dashed #fff; position: relative; opacity: .7; }
        .trajet i::before, .trajet i::after { content: ""; position: absolute; top: -8px; width: 13px; height: 13px; border-radius: 50%; background: var(--rouge); }
        .trajet i::before { left: 0; }
        .trajet i::after { right: 0; }
        section { padding: 80px 0; scroll-margin-top: 80px; }
        h2 { font-size: clamp(28px, 4vw, 40px); line-height: 1.2; margin-bottom: 20px; }
        .services { display: grid; grid-template-columns: repeat(3, 1fr); gap: 32px; }
        .services div { border-top: 4px solid var(--rouge); padding-top: 16px; }
        .services p, .apropos p { color: var(--gris); }
        .apropos { background: var(--brume); }
        .apropos .zone, .contacts { display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: center; }
        .apropos img { width: 100%; height: 440px; object-fit: cover; border-radius: 10px; }
        .apropos p { margin-bottom: 14px; }
        footer { background: var(--nuit); color: #fff; padding: 56px 0 24px; scroll-margin-top: 80px; }
        footer .contacts { align-items: start; }
        footer h3 { margin-bottom: 8px; }
        .droits { margin-top: 40px; padding-top: 18px; border-top: 1px solid #ffffff33; font-size: 14px; }

        @media (max-width: 760px) {
            .barre { position: static; }
            .services, .apropos .zone, .contacts { grid-template-columns: 1fr; }
            .hero, section { padding: 56px 0; }
            .apropos img { height: 260px; }
        }
    </style>
</head>
<body>

<header class="barre">
    <div class="zone">
        <a href="#accueil"><img src="/Authentification/img/Rapide service.jpg" alt="Rapide Service"></a>
        <nav>
            <a href="#accueil">Accueil</a>
            <a href="#apropos">À propos</a>
            <a href="#services">Services</a>
            <a href="#contact">Contact</a>
        </nav>
    </div>
</header>

<main>
    <div class="hero" id="accueil">
        <div class="zone">
            <h1>Expédiez vos colis facilement</h1>
            <p>Grâce à notre système de suivi en temps réel et à nos partenaires de confiance, vos colis arrivent rapidement à destination. Rapide Service vous simplifie la vie.</p>
            <a href="/dashboard" class="btn">Tableau de bord</a>
            <a href="#contact" class="btn clair">Nous contacter</a>
            <div class="trajet"><span>Cotonou</span><i></i><span>Kinshasa</span></div>
        </div>
    </div>

    <section id="services">
        <div class="zone">
            <h2>Nos services</h2>
            <div class="services">
                <div><h3>Envoyer</h3><p>Confiez vos colis à notre réseau d’agences partenaires, au Bénin comme en RD Congo.</p></div>
                <div><h3>Suivre</h3><p>Suivez l’avancement de votre colis, à tout moment.</p></div>
                <div><h3>Recevoir</h3><p>Le destinataire retire son colis auprès de l’agence de réception.</p></div>
            </div>
        </div>
    </section>

    <section class="apropos" id="apropos">
        <div class="zone">
            <img src="/Acceuil/img/transport-colis.jpg" alt="Transport de colis">
            <div>
                <h2>À propos</h2>
                <p>Rapide Service est une plateforme web dédiée à la gestion des <strong>colis</strong> de manière simple, rapide et sécurisée. Elle permet d’envoyer, de suivre et de recevoir des colis entre le Bénin et la RD Congo.</p>
                <p>Son interface conviviale offre une expérience fluide aux particuliers comme aux professionnels, avec l’appui d’un réseau d’agences partenaires.</p>
                <p>Notre mission est de rendre les services d’expédition accessibles à tous, en particulier là où les solutions traditionnelles sont limitées.</p>
            </div>
        </div>
    </section>
</main>

<footer id="contact">
    <div class="zone">
        <h2>Contactez-nous</h2>
        <div class="contacts">
            <div>
                <h3>Cotonou</h3>
                <p>Sikécodji, von Clinique Cooperative<br>
                <a href="tel:+2290196964338">+229 01 96 96 43 38</a></p>
            </div>
            <div>
                <h3>Kinshasa</h3>
                <p>33 Av. Force Publique, Direction Gambela<br>
                <a href="tel:+243893303099">+243 893 303 099</a></p>
            </div>
        </div>
        <p class="droits"><a href="mailto:RapideService@gmail.com">RapideService@gmail.com</a><br>© 2026 Rapide Service. Tous droits réservés.</p>
    </div>
</footer>

</body>
</html>
