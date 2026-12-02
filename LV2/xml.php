
<?php

// LV2 - Zadatak 3: Parsiranje XML datoteke

$putanja = __DIR__ . "/LV2.xml";

// Provjera postoji li XML datoteka
if (!file_exists($putanja)) {
    die("Greska: LV2.xml datoteka nije pronadena!");
}

// Ucitavanje XML datoteke
libxml_use_internal_errors(true);

$xml = simplexml_load_file(
    $putanja,
    "SimpleXMLElement",
    LIBXML_NONET
);

if ($xml === false) {
    die("Greska pri ucitavanju XML datoteke!");
}

// Funkcija za siguran prikaz teksta
function h($tekst)
{
    return htmlspecialchars(
        (string)$tekst,
        ENT_QUOTES,
        "UTF-8"
    );
}

?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LV2 - XML profili</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f5f9;
            margin: 0;
            padding: 30px;
        }

        h1, .opis {
            text-align: center;
        }

        .profiles {
            max-width: 1200px;
            margin: 30px auto;
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(270px, 1fr)
            );
            gap: 20px;
        }

        .profile {
            background: white;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 2px 8px #00000012;
        }

        .profile img {
            width: 90px;
            height: 90px;
            object-fit: contain;
            border-radius: 50%;
            background: #e8eefb;
            padding: 10px;
        }

        .profile h2 {
            margin-bottom: 8px;
        }

        .profile p {
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        a {
            color: #2563eb;
        }
    </style>
</head>
<body>

<h1>Zadatak 3 - XML profili</h1>

<p class="opis">
    Ukupno osoba: <?= count($xml->record) ?>
</p>

<p class="opis">
    <a href="index.php">Povratak na početnu</a>
</p>

<div class="profiles">

<?php foreach ($xml->record as $osoba): ?>

    <div class="profile">

        <img
            src="<?= h($osoba->slika) ?>"
            alt="Slika osobe"
            loading="lazy"
        >

        <h2>
            <?= h($osoba->ime) ?>
            <?= h($osoba->prezime) ?>
        </h2>

        <p>
            <strong>ID:</strong>
            <?= h($osoba->id) ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?= h($osoba->email) ?>
        </p>

        <p>
            <strong>Spol:</strong>
            <?= h($osoba->spol) ?>
        </p>

        <p>
            <strong>Životopis:</strong>
            <?= h($osoba->zivotopis) ?>
        </p>

    </div>

<?php endforeach; ?>

</div>

</body>
</html>
