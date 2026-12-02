
<?php

$poruka = "";
$mapa = dirname($_SERVER["DOCUMENT_ROOT"]) . "/lv2_private/backup";

if (!is_dir($mapa)) {
    mkdir($mapa, 0700, true);
}

function spojiBazu()
{
    return new PDO(
        "mysql:host=localhost;dbname=radovi_lv1;charset=utf8mb4",
        "root",
        "",
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
}

// Preuzimanje backupa
if (isset($_GET["download"])) {

    $tip = $_GET["download"];

    $datoteke = [
        "txt" => ["backup.txt", "text/plain"],
        "zip" => ["backup.zip", "application/zip"]
    ];

    if (!isset($datoteke[$tip])) {
        exit("Nepoznata datoteka.");
    }

    [$naziv, $mime] = $datoteke[$tip];
    $putanja = $mapa . "/" . $naziv;

    if (!file_exists($putanja)) {
        exit("Backup ne postoji.");
    }

    header("Content-Type: " . $mime);
    header('Content-Disposition: attachment; filename="' . $naziv . '"');
    header("Content-Length: " . filesize($putanja));

    readfile($putanja);
    exit;
}

// Izrada backupa
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    try {

        $pdo = spojiBazu();

        $tablice = $pdo->query("SHOW TABLES")
                       ->fetchAll(PDO::FETCH_COLUMN);

        $backup = "";

        foreach ($tablice as $tablica) {

            $sigurnaTablica = "`" . str_replace("`", "``", $tablica) . "`";

            $upit = $pdo->query("SELECT * FROM " . $sigurnaTablica);

            while ($red = $upit->fetch(PDO::FETCH_ASSOC)) {

                $stupci = array_map(
                    fn($s) => "`" . str_replace("`", "``", $s) . "`",
                    array_keys($red)
                );

                $vrijednosti = [];

                foreach ($red as $vrijednost) {
                    if ($vrijednost === null) {
                        $vrijednosti[] = "NULL";
                    } else {
                        $vrijednosti[] = $pdo->quote($vrijednost);
                    }
                }

                $backup .= "INSERT INTO "
                    . $sigurnaTablica
                    . " (" . implode(", ", $stupci) . ")\n"
                    . "VALUES (" . implode(", ", $vrijednosti) . ");\n\n";
            }
        }

        $txt = $mapa . "/backup.txt";
        $zipPutanja = $mapa . "/backup.zip";

        if (file_put_contents($txt, $backup) === false) {
            throw new Exception("TXT datoteka nije spremljena.");
        }

        $zip = new ZipArchive();

        if ($zip->open(
            $zipPutanja,
            ZipArchive::CREATE | ZipArchive::OVERWRITE
        ) !== true) {
            throw new Exception("ZIP nije moguće napraviti.");
        }

        $zip->addFile($txt, "backup.txt");
        $zip->close();

        $poruka = "Backup je uspjesno napravljen!";

    } catch (Throwable $e) {
        $poruka = "Greska: " . $e->getMessage();
    }
}

?>
<!DOCTYPE html>
<html lang="hr">
<head>
<meta charset="UTF-8">
<title>LV2 - Backup baze</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f3f5f9;
    padding: 40px;
}
main {
    max-width: 650px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
}
button, a.gumb {
    display: inline-block;
    background: #2563eb;
    color: white;
    border: 0;
    padding: 12px 18px;
    border-radius: 6px;
    text-decoration: none;
    cursor: pointer;
    margin: 5px;
}
</style>
</head>
<body>
<main>

<h1>Zadatak 1 - Backup baze</h1>
<p>Baza podataka: <b>radovi_lv1</b></p>

<form method="POST">
    <button type="submit">Napravi backup</button>
</form>

<p><?= htmlspecialchars($poruka) ?></p>

<?php if (file_exists($mapa . "/backup.zip")): ?>
    <a class="gumb" href="?download=txt">Preuzmi TXT</a>
    <a class="gumb" href="?download=zip">Preuzmi ZIP</a>
<?php endif; ?>

<p><a href="index.php">Povratak na početnu</a></p>

</main>
</body>
</html>
