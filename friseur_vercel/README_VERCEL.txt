Vercel Deployment (PHP Runtime)

1) Voraussetzungen
   - Vercel CLI installieren:  npm i -g vercel
   - Account/Projekt anlegen:  vercel login

2) Deploy
   - Dieses Verzeichnis deployen:  vercel --prod

3) Was wurde angepasst
   - Alle PHP-Dateien liegen jetzt in /api (Serverless Functions).
   - Routen leiten alle Requests an /api/index.php, Assets bleiben unter /assets.
   - Form-Actions & PHP-Links zeigen auf /api/*.php.
   - Datenbank-Zugangsdaten über Umgebungsvariablen in Vercel setzen.

4) Datenbank (PlanetScale oder anderes MySQL)
   - In Vercel Project Settings -> Environment Variables anlegen:
        DB_HOST, DB_USER, DB_PASS, DB_NAME
   - In api/config.php bzw. app/config.php diese Variablen via getenv() lesen.

5) Wichtige Hinweise
   - Keine persistenten Schreibzugriffe auf das Dateisystem (Serverless).
   - PHP-Sessions nur mit externem Store (z. B. DB/Redis/Upstash) verwenden.

Viel Erfolg!
