<?php

include('connect.php');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ture.php");
    exit;
}

$id = (int) $_GET['id'];

$poruka = "";
$greska = "";

// Preuzimanje podataka o odabranoj turi

$upit = "
    SELECT
        ture.*,
        cjenovnik.cijena,
        cjenovnik.popust_djeca,
        cjenovnik.popust_mladi,
        cjenovnik.popust_odrasli
    FROM ture
    INNER JOIN cjenovnik
        ON ture.id = cjenovnik.tura_id
    WHERE ture.id = ?
";

$stmt = $conn->prepare($upit);
$stmt->bind_param("i", $id);
$stmt->execute();

$rezultat = $stmt->get_result();
$tura = $rezultat->fetch_assoc();

if (!$tura) {
    header("Location: ture.php");
    exit;
}


// Izracunavanje cijena za razlicite uzraste

$cijena = $tura['cijena'];

$cijenaDjeca = round(
    $cijena * (1 - $tura['popust_djeca'] / 100), 2
);

$cijenaMladi = round(
    $cijena * (1 - $tura['popust_mladi'] / 100), 2
);

$cijenaOdrasli = round(
    $cijena * (1 - $tura['popust_odrasli'] / 100), 2
);


// Upis rezervacije u bazu

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $imePrezime = trim($_POST['ime_i_prezime'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefon = trim($_POST['telefon'] ?? '');

    $brojOdraslih = filter_var(
        $_POST['broj_odraslih'] ?? '',
        FILTER_VALIDATE_INT
    );

    $brojMladih = filter_var(
        $_POST['broj_mladih'] ?? '',
        FILTER_VALIDATE_INT
    );

    $brojDjece = filter_var(
        $_POST['broj_djece'] ?? '',
        FILTER_VALIDATE_INT
    );

    $datum = $_POST['datum_obilaska'] ?? '';
    $dodatnaPoruka = trim($_POST['poruka'] ?? '');

    $ukupnoOsoba = $brojOdraslih + $brojMladih + $brojDjece;

    $validanDatum = DateTime::createFromFormat('!Y-m-d', $datum);

    if (
        $imePrezime == '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $telefon == ''
    ) {

        $greska = "Popunite sve obavezne podatke.";

    } elseif (
        $brojOdraslih === false ||
        $brojMladih === false ||
        $brojDjece === false ||
        $brojOdraslih < 0 ||
        $brojMladih < 0 ||
        $brojDjece < 0 ||
        $ukupnoOsoba < 1
    ) {

        $greska = "Unesite ispravan broj osoba.";

    } elseif (
        !$validanDatum ||
        $validanDatum->format('Y-m-d') !== $datum ||
        $datum < date('Y-m-d')
    ) {

        $greska = "Izaberite validan datum obilaska.";

    } else {

            $ukupnaCijena = round(
            $brojOdraslih * $cijenaOdrasli +
            $brojMladih * $cijenaMladi +
            $brojDjece * $cijenaDjeca,
            2
        );

        $upit = "
            INSERT INTO rezervacija (
                ime_i_prezime,
                email,
                telefon,
                tura_id,
                broj_odraslih,
                broj_mladih,
                broj_djece,
                datum_obilaska,
                poruka,
                ukupna_cijena
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?,?)
        ";

        try {

            $stmt = $conn->prepare($upit);

            $stmt->bind_param(
                "sssiiiissd",
                $imePrezime,
                $email,
                $telefon,
                $id,
                $brojOdraslih,
                $brojMladih,
                $brojDjece,
                $datum,
                $dodatnaPoruka,
                $ukupnaCijena
            );

            $stmt->execute();

            header("Location: rezervacija.php?id=$id&uspjeh=1");
            exit;

        } catch (mysqli_sql_exception $e) {

            $greska = "Došlo je do greške prilikom rezervacije.";

            error_log($e->getMessage());

        }

    }

}

if (isset($_GET['uspjeh']) && $_GET['uspjeh'] == 1) {
    $poruka = "Vaša rezervacija je uspješno evidentirana!";
}

?>

<!DOCTYPE html>
<html lang="me">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css?v=<?= time() ?>">

    <title>Rezervacija | Adria Travel</title>

</head>

<body>

    <!-- Meni -->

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


    <!-- Naslov stranice -->

    <div class="naslov-rezervacije">

        <span>DISCOVER MONTENEGRO</span>

        <h1>Rezervišite svoju turu</h1>

        <p>Vaša sljedeća avantura počinje ovdje.</p>

    </div>


    <!-- Poruke -->

    <?php if ($poruka != "") { ?>

        <div class="rezervacija-uspjeh">
            <?= htmlspecialchars($poruka) ?>
        </div>

    <?php } ?>


    <?php if ($greska != "") { ?>

        <div class="rezervacija-greska">
            <?= htmlspecialchars($greska) ?>
        </div>

    <?php } ?>


    <!-- Glavni sadrzaj -->

    <div class="rezervacija-sadrzaj">


        <!-- Forma za rezervaciju -->

        <div class="rezervacija-forma">

            <h2>Podaci o rezervaciji</h2>

            <p>Unesite podatke potrebne za rezervaciju.</p>

            <form method="POST"
                  action="rezervacija.php?id=<?= $id ?>">


                <h3>Lični podaci</h3>

                <div class="polje-rezervacije">

                    <label>Ime i prezime:</label>

                    <input
                        type="text"
                        name="ime_i_prezime"
                        maxlength="255"
                        placeholder="Unesite ime i prezime"
                        required
                    >

                </div>


                <div class="red-rezervacije">

                    <div class="polje-rezervacije">

                        <label>Email:</label>

                        <input
                            type="email"
                            name="email"
                            maxlength="255"
                            placeholder="vas@email.com"
                            required
                        >

                    </div>


                    <div class="polje-rezervacije">

                        <label>Broj telefona:</label>

                        <input
                            type="tel"
                            name="telefon"
                            maxlength="50"
                            placeholder="+382"
                            required
                        >

                    </div>

                </div>


                <hr>


                <h3>Broj putnika</h3>


                <!-- Odrasli -->

                <div class="putnik">

                    <div>

                        <h4>Odrasli</h4>

                        <p>26+ godina</p>

                        <span>
                            <?= number_format(
                                $cijenaOdrasli, 2, ',', '.'
                            ) ?> € po osobi
                        </span>

                    </div>

                    <input
                        type="number"
                        id="broj_odraslih"
                        name="broj_odraslih"
                        min="0"
                        value="1"
                        oninput="izracunajCijenu()"
                        required
                    >

                </div>


                <!-- Mladi -->

                <div class="putnik">

                    <div>

                        <h4>Mladi</h4>

                        <p>12 - 25 godina</p>

                        <span>
                            <?= number_format(
                                $cijenaMladi, 2, ',', '.'
                            ) ?> € po osobi
                        </span>

                    </div>

                    <input
                        type="number"
                        id="broj_mladih"
                        name="broj_mladih"
                        min="0"
                        value="0"
                        oninput="izracunajCijenu()"
                        required
                    >

                </div>


                <!-- Djeca -->

                <div class="putnik">

                    <div>

                        <h4>Djeca</h4>

                        <p>0 - 11 godina</p>

                        <span>
                            <?= number_format(
                                $cijenaDjeca, 2, ',', '.'
                            ) ?> € po osobi
                        </span>

                    </div>

                    <input
                        type="number"
                        id="broj_djece"
                        name="broj_djece"
                        min="0"
                        value="0"
                        oninput="izracunajCijenu()"
                        required
                    >

                </div>


                <hr>


                <h3>Detalji putovanja</h3>

                <div class="polje-rezervacije">

                    <label>Datum obilaska:</label>

                    <input
                        type="date"
                        name="datum_obilaska"
                        min="<?= date('Y-m-d') ?>"
                        required
                    >

                </div>


                <div class="polje-rezervacije">

                    <label>Dodatna poruka:</label>

                    <textarea
                        name="poruka"
                        rows="4"
                        placeholder="Dodatne informacije ili posebni zahtjevi..."
                    ></textarea>

                </div>


                <button type="submit"
                        class="potvrdi-rezervaciju"
                        id="potvrdi-rezervaciju">

                    Potvrdi rezervaciju

                </button>

            </form>

        </div>


        <!-- Desna strana - pregled rezervacije -->

        <div class="pregled-rezervacije">

            <img
                src="<?= htmlspecialchars($tura['slika'] ?? '') ?>"
                alt="<?= htmlspecialchars($tura['naziv']) ?>"
            >

            <div class="pregled-rezervacije-sadrzaj">

                <span class="oznaka-rezervacije">
                    VAŠA ODABRANA TURA
                </span>

                <h2>
                    <?= htmlspecialchars($tura['naziv']) ?>
                </h2>

                <p>
                    <?= htmlspecialchars($tura['opis'] ?? '') ?>
                </p>

                <p>
                    <b>Trajanje:</b>
                    <?= htmlspecialchars($tura['trajanje']) ?>
                </p>

                <hr>

                <h3>Pregled cijena</h3>


                <div class="stavka-racuna">

                    <span id="opis-odrasli">
                        Odrasli (1)
                    </span>

                    <b id="ukupno-odrasli">0,00 €</b>

                </div>


                <div class="stavka-racuna">

                    <span id="opis-mladi">
                        Mladi (0)
                    </span>

                    <b id="ukupno-mladi">0,00 €</b>

                </div>


                <div class="stavka-racuna">

                    <span id="opis-djeca">
                        Djeca (0)
                    </span>

                    <b id="ukupno-djeca">0,00 €</b>

                </div>


                <hr>


                <div class="stavka-racuna">

                    <span>Ukupan broj putnika</span>

                    <b id="ukupno-putnika">1</b>

                </div>


                <div class="konacna-cijena">

                    <span>Ukupna cijena</span>

                    <h2 id="ukupna-cijena">0,00 €</h2>

                </div>

                <p class="napomena-rezervacije">

                    U cijenu su uračunati svi popusti
                    na osnovu uzrasta putnika.

                </p>

                <a class="nazad-na-turu"
                   href="tura.php?id=<?= $id ?>">

                    ← Nazad na detalje ture

                </a>

            </div>

        </div>

    </div>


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


    <!-- JavaScript -->

    <script>

        const cijenaOdrasli = <?= json_encode($cijenaOdrasli) ?>;
        const cijenaMladi = <?= json_encode($cijenaMladi) ?>;
        const cijenaDjeca = <?= json_encode($cijenaDjeca) ?>;


        function formatirajCijenu(cijena) {

            return cijena.toFixed(2).replace(".", ",") + " €";

        }


        function izracunajCijenu() {

            let brojOdraslih = Math.max(
                0,
                parseInt(document.getElementById("broj_odraslih").value) || 0
            );

            let brojMladih = Math.max(
                0,
                parseInt(document.getElementById("broj_mladih").value) || 0
            );

            let brojDjece = Math.max(
                0,
                parseInt(document.getElementById("broj_djece").value) || 0
            );


            // Izracunavanje cijene po kategorijama

            let ukupnoOdrasli = brojOdraslih * cijenaOdrasli;

            let ukupnoMladi = brojMladih * cijenaMladi;

            let ukupnoDjeca = brojDjece * cijenaDjeca;


            // Ukupna cijena rezervacije

            let ukupnaCijena =
                ukupnoOdrasli +
                ukupnoMladi +
                ukupnoDjeca;


            let ukupnoPutnika =
                brojOdraslih +
                brojMladih +
                brojDjece;


            // Azuriranje HTML elemenata

            document.getElementById("opis-odrasli").innerText =
                "Odrasli (" + brojOdraslih + ")";

            document.getElementById("opis-mladi").innerText =
                "Mladi (" + brojMladih + ")";

            document.getElementById("opis-djeca").innerText =
                "Djeca (" + brojDjece + ")";


            document.getElementById("ukupno-odrasli").innerText =
                formatirajCijenu(ukupnoOdrasli);

            document.getElementById("ukupno-mladi").innerText =
                formatirajCijenu(ukupnoMladi);

            document.getElementById("ukupno-djeca").innerText =
                formatirajCijenu(ukupnoDjeca);


            document.getElementById("ukupno-putnika").innerText =
                ukupnoPutnika;

            document.getElementById("ukupna-cijena").innerText =
                formatirajCijenu(ukupnaCijena);


            // Onemogucavanje rezervacije bez putnika

            document.getElementById("potvrdi-rezervaciju").disabled =
                ukupnoPutnika === 0;

        }


        // Prvi obracun prilikom ucitavanja stranice

        izracunajCijenu();

    </script>

</body>

</html>