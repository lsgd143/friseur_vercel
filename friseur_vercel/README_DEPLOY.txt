Anleitung: Deployment auf InfinityFree

1) Laden Sie *alle Dateien in diesem Ordner* direkt in den Ordner /htdocs/ Ihres InfinityFree Accounts hoch.
   - Es gibt KEIN separates /public Verzeichnis mehr; die Startdatei liegt im Webroot.
   - Stellen Sie sicher, dass eine Datei 'index.php' oder 'index.html' im /htdocs/ liegt.

2) Datenbank konfigurieren (falls benötigt):
   - Tragen Sie Ihre DB-Zugangsdaten in die Konfigurationsdatei ein (z.B. '.env', 'config.php' oder 'db_config.php').
   - InfinityFree stellt die MySQL-Zugangsdaten im Control Panel bereit.
   - Outgoing SMTP ist auf Free-Accounts gesperrt. Nutzen Sie ggf. einen externen SMTP Dienst (z.B. Gmail/SendGrid).

3) .htaccess Hinweise:
   - Problematische Direktiven (php_value, Options, AddHandler etc.) wurden entfernt.
   - Rewrite-Regeln wurden auf das Root-Verzeichnis angepasst.

4) Prüfen nach dem Upload:
   - Rufen Sie Ihre Domain auf. Wenn Assets (Bilder/CSS/JS) fehlen, drücken Sie STRG+F5 (Cache leeren).
   - Falls Pfade hart auf '/public/' verweisen, passen Sie diese im Code an (bereits weitgehend automatisiert).

Viel Erfolg!