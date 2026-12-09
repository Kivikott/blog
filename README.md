# Blog

Laravel 13 blogi rakendus: postitused piltide, siltide ja kategooriatega, kommentaarid, laigid, jälgimine (feed) ning kasutajakonto (Breeze). Kujundus on tehtud Tailwind CSS 4 ja daisyUI 5-ga. Andmebaas on SQLite.

## Nõuded

| Tööriist | Versioon |
|---|---|
| PHP | 8.3 või uuem (koos laiendustega `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `fileinfo`, `curl`, `zip`) |
| Composer | 2.x |
| Bun (või Node.js + npm) | Bun 1.x / Node 20+ |
| Git | ükskõik milline uuem versioon |
| Koodiredaktor | nt VS Code |

## 1. Tööriistade paigaldamine

### Windows

Ava PowerShell ja paigalda tööriistad wingetiga:

```powershell
winget install Microsoft.VisualStudioCode Git.Git PHP.PHP.8.4
```

Bun (https://bun.sh):

```powershell
powershell -c "irm bun.sh/install.ps1 | iex"
```

Composer: laadi alla ja käivita paigaldaja https://getcomposer.org/Composer-Setup.exe. Paigaldaja leiab PHP üles ja lisab `composer` käsu PATH-i.

Pärast paigaldamist **sulge terminal ja ava uuesti**, et uued käsud oleksid kättesaadavad.

### macOS

```bash
brew install php composer git
curl -fsSL https://bun.sh/install | bash
```

### PHP laiendused (php.ini)

Leia, kus on `php.ini`:

```bash
php --ini
```

Kui faili pole (Windowsis tihti nii), kopeeri PHP kaustas `php.ini-development` failiks `php.ini`. Ava `php.ini` ja eemalda semikoolon (`;`) nende ridade eest:

```ini
extension=curl
extension=fileinfo
extension=mbstring
extension=openssl
extension=pdo_sqlite
extension=sqlite3
extension=zip
```

Kontrolli, et laiendused on sees:

```bash
php -m
```

## 2. Projekti allalaadimine

```bash
git clone https://github.com/Kivikott/blog.git
cd blog
```

## 3. Sõltuvuste paigaldamine

```bash
composer install
bun install
```

(npm-iga: `npm install`)

## 4. Keskkonna seadistamine

Loo `.env` fail näidisfailist:

```bash
cp .env.example .env
```

(Windows PowerShellis: `copy .env.example .env`)

Genereeri rakenduse võti:

```bash
php artisan key:generate
```

Vaikimisi kasutatakse SQLite andmebaasi (`DB_CONNECTION=sqlite`) ja kirjad kirjutatakse logifaili (`MAIL_MAILER=log`, vaata `storage/logs/laravel.log`). Parooli taastamise ja e-posti kinnitamise lingid leiad sealt.

## 5. Andmebaas

```bash
php artisan migrate
```

Kui küsitakse, kas luua `database/database.sqlite` fail, vasta **yes**.

Testandmed (kasutajad, postitused, sildid, kommentaarid jne):

```bash
php artisan db:seed
```

Andmebaasi nullist uuesti loomiseks koos testandmetega:

```bash
php artisan migrate:fresh --seed
```

## 6. Failide üleslaadimine

Postituste pildid salvestatakse `storage/app/public` kausta. Et need oleksid veebis nähtavad, loo link:

```bash
php artisan storage:link
```

## 7. Rakenduse käivitamine

```bash
composer run dev
```

See käivitab korraga Laraveli serveri, Vite'i (CSS/JS) ja järjekorra töötaja. Ava brauseris http://localhost:8000.

Kui tahad ainult CSS-i/JS-i üks kord kokku ehitada (ilma Vite'i dev serverita):

```bash
bun run build
```

## Testid

```bash
php artisan test
```

## Lehed

| Aadress | Mis seal on |
|---|---|
| `/` | Kõik postitused |
| `/post/{id}` | Üks postitus koos kommentaaridega, sisselogitud kasutaja saab kommenteerida |
| `/user/{id}` | Ühe kasutaja postitused |
| `/feed` | Jälgitavate kasutajate postitused |
| `/buttons` | Nuppude näited |
| `/admin/posts` | Postituste haldus |
| `/admin/tags` | Siltide haldus |
| `/profile` | Profiili muutmine |
| `/dashboard` | Töölaud |

## Levinud probleemid

- **`could not find driver`**: `pdo_sqlite` laiendus pole `php.ini`-s sisse lülitatud.
- **`Unable to locate file in Vite manifest`**: käivita `composer run dev` või `bun run build`.
- **`No application encryption key has been specified`**: käivita `php artisan key:generate`.
- **Pildid ei paista**: käivita `php artisan storage:link`.
- **`composer` või `bun` käsku ei leita**: ava terminal pärast paigaldamist uuesti.
