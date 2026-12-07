<?php
session_start();

include('connect.php');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$upit = "
    SELECT
        ture.id,
        ture.naziv,
        ture.opis,
        ture.trajanje,
        ture.slika,
        cjenovnik.cijena,
        cjenovnik.popust_djeca,
        cjenovnik.popust_mladi,
        cjenovnik.popust_odrasli,
        GROUP_CONCAT(grad.naziv SEPARATOR ', ') AS gradovi
    FROM ture
    LEFT JOIN cjenovnik ON ture.id = cjenovnik.tura_id
    LEFT JOIN tura_grad ON ture.id = tura_grad.id_ture
    LEFT JOIN grad ON tura_grad.id_grad = grad.id
    WHERE ture.id = ?
    GROUP BY ture.id, ture.naziv, ture.opis,
             ture.trajanje, ture.slika,
             cjenovnik.cijena,
             cjenovnik.popust_djeca,
             cjenovnik.popust_mladi,
             cjenovnik.popust_odrasli
";

$stmt = $conn->prepare($upit);
$stmt->bind_param("i", $id);
$stmt->execute();

$rezultat = $stmt->get_result();
$tura = $rezultat->fetch_assoc();

if (!$tura) {
    header("Location: index.php");
    exit;
}

if ($tura['cijena'] === null) {
    die("Cjenovnik nije dostupan.");
}

$cijena = $tura['cijena'];

$cijenaDjeca = $cijena *
    (1 - $tura['popust_djeca'] / 100);

$cijenaMladi = $cijena *
    (1 - $tura['popust_mladi'] / 100);

$cijenaOdrasli = $cijena *
    (1 - $tura['popust_odrasli'] / 100);

// Upis recenzije u bazu
if (isset($_POST['posalji_recenziju'])) {

    $ime = trim($_POST['ime']);
    $ocjena = (int) $_POST['ocjena'];
    $komentar = trim($_POST['komentar']);

    if ($ime != "" && $komentar != "" &&
        $ocjena >= 1 && $ocjena <= 5) {

        $stmt = $conn->prepare(
            "INSERT INTO recenzija
            (tura_id, ime, ocjena, komentar)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "isis", $id, $ime, $ocjena, $komentar
        );

        $stmt->execute();

        header("Location: tura.php?id=$id#recenzije");
        exit;
    }
}

// Preuzimanje recenzija iz baze
$upitRecenzije = $conn->prepare(
    "SELECT * FROM recenzija
    WHERE tura_id = ?
    ORDER BY datum DESC"
);

$upitRecenzije->bind_param("i", $id);
$upitRecenzije->execute();

$recenzije = $upitRecenzije->get_result();

?>

<!DOCTYPE html>
<html lang="me">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

          <!-- dodali smo time, jer se stil nije ucitavao -->
<link rel="stylesheet" href="style.css?v=<?= time() ?>">

    <title>
        <?= htmlspecialchars($tura['naziv']) ?> | Adria Travel
    </title>

</head>

<body>

    <div class="meni">

        <div class="logo">
            Adria Travel
            <p>DISCOVER MONTENEGRO</p>
        </div>

          <a href="index.php">Početna</a>
        <a href="index.php#o-nama">O nama</a>
        <a href="ture.php">Ture</a>
        <a href="cjenovnik.php">Cjenovnik</a>
        <a href="kontakt.php">Kontakt</a>

    </div>


    <!-- Naslov ture -->

    <div class="naslov-ture">

        <span>ISTRAŽITE CRNU GORU</span>

        <h1>
            <?= htmlspecialchars($tura['naziv']) ?>
        </h1>

        <p>Otkrijte najljepše predjele Crne Gore.</p>

    </div>


    <!-- Informacije o turi -->

    <div class="detalji-ture">

        <div class="slika-ture">

            <img
                src="<?= htmlspecialchars($tura['slika'] ?? '') ?>"
                alt="<?= htmlspecialchars($tura['naziv']) ?>"
            >

        </div>

        <div class="informacije-ture">

            <h2>O turističkoj turi</h2>

            <p>
                <?= htmlspecialchars($tura['opis'] ?? '') ?>
            </p>

            <hr>

            <div class="stavka-ture">

                <h3>Destinacije koje obilazimo</h3>

                <p>
                    <?= htmlspecialchars($tura['gradovi'] ?? '') ?>
                </p>

            </div>

            <div class="stavka-ture">

                <h3>Trajanje ture</h3>

                <p>
                    <?= htmlspecialchars($tura['trajanje']) ?>
                </p>

            </div>

            <hr>

            <div class="cijena-rezervacija">

                <div>

                    <span>Osnovna cijena po osobi</span>

                    <p class="cijena-ture">
                        <?= number_format($cijena, 2, ',', '.') ?> €
                    </p>

                </div>

                <a class="dugme-ture"
   href="rezervacija.php?id=<?= $tura['id'] ?>">
    Rezerviši turu
</a>

            </div>

        </div>

    </div>


    <!-- Cjenovnik -->

    <div id="cjenovnik-ture">

        <h2>Cjenovnik turističke ture</h2>

        <p>Posebne cijene za sve generacije.</p>

        <div class="kartice-cjenovnika">


            <!-- Djeca -->

            <div class="kartica-cijene">

                <h3>Djeca</h3>

                <p class="uzrast">0 - 11 godina</p>

                <hr>

                <p class="iznos-cijene">
                    <?= number_format($cijenaDjeca, 2, ',', '.') ?> €
                </p>

                <p class="po-osobi">po osobi</p>

                <div class="popust">
                    <?= $tura['popust_djeca'] ?>% popusta
                </div>

            </div>


            <!-- Mladi -->

            <div class="kartica-cijene">

                <h3>Mladi</h3>

                <p class="uzrast">12 - 25 godina</p>

                <hr>

                <p class="iznos-cijene">
                    <?= number_format($cijenaMladi, 2, ',', '.') ?> €
                </p>

                <p class="po-osobi">po osobi</p>

                <div class="popust">
                    <?= $tura['popust_mladi'] ?>% popusta
                </div>

            </div>


            <!-- Odrasli -->

            <div class="kartica-cijene">

                <h3>Odrasli</h3>

                <p class="uzrast">26+ godina</p>

                <hr>

                <p class="iznos-cijene">
                    <?= number_format($cijenaOdrasli, 2, ',', '.') ?> €
                </p>

                <p class="po-osobi">po osobi</p>

                <div class="popust">

                    <?php if ($tura['popust_odrasli'] > 0) { ?>

                        <?= $tura['popust_odrasli'] ?>% popusta

                    <?php } else { ?>

                        Redovna cijena

                    <?php } ?>

                </div>

            </div>

        </div>

        <p class="napomena-cjenovnika">
            Sve cijene su izražene po osobi.
        </p>

    </div>


    <!-- Rezervacija -->

    <div class="rezervisi-turu">

        <h2>Vaša sljedeća avantura počinje ovdje.</h2>

        <p>
            Rezervišite svoju turu i istražite ljepote Crne Gore.
        </p>

        <div class="dugmad-ture">

           
            <a class="dugme-nazad" href="ture.php">

    Pogledaj ostale ture

</a>

        </div>

    </div>

        <section class="recenzije-ture" id="recenzije">

    <h2>Recenzije putnika</h2>

    <p>Podijelite svoje iskustvo sa nama!</p>

    <div class="lista-recenzija">

        <?php if ($recenzije->num_rows == 0) { ?>

            <p>Još nema recenzija za ovu turu.</p>

        <?php } ?>

        <?php while ($recenzija = $recenzije->fetch_assoc()) { ?>

            <div class="recenzija-kartica">

                <h3>
                    <?= htmlspecialchars($recenzija['ime']) ?>
                </h3>

                <p class="zvjezdice">
                    <?= str_repeat("★", (int)$recenzija['ocjena']) ?>
                    <?= str_repeat("☆", 5 - (int)$recenzija['ocjena']) ?>
                </p>

                <p>
                    <?= htmlspecialchars($recenzija['komentar']) ?>
                </p>

            </div>

        <?php } ?>

    </div>

    <form method="POST" class="recenzija-forma">

        <h3>Ostavite recenziju</h3>

        <label>Vaše ime:</label>
        <input type="text" name="ime" maxlength="100" required>

        <label>Ocjena:</label>

        <select name="ocjena" required>

            <option value="">Izaberite ocjenu</option>
            <option value="5">★★★★★ - Odlično</option>
            <option value="4">★★★★ - Vrlo dobro</option>
            <option value="3">★★★ - Dobro</option>
            <option value="2">★★ - Zadovoljavajuće</option>
            <option value="1">★ - Loše</option>

        </select>

        <label>Vaš komentar:</label>

        <textarea name="komentar" rows="5" required></textarea>

        <button type="submit" name="posalji_recenziju">
            Pošalji recenziju
        </button>

    </form>

</section>
    <!-- Footer -->

    <footer id="kontakt">

        <h2>Kontaktirajte nas</h2>

        <p>Email: info@example.com</p>
        <p>Lokacija: Podgorica, Crna Gora</p>
        <p>Radno vrijeme: 08:00 - 16:00</p>

        <hr>

        <p>Turistički vodič kroz Crnu Goru 2026</p>
        <p>© 2026 Adria Travel. Sva prava zadržana.</p>

    </footer>

</body>

</html>