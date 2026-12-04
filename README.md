# CSFloat Tracker

CSFloat Tracker ir Laravel tīmekļa lietotne CS2 skinu pārdošanas vēstures uzskaitei. Tā ļauj pievienot sekotos skinus, importēt to pārdošanas datus no CSFloat API un apskatīt statistiku, grafikus un darījumu vēsturi.

## Kas tas ir

- Sekoto skinu saraksts ar min/max float, fāzi, statusu, iecienītākajiem un piezīmēm.
- Pārdošanas datu imports no CSFloat API vienam skinam vai visiem iespējotajiem skiniem uzreiz.
- Pārdošanas vēsture ar filtriem pēc skina, fāzes, float, cenas un datuma.
- Kārtošana pēc cenas, float un paint seed.
- Katram skinam atsevišķa statistika un cenu/float grafiks.
- Kopējā Analytics lapa ar izvēlēta skina statistiku un grafiku.
- API pieprasījumu uzskaite un CSFloat kļūdu apstrāde, tostarp rate limit.
- Gaišs/tumšs dizains un vairākas krāsu shēmas.

Lietotne paredzēta vienam lietotājam un lokālai lietošanai. Autentifikācija nav iekļauta.

## Tehnoloģijas

- PHP 8.3+
- Laravel 13
- SQLite
- Blade
- Tailwind CSS (CDN)
- Chart.js

## Prasības

- PHP 8.3 vai jaunāks ar `pdo_sqlite` paplašinājumu
- Composer 2
- SQLite

Node.js un npm nav obligāti, jo lietotnes saskarne izmanto Tailwind CSS no CDN.

## Uzstādīšana

### 1. Atkarības

```powershell
composer install
```

### 2. Vides fails

Windows PowerShell:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Linux/macOS:

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Datubāze

Izveido SQLite failu, ja tā vēl nav, un palaid migrācijas:

```powershell
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate
```

### 4. CSFloat API atslēga

Atver `.env` un ieraksti savu API atslēgu:

```dotenv
CSFLOAT_API_KEY=your_api_key_here
```

Atslēgu var iegūt savā CSFloat konta API iestatījumos. Bez tās lietotne ielādēsies, bet importi atgriezīs autentifikācijas kļūdu.

### 5. Palaist lietotni

```powershell
php artisan serve
```

Atver pārlūkā:

```text
http://localhost:8000
```

## Kā lietot

1. Sadaļā **Tracked Skins** pievieno skina precīzu `market_hash_name`, piemēram, `AK-47 | Redline (Field-Tested)`.
2. Dashboard lapā spied **Import All Sales**, lai importētu visus iespējotos skinus, vai izmanto importa pogu konkrētam skinam.
3. Sadaļā **Sales History** filtrē un kārto pārdošanas datus.
4. Skina lapā apskati statistiku, grafikus un konkrētā skina pārdošanas vēsturi.
5. Sadaļā **Analytics** apskati izvēlētā skina kopējo statistiku un grafiku.

## Testi

```powershell
php artisan test
```

Testi izmanto atmiņā esošu SQLite datubāzi un neveic reālus CSFloat API pieprasījumus.

## API pārbaude

Ja nepieciešams pārbaudīt API atslēgu un savienojumu:

```powershell
php artisan csfloat:test
```

Šī komanda veic reālu CSFloat API pieprasījumu un patērē API limitu.

## Piezīmes

- `.env` un `database/database.sqlite` netiek pievienoti Git repozitorijam.
- **Import All Sales** veic vienu API pieprasījumu par katru iespējoto skinu.
- CSFloat API limiti tiek ievēroti: pie rate limit importa darbība tiek pārtraukta un lietotājam parādīts gaidīšanas laiks.
