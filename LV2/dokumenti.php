
<?php
// LV2 - Zadatak 2
// Upload, kriptiranje, dekriptiranje i preuzimanje dokumenata

$privatnaMapa = dirname($_SERVER["DOCUMENT_ROOT"]) . "/lv2_private";
$mapa = $privatnaMapa . "/dokumenti";
$kljucPutanja = $privatnaMapa . "/lv2_secret.key";

if (!is_dir($mapa)) {
    if (!mkdir($mapa, 0700, true) && !is_dir($mapa)) {
        exit("Nije moguce napraviti mapu.");
    }
}

// Generiranje kljuca ako ne postoji
if (!file_exists($kljucPutanja)) {
    $noviKljuc = random_bytes(32);

    if (file_put_contents($kljucPutanja, $noviKljuc, LOCK_EX) === false) {
        exit("Greska pri spremanju kljuca.");
    }
}

$kljuc = file_get_contents($kljucPutanja);

if ($kljuc === false || strlen($kljuc) !== 32) {
    exit("Neispravan kljuc.");
}

// Kriptiranje datoteke
function kriptiraj($sadrzaj, $naziv, $mime, $kljuc)
{
    $podaci = json_encode([
        "naziv" => $naziv,
        "mime" => $mime,
        "sadrzaj" => base64_encode($sadrzaj)
    ], JSON_UNESCAPED_UNICODE);

    if ($podaci === false) {
        throw new Exception("Greska pri obradi dokumenta.");
    }

    $iv = random_bytes(12);
    $tag = "";

    $kriptirano = openssl_encrypt(
        $podaci,
        "aes-256-gcm",
        $kljuc,
        OPENSSL_RAW_DATA,
        $iv,
        $tag
    );

    if ($kriptirano === false) {
        throw new Exception("Kriptiranje nije uspjelo.");
    }

    return $iv . $tag . $kriptirano;
}

// Dekriptiranje datoteke
function dekriptiraj($putanja, $kljuc)
{
    $paket = file_get_contents($putanja);

    if ($paket === false || strlen($paket) < 28) {
        throw new Exception("Neispravna kriptirana datoteka.");
    }

    $iv = substr($paket, 0, 12);
    $tag = substr($paket, 12, 16);
    $kriptirano = substr($paket, 28);

    $json = openssl_decrypt(
        $kriptirano,
        "aes-256-gcm",
        $kljuc,
        OPENSSL_RAW_DATA,
        $iv,
        $tag
    );

    if ($json === false) {
        throw new Exception("Dekriptiranje nije uspjelo.");
    }

    $podaci = json_decode($json, true);

    if (!is_array($podaci)) {
        throw new Exception("Neispravni podaci dokumenta.");
    }

    return $podaci;
}

// Provjera dozvoljenog formata
function dozvoljeniFormati()
{
    return [
        "pdf" => "application/pdf",
        "jpg" => "image/jpeg",
        "jpeg" => "image/jpeg",
        "png" => "image/png"
    ];
}

// PREUZIMANJE DOKUMENTA
if (isset($_GET["download"])) {

    $id = $_GET["download"];

    if (!is_string($id) || !preg_match('/^[a-f0-9]{32}$/', $id)) {
        http_response_code(400);
        exit("Neispravan ID.");
    }

    $putanja = $mapa . "/" . $id . ".enc";

    if (!is_file($putanja)) {
        http_response_code(404);
        exit("Dokument nije pronaden.");
    }

    try {
        $podaci = dekriptiraj($putanja, $kljuc);

        if (
            !isset($podaci["naziv"], $podaci["mime"], $podaci["sadrzaj"])
            || !is_string($podaci["naziv"])
            || !is_string($podaci["mime"])
            || !is_string($podaci["sadrzaj"])
        ) {
            throw new Exception("Nedostaju podaci dokumenta.");
        }

        $naziv = basename(
            str_replace("\\", "/", $podaci["naziv"])
        );

        $ekstenzija = strtolower(
            pathinfo($naziv, PATHINFO_EXTENSION)
        );

        $formati = dozvoljeniFormati();

        if (
            !isset($formati[$ekstenzija]) ||
            $formati[$ekstenzija] !== $podaci["mime"]
        ) {
            throw new Exception("Nedopusten format dokumenta.");
        }

        $sadrzaj = base64_decode($podaci["sadrzaj"], true);

        if ($sadrzaj === false) {
            throw new Exception("Neispravan sadrzaj.");
        }

        // Provjeri stvarni tip dekriptiranog dokumenta
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $stvarniMime = $finfo->buffer($sadrzaj);

        if ($stvarniMime !== $formati[$ekstenzija]) {
            throw new Exception("Dekriptirani dokument nije ispravan.");
        }

        // Ukloni prethodni izlaz da ne osteti datoteku
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        header("Content-Type: " . $stvarniMime);
        header("Content-Transfer-Encoding: binary");
        header("X-Content-Type-Options: nosniff");
        header("Cache-Control: no-store");

        $sigurniNaziv = "dokument." . $ekstenzija;

        header(
            'Content-Disposition: attachment; filename="' .
            $sigurniNaziv .
            '"; filename*=UTF-8\'\'' .
            rawurlencode($naziv)
        );

        header("Content-Length: " . strlen($sadrzaj));

        echo $sadrzaj;
        exit;

    } catch (Throwable $e) {
        http_response_code(500);
        exit("Greska: " . $e->getMessage());
    }
}

$poruka = "";

// UPLOAD DOKUMENTA
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    try {
        if (
            !isset($_FILES["dokument"]) ||
            $_FILES["dokument"]["error"] !== UPLOAD_ERR_OK
        ) {
            throw new Exception("Odaberite ispravnu datoteku.");
        }

        $datoteka = $_FILES["dokument"];

        if ($datoteka["size"] > 10 * 1024 * 1024) {
            throw new Exception("Maksimalna velicina je 10 MB.");
        }

        $naziv = basename(
            str_replace("\\", "/", $datoteka["name"])
        );

        $ekstenzija = strtolower(
            pathinfo($naziv, PATHINFO_EXTENSION)
        );

        $formati = dozvoljeniFormati();

        if (!isset($formati[$ekstenzija])) {
            throw new Exception("Dozvoljeni su PDF, JPG i PNG.");
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($datoteka["tmp_name"]);

        if ($mime !== $formati[$ekstenzija]) {
            throw new Exception("Datoteka nije ispravnog formata.");
        }

        $sadrzaj = file_get_contents($datoteka["tmp_name"]);

        if ($sadrzaj === false) {
            throw new Exception("Neuspjesno citanje datoteke.");
        }

        $kriptirano = kriptiraj(
            $sadrzaj,
            $naziv,
            $mime,
            $kljuc
        );

        $id = bin2hex(random_bytes(16));
        $putanja = $mapa . "/" . $id . ".enc";

        if (file_put_contents($putanja, $kriptirano, LOCK_EX) === false) {
            throw new Exception("Neuspjesno spremanje.");
        }

        $poruka = "Dokument je uspjesno kriptiran i spremljen!";

    } catch (Throwable $e) {
        $poruka = "Greska: " . $e->getMessage();
    }
}

// POPIS KRIPTIRANIH DOKUMENATA
$datoteke = glob($mapa . "/*.enc") ?: [];
$popis = [];

foreach ($datoteke as $putanja) {

    try {
        $podaci = dekriptiraj($putanja, $kljuc);

        if (!isset($podaci["naziv"])) {
            continue;
        }

        $popis[] = [
            "id" => basename($putanja, ".enc"),
            "naziv" => $podaci["naziv"]
        ];

    } catch (Throwable $e) {
        // Preskoci neispravne datoteke
    }
}

?>
<!DOCTYPE html>
<html lang="hr">
<head>
<meta charset="UTF-8">
<title>LV2 - Kriptiranje dokumenata</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f3f5f9;
    padding: 40px;
}

main {
    max-width: 750px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
}

button {
    background: #2563eb;
    color: white;
    padding: 12px 20px;
    border: 0;
    border-radius: 6px;
    cursor: pointer;
}

li {
    margin: 12px 0;
}

.poruka {
    margin: 20px 0;
    font-weight: bold;
}
</style>
</head>

<body>
<main>

<h1>Zadatak 2 - Kriptiranje dokumenata</h1>

<p>Odaberi PDF, JPEG ili PNG datoteku.</p>

<form method="POST" enctype="multipart/form-data">
    <input
        type="file"
        name="dokument"
        accept=".pdf,.jpg,.jpeg,.png"
        required
    >

    <button type="submit">
        Upload i kriptiraj
    </button>
</form>

<p class="poruka">
    <?= htmlspecialchars($poruka, ENT_QUOTES, "UTF-8") ?>
</p>

<h2>Kriptirani dokumenti</h2>

<?php if (empty($popis)): ?>

    <p>Nema spremljenih dokumenata.</p>

<?php else: ?>

    <ul>
    <?php foreach ($popis as $dokument): ?>

        <li>
            <?= htmlspecialchars($dokument["naziv"], ENT_QUOTES, "UTF-8") ?>
            -
            <a href="?download=<?= urlencode($dokument["id"]) ?>">
                Dekriptiraj i preuzmi
            </a>
        </li>

    <?php endforeach; ?>
    </ul>

<?php endif; ?>

<p>
    <a href="index.php">Povratak na početnu</a>
</p>

</main>
</body>
</html>
