<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Houston International Sports Academy - Developing Tomorrow's Champions through football.">
    <title>HISA | Houston International Sports Academy</title>

    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        html { scroll-behavior:smooth; }
        body {
            font-family:Arial, Helvetica, sans-serif;
            background:#090909;
            color:#fff;
            line-height:1.6;
        }
        :root { --gold:#d4af37; --black:#090909; }
        a { text-decoration:none; color:inherit; }
        .topbar {
            background:#d4af37;
            color:#080808;
            text-align:center;
            padding:9px;
            font-size:12px;
            font-weight:bold;
            letter-spacing:1px;
        }
        header {
            min-height:78px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:15px 6%;
            border-bottom:1px solid #292929;
            background:#101010;
            position:sticky;
            top:0;
            z-index:10;
        }
        .logo { font-size:21px; font-weight:900; color:var(--gold); }
        .logo span { color:white; }
        nav { display:flex; gap:22px; align-items:center; }
        nav a { font-size:13px; color:#ddd; }
        nav a:hover { color:var(--gold); }
        .nav-button {
            background:var(--gold);
            color:#090909;
            padding:11px 17px;
            font-weight:bold;
            border-radius:3px;
        }
        .hero {
            min-height:590px;
            padding:100px 8%;
            display:flex;
            align-items:center;
            background:
              linear-gradient(90deg,rgba(0,0,0,.96),rgba(0,0,0,.68),rgba(0,0,0,.4)),
              url('https://images.unsplash.com/photo-1522778119026-d647f0596c20?auto=format&fit=crop&w=1800&q=85') center/cover;
        }
        .hero-content { max-width:720px; }
        .eyebrow {
            color:var(--gold);
            font-weight:bold;
            letter-spacing:3px;
            font-size:13px;
            margin-bottom:20px;
        }
        h1 { font-size:clamp(38px,7vw,70px); line-height:1.08; margin-bottom:22px; }
        h1 span { color:var(--gold); }
        .hero p { color:#ddd; font-size:18px; max-width:580px; margin-bottom:30px; }
        .btn {
            display:inline-block;
            padding:14px 24px;
            margin:5px 8px 5px 0;
            border:1px solid var(--gold);
            font-weight:bold;
            border-radius:3px;
        }
        .btn.gold { background:var(--gold); color:#080808; }
        .btn:hover { opacity:.8; }
        section { padding:75px 8%; }
        .section-title { text-align:center; margin-bottom:42px; }
        .section-title small { color:var(--gold); letter-spacing:3px; font-weight:bold; }
        .section-title h2 { font-size:34px; margin:10px 0; }
        .section-title p { color:#aaa; }
        .about-grid {
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:45px;
            align-items:center;
        }
        .about-grid h2 { font-size:35px; margin-bottom:18px; }
        .about-grid p { color:#bbb; margin-bottom:15px; }
        .about-mark {
            min-height:280px;
            background:linear-gradient(135deg,#302609,#111);
            border:1px solid #66521d;
            display:flex;
            align-items:center;
            justify-content:center;
            text-align:center;
            padding:30px;
        }
        .about-mark strong { font-size:65px; color:var(--gold); display:block; }
        .about-mark span { letter-spacing:3px; }
        .programs { background:#111; }
        .cards {
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:22px;
        }
        .card {
            background:#191919;
            border:1px solid #303030;
            padding:27px;
            border-radius:5px;
        }
        .card .number { color:var(--gold); font-size:28px; font-weight:bold; }
        .card h3 { margin:12px 0; font-size:21px; }
        .card p { color:#aaa; font-size:14px; }
        .highlight {
            text-align:center;
            background:linear-gradient(120deg,#211b0c,#111);
            border-top:1px solid #57451b;
            border-bottom:1px solid #57451b;
        }
        .highlight h2 { font-size:34px; margin-bottom:15px; }
        .highlight p { color:#ccc; max-width:650px; margin:0 auto 25px; }
        .info-grid {
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:20px;
        }
        .info-box {
            background:#151515;
            border:1px solid #292929;
            padding:25px;
        }
        .info-box h3 { color:var(--gold); margin-bottom:10px; }
        .info-box p { color:#aaa; font-size:14px; }
        footer {
            background:#050505;
            padding:40px 8%;
            border-top:1px solid #292929;
            text-align:center;
        }
        footer strong { color:var(--gold); font-size:21px; }
        footer p { color:#888; font-size:13px; margin-top:12px; }
        .footer-links { margin:20px 0; }
        .footer-links a { color:#ccc; margin:8px; font-size:13px; }
        @media(max-width:750px) {
            header { flex-wrap:wrap; gap:14px; }
            nav { width:100%; gap:15px; overflow-x:auto; padding:5px 0; }
            nav a { white-space:nowrap; }
            .hero { min-height:540px; padding:75px 7%; }
            .about-grid,.cards,.info-grid { grid-template-columns:1fr; }
            section { padding:55px 7%; }
            .section-title h2 { font-size:28px; }
        }
    </style>
</head>
<body>

<div class="topbar">
    HOUSTON, TEXAS, USA &nbsp; | &nbsp; BUILDING THE NEXT GENERATION
</div>

<header>
    <a href="#" class="logo">HISA<span>.</span></a>
    <nav>
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#programs">Programmes</a>
        <a href="#admissions">Admissions</a>
        <a href="#contact">Contact</a>
        <a href="#investors" class="nav-button">Partner With Us</a>
    </nav>
</header>

<main>
    <div class="hero" id="home">
        <div class="hero-content">
            <div class="eyebrow">HOUSTON INTERNATIONAL SPORTS ACADEMY</div>
            <h1>DEVELOPING<br>TOMORROW'S <span>CHAMPIONS.</span></h1>
            <p>
                Inspiring young football talent through professional
                development, discipline, education and opportunity.
                Our vision is to help the next generation reach its potential.
            </p>
            <a href="#programs" class="btn gold">EXPLORE PROGRAMMES</a>
            <a href="#about" class="btn">DISCOVER HISA</a>
        </div>
    </div>

    <section id="about">
        <div class="about-grid">
            <div>
                <div class="eyebrow">WELCOME TO HISA</div>
                <h2>More Than Football.<br>A Future of Possibilities.</h2>
                <p>
                    Houston International Sports Academy (HISA) is a proposed
                    youth football development academy based in Houston, Texas.
                </p>
                <p>
                    Our vision is to create an environment where young players
                    can develop football skills, confidence, teamwork,
                    discipline and leadership.
                </p>
                <p>
                    We aim to welcome local and international talent as the
                    academy grows.
                </p>
                <a href="#contact" class="btn gold">GET IN TOUCH</a>
            </div>
            <div class="about-mark">
                <div>
                    <strong>HISA</strong>
                    <span>EXCELLENCE • DISCIPLINE • OPPORTUNITY</span>
                </div>
            </div>
        </div>
    </section>

    <section class="programs" id="programs">
        <div class="section-title">
            <small>OUR FOOTBALL PATHWAY</small>
            <h2>Football Development Programmes</h2>
            <p>Our planned age groups and development pathway.</p>
        </div>
        <div class="cards">
            <div class="card">
                <div class="number">01</div>
                <h3>Foundation</h3>
                <p>For ages 5–8. Building coordination, confidence,
                enjoyment and basic football skills.</p>
            </div>
            <div class="card">
                <div class="number">02</div>
                <h3>Development</h3>
                <p>For ages 9–13. Improving technical ability,
                teamwork, game awareness and discipline.</p>
            </div>
            <div class="card">
                <div class="number">03</div>
                <h3>Advanced Training</h3>
                <p>For ages 14–19. A planned pathway focused on
                performance, tactical understanding and progression.</p>
            </div>
        </div>
    </section>

    <section id="admissions">
        <div class="section-title">
            <small>JOIN OUR VISION</small>
            <h2>Admissions & Opportunities</h2>
            <p>We are preparing for the launch of our academy.</p>
        </div>
        <div class="info-grid">
            <div class="info-box">
                <h3>Player Admissions</h3>
                <p>Information for families interested in future
                football training opportunities.</p>
            </div>
            <div class="info-box">
                <h3>Scholarship Vision</h3>
                <p>We aim to explore opportunities that can help
                talented young players access development.</p>
            </div>
            <div class="info-box">
                <h3>International Players</h3>
                <p>Our long-term vision includes opportunities
                for players from different countries.</p>
            </div>
        </div>
    </section>

    <section class="highlight" id="investors">
        <div class="eyebrow">BUILD THE FUTURE WITH US</div>
        <h2>Become a HISA Founding Partner</h2>
        <p>
            We are seeking conversations with potential investors,
            sponsors and strategic partners who believe in youth
            football development and the power of sport.
        </p>
        <a href="#contact" class="btn gold">PARTNER WITH HISA</a>
    </section>

    <section id="contact">
        <div class="section-title">
            <small>CONNECT WITH US</small>
            <h2>Contact HISA</h2>
            <p>Interested in our vision? We would like to hear from you.</p>
        </div>
        <div class="info-grid">
            <div class="info-box">
                <h3>Location</h3>
                <p>Houston, Texas, United States</p>
            </div>
            <div class="info-box">
                <h3>General Enquiries</h3>
                <p>Contact details will be published here soon.</p>
            </div>
            <div class="info-box">
                <h3>Partnerships</h3>
                <p>We welcome discussions with potential sponsors
                and investors.</p>
            </div>
        </div>
    </section>
</main>

<footer>
    <strong>HOUSTON INTERNATIONAL SPORTS ACADEMY</strong>
    <div class="footer-links">
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#programs">Programmes</a>
        <a href="#contact">Contact</a>
    </div>
    <p>Developing Tomorrow's Champions.</p>
    <p>© {{ date('Y') }} HISA. All rights reserved.</p>
    <p>Academy launch and programmes are under development.</p>
</footer>

</body>
</html>
