# 📧 Newsletter Management System

Application Laravel complète de gestion de newsletter, production-ready.

**Stack :** Laravel 12 · PHP 8.3+ · MySQL · Blade · Tailwind CSS 3 · Alpine.js · Laravel Queues

---

## ✨ Fonctionnalités

- 🌐 **Page d'inscription publique** — formulaire élégant avec validation JS + backend, protection anti-doublon
- 🔐 **Dashboard Admin** — protégé par Laravel Breeze (auth complète avec dark mode)
- 👥 **Gestion des abonnés** — tableau paginé, recherche live, export CSV, suppression avec confirmation
- 📨 **Envoi de newsletter** — éditeur riche HTML, mise en queue via `SendNewsletterJob`
- ⚡ **Performance** — `chunk(100)` + `Mail::queue()` → supporte 10 000+ abonnés sans timeout
- 🔒 **Sécurité** — CSRF, mass assignment protection, rate limiting, validation RFC+DNS, token de désabonnement
- 🌙 **Dark mode** — toggle persistant via Alpine.js + localStorage

---

## 🚀 Installation pas-à-pas

### 1. Prérequis

- PHP 8.3+
- Composer 2.x
- Node.js 20+ / npm
- MySQL 8+ (ou MariaDB 10.6+)

### 2. Cloner / télécharger le projet

```bash
git clone <repo-url> newsletter-app
cd newsletter-app
```

### 3. Installer les dépendances PHP

```bash
composer install
```

### 4. Configurer l'environnement

```bash
cp .env.example .env
php artisan key:generate
```

Éditer `.env` et configurer :

```dotenv
APP_NAME="Newsletter App"
APP_URL=http://localhost:8000

# Base de données MySQL
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=newsletter_db
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe

# Queue (database pour démarrer, redis en production)
QUEUE_CONNECTION=database

# Mail — Mailtrap (développement)
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=votre_username_mailtrap
MAIL_PASSWORD=votre_password_mailtrap
MAIL_FROM_ADDRESS="noreply@newsletter-app.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### 5. Créer la base de données

```sql
CREATE DATABASE newsletter_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Lancer les migrations

```bash
php artisan migrate
```

### 7. Installer les dépendances front-end et builder

```bash
npm install
npm run build
```

### 8. Créer le premier utilisateur admin

```bash
php artisan tinker
```

```php
\App\Models\User::create([
    'name'     => 'Admin',
    'email'    => 'admin@example.com',
    'password' => bcrypt('password'),
    'email_verified_at' => now(),
]);
```

### 9. Démarrer le serveur de développement

```bash
php artisan serve
```

Ouvrir : **http://localhost:8000**

---

## 🔄 Lancer le worker de queue

⚠️ **Obligatoire pour l'envoi des newsletters.** Sans le worker, les jobs restent en attente.

```bash
# Développement
php artisan queue:work --queue=newsletters,emails,default --tries=3

# Avec timeout et memory limit
php artisan queue:work --queue=newsletters,emails,default --timeout=600 --memory=512 --tries=3
```

### Configuration Supervisor (production)

Créer `/etc/supervisor/conf.d/newsletter-worker.conf` :

```ini
[program:newsletter-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/html/artisan queue:work --queue=newsletters,emails,default --sleep=3 --tries=3 --timeout=600 --memory=512
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/html/storage/logs/worker.log
stopwaitsecs=650
```

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start newsletter-worker:*
```

---

## 📬 Configuration Mail

### Mailtrap (développement - gratuit)

1. Créer un compte sur [mailtrap.io](https://mailtrap.io)
2. Copier les credentials SMTP dans `.env`

### Brevo / Sendinblue (production - gratuit jusqu'à 300/jour)

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp-relay.brevo.com
MAIL_PORT=587
MAIL_USERNAME=votre@email.com
MAIL_PASSWORD=votre_clef_api_brevo
```

### Amazon SES (production haute volumétrie)

```dotenv
MAIL_MAILER=ses
AWS_ACCESS_KEY_ID=...
AWS_SECRET_ACCESS_KEY=...
AWS_DEFAULT_REGION=eu-west-1
```

---

## 🛠 Commandes utiles

```bash
# Migrations
php artisan migrate                    # Lancer les migrations
php artisan migrate:fresh --seed       # Reset complet + seed

# Queue
php artisan queue:work                 # Démarrer le worker
php artisan queue:listen               # Mode debug (relance à chaque job)
php artisan queue:failed               # Voir les jobs échoués
php artisan queue:retry all            # Relancer tous les jobs échoués
php artisan queue:flush                # Supprimer les jobs échoués

# Newsletter stats
php artisan newsletter:stats           # Statistiques
php artisan newsletter:cleanup         # Nettoyer abonnés inactifs (90j)
php artisan newsletter:cleanup --days=30  # Nettoyer (30j)

# Cache / Optimisation
php artisan optimize                   # Cache config + routes + views
php artisan optimize:clear             # Vider tous les caches

# Scheduler (cron)
php artisan schedule:run               # Lancer le scheduler manuellement
# En production, ajouter au crontab :
# * * * * * cd /var/www/html && php artisan schedule:run >> /dev/null 2>&1
```

---

## 📁 Structure du projet

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── SubscriberController.php          # Page publique
│   │   └── Admin/
│   │       ├── SubscriberController.php      # Admin - abonnés
│   │       └── NewsletterController.php      # Admin - newsletters
│   └── Requests/
│       ├── StoreSubscriberRequest.php        # Validation inscription
│       └── StoreNewsletterRequest.php        # Validation newsletter
├── Jobs/
│   └── SendNewsletterJob.php                 # Job d'envoi (queued)
├── Mail/
│   └── NewsletterMail.php                    # Mailable
├── Models/
│   ├── Subscriber.php
│   └── Newsletter.php
database/
├── migrations/
│   ├── ..._create_subscribers_table.php
│   └── ..._create_newsletters_table.php
resources/views/
├── welcome.blade.php                         # Page publique
├── layouts/admin.blade.php                   # Layout admin
├── admin/
│   ├── subscribers/index.blade.php
│   └── newsletters/{index,create,show}.blade.php
└── emails/
    ├── newsletter.blade.php                  # HTML email
    └── newsletter-text.blade.php             # Text email
routes/
├── web.php
└── console.php
```

---

## 🔒 Sécurité

- ✅ Protection CSRF sur tous les formulaires POST/DELETE
- ✅ Rate limiting : `throttle:6,1` sur l'inscription publique
- ✅ Validation email `rfc,dns` (vérifie l'existence du domaine MX)
- ✅ Contrainte `UNIQUE` sur `subscribers.email` (DB + validation)
- ✅ Mass assignment : seuls les champs `$fillable` sont autorisés
- ✅ Token d'unsubscribe aléatoire 64 chars via `Str::random(64)`
- ✅ Admin protégé par `auth` + `verified` middleware (Breeze)
- ✅ Route Model Binding + `firstOrFail()` pour éviter les 500

---

## 📊 Performance

| Scénario | Mécanisme |
|----------|-----------|
| 10 000+ abonnés | `chunk(100)` pour éviter l'OOM |
| Pas de timeout | Jobs séparés + `Mail::queue()` |
| Workers multiples | Supervisor avec `numprocs=2` |
| Indexes DB | `email`, `is_active`, `created_at`, `status` |

---

## 🧪 Tests (optionnel)

```bash
php artisan test
```

---

*Développé avec ❤️ — Laravel 12 · PHP 8.3 · Tailwind CSS 3 · Alpine.js*
