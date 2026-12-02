
# LV2 – Napredno web programiranje

U drugoj laboratorijskoj vježbi riješena su sva tri zadatka koristeći PHP, MySQL, OpenSSL i XML.

## Zadatak 1 – Backup baze
Napravio sam skriptu koja se spaja na MySQL bazu `radovi_lv1`, dohvaća podatke i sprema ih u TXT datoteku kao SQL INSERT naredbe.

Nakon toga se TXT datoteka komprimira u ZIP.

- PDO – povezivanje s bazom
- INSERT INTO – zapis podataka
- ZipArchive – izrada ZIP datoteke

Testirano: uspješno napravljeni i preuzeti TXT i ZIP.

## Zadatak 2 – Kriptiranje dokumenata
Napravio sam upload PDF, JPG i PNG datoteka koje se kriptiraju pomoću OpenSSL-a.

Na serveru se sprema samo kriptirana datoteka, a korisnik je može dekriptirati i preuzeti.

- openssl_encrypt() – kriptiranje
- openssl_decrypt() – dekriptiranje
- AES-256-GCM – algoritam kriptiranja

Testirano: upload slike, kriptiranje, dekriptiranje i uspješno otvaranje preuzete slike.

## Zadatak 3 – XML parsiranje
Pomoću PHP-a učitao sam datoteku `LV2.xml` sa 100 osoba i prikazao njihove profile sa slikama, imenima, prezimenima, emailovima i životopisima.

- simplexml_load_file() – učitavanje XML-a
- foreach – prolazak kroz osobe
- htmlspecialchars() – siguran prikaz podataka

Testirano: uspješno prikazano svih 100 profila.

## Pokretanje
Projekt se pokreće pomoću XAMPP-a (Apache i MySQL).

1. Kopirati projekt u `xampp/htdocs`.
2. Uvesti `baza.sql` kroz phpMyAdmin.
3. Otvoriti `http://localhost/Napredno-Web-Programiranje/LV2/index.php`.

Za rad su potrebne PHP ekstenzije PDO MySQL, ZIP, OpenSSL, Fileinfo i SimpleXML.
