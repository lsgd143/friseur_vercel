<?php require __DIR__ . '/../app/config.php'; ?>
    <!doctype html><html lang="de"><head>
      <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
      <title>Almaz 63 – Termine & Kundenportal</title>
      <link rel="stylesheet" href="/friseur/public/assets/css/index.css">
      <meta name="description" content="Friseur-Termine einfach online buchen. Kundenportal mit Freigabe durch den Friseur.">
    </head><body>
      <div class="topbar"><div class="nav">
        <div class="logo" aria-label="Almaz 63 Logo">
          <span class="logo-mark" aria-hidden="true">
            <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Diamond">
              <defs>
                <linearGradient id="g1" x1="0" y1="0" x2="1" y2="1">
                  <stop offset="0%" stop-color="#eaf7ff"/>
                  <stop offset="45%" stop-color="#b5e9ff"/>
                  <stop offset="80%" stop-color="#8fd9ff"/>
                  <stop offset="100%" stop-color="#ffffff"/>
                </linearGradient>
                <linearGradient id="g2" x1="1" y1="0" x2="0" y2="1">
                  <stop offset="0%" stop-color="#ffffff"/>
                  <stop offset="40%" stop-color="#a6e4ff"/>
                  <stop offset="80%" stop-color="#d8f7ff"/>
                  <stop offset="100%" stop-color="#8fd9ff"/>
                </linearGradient>
              </defs>
              <polygon points="10,35 30,15 70,15 90,35 50,35" fill="url(#g1)"/>
              <polygon points="10,35 50,95 90,35 50,35" fill="url(#g2)"/>
              <path d="M30,15 L50,35 L70,15 M10,35 L50,35 L90,35" stroke="rgba(255,255,255,.6)" stroke-width="1" fill="none"/>
              <path d="M20,35 L50,80 L80,35" stroke="rgba(255,255,255,.45)" stroke-width="1" fill="none"/>
            </svg>
            <i class="twinkle tw1" aria-hidden="true"></i>
            <i class="twinkle tw2" aria-hidden="true"></i>
            <i class="twinkle tw3" aria-hidden="true"></i>
          </span>
          <span class="logo-type">Almaz <strong>63</strong></span>
        </div>
        <ul class="nav-right">
          <?php if (!is_customer()): ?>
            <li><a class="btn ghost" href="/friseur/public/customer_login.php">Login</a></li>
            <li><a class="btn primary" href="/friseur/public/register.php">Registrieren</a></li>
          <?php else: ?>
            <li><a class="btn ghost" href="/friseur/public/customer.php">Meine Seite</a></li>
            <li><a class="btn primary" href="/friseur/public/customer_logout.php">Logout</a></li>
          <?php endif; ?>
        </ul>
      </div></div>
      <main>
        <section class="hero">
          <div class="hero-left">
            <h1>Fresh Cuts</h1>
            <p>Sieh freie Slots, buche mit einem Klick. Dein Friseur bestätigt – klar und transparent.</p>
            <div class="cta">
              <a class="btn primary" href="/friseur/public/index_calendar.php">Kalender ansehen</a>
              <?php if (!is_customer()): ?><a class="btn ghost" href="/friseur/public/register.php">Kostenlos registrieren</a>
              <?php else: ?><a class="btn ghost" href="/friseur/public/customer.php">Zum Kundenportal</a><?php endif; ?>
            </div>
            <ul class="features"></ul>
          </div>
          <div class="hero-right" aria-hidden="true">
            <div class="barber-wrapper"><div class="barber-glass"></div><div class="barber-pole"></div><div class="barber-reflection"></div></div>
          </div>
        </section>
      </main>
      <footer class="foot"><div>© <?php echo date('Y'); ?> Almaz 63. <a href="/friseur/public/login.php">Admin</a></div></footer>
      <script src="/friseur/public/assets/js/main.js"></script>
    </body></html>
