# Progetto Community
![Schermata Home](home.png)
Applicazione web in **PHP** e **MySQL/MariaDB** con interfaccia realizzata tramite **Bootstrap 5.3.8** (via CDN) e ambiente containerizzato con **Docker**.

## Funzionalità principali
- Registrazione e autenticazione utenti con gestione sessioni e password cifrate (`password_hash` / `password_verify`)
- Visualizzazione della bacheca con tutti i post della community, categoria, autore, data e ora
- Creazione, modifica ed eliminazione dei propri post (protette da controllo sul proprietario)

## Struttura del progetto
- `index.php` — Home page con l'elenco dei post
- `login.php` / `registrazione.php` / `logout.php` — Gestione accesso e registrazione utenti
- `inserisci.php` / `modifica.php` / `elimina.php` — Operazioni CRUD sui post
- `Post.php` — Classe modello per la gestione di post e categorie
- `autenticazione.php` / `db.php` — Controllo sessione e connessione PDO al database
- `menu.php` — Navbar responsive condivisa
- `db.sql` — Dump del database con struttura delle tabelle e dati iniziali
- `Dockerfile` / `compose.yaml` — Configurazione dei container Docker
