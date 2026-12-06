
# Laravel – Upravljanje projektima

Laravel aplikacija izrađena za LV3 i LV4 iz Naprednog web programiranja.

## Funkcionalnosti
- Registracija, prijava i odjava korisnika
- Kreiranje, uređivanje i brisanje projekata
- Dodavanje registriranih korisnika u projektni tim
- Pregled vlastitih projekata i projekata na kojima je korisnik član
- Voditelj može uređivati sve podatke projekta
- Član može uređivati samo obavljene poslove

## Korišteno
Laravel 12, PHP, Laravel Breeze, SQLite, Eloquent ORM i Blade.

## Testiranje
Testirana registracija dva korisnika, kreiranje projekta,
dodavanje člana te uređivanje podataka prema korisničkim ovlastima.

Provjereno je i da član ne može pristupiti uređivanju cijelog
projekta (403 Forbidden).
