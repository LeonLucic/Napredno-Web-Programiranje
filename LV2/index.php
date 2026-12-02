
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Napredno web programiranje - LV2</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f5f9;
            margin: 0;
            padding: 40px 20px;
        }

        main {
            max-width: 900px;
            margin: auto;
        }

        h1 {
            margin-bottom: 8px;
        }

        .podnaslov {
            color: #64748b;
            margin-bottom: 30px;
        }

        .zadatak {
            background: white;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px #00000010;
        }

        .gumb {
            display: inline-block;
            background: #2563eb;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            margin-top: 10px;
        }

        .gumb:hover {
            background: #1d4ed8;
        }
    </style>
</head>
<body>

<main>
    <h1>Napredno web programiranje</h1>
    <p class="podnaslov">FERIT - Laboratorijska vježba 2</p>

    <div class="zadatak">
        <h2>Zadatak 1 - Backup baze</h2>
        <p>Izrada sigurnosne kopije MySQL baze u TXT formatu i ZIP kompresija.</p>
        <a class="gumb" href="backup.php">Otvori zadatak 1</a>
    </div>

    <div class="zadatak">
        <h2>Zadatak 2 - Kriptiranje dokumenata</h2>
        <p>Upload i kriptiranje PDF, JPEG i PNG datoteka pomoću OpenSSL-a.</p>
        <a class="gumb" href="dokumenti.php">Otvori zadatak 2</a>
    </div>

    <div class="zadatak">
        <h2>Zadatak 3 - XML parsiranje</h2>
        <p>Parsiranje XML datoteke i prikaz profila 100 osoba.</p>
        <a class="gumb" href="xml.php">Otvori zadatak 3</a>
    </div>
</main>

</body>
</html>
