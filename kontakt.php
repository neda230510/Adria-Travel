<?php

include('connect.php');

$uspjeh = "";
$greska = "";

// Slanje pitanja u bazu

if (isset($_POST['posalji_pitanje'])) {

    $ime = trim($_POST['ime_i_prezime']);
    $email = trim($_POST['email']);
    $telefon = trim($_POST['telefon']);
    $naslov = trim($_POST['naslov']);
    $pitanje = trim($_POST['pitanje']);

    if ($ime == "" || $naslov == "" || $pitanje == "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $greska = "Molimo Vas da pravilno popunite obavezna polja.";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO kontakt_pitanja
            (ime_i_prezime, email, telefon, naslov, pitanje)
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssss",
            $ime,
            $email,
            $telefon,
            $naslov,
            $pitanje
        );

        if ($stmt->execute()) {

            header("Location: kontakt.php?uspjeh=1#kontakt-forma");
            exit;

        } else {

            $greska = "Došlo je do greške prilikom slanja pitanja.";

        }
    }
}

if (isset($_GET['uspjeh']) && $_GET['uspjeh'] == "1") {

    $uspjeh = "Vaše pitanje je uspješno poslato. Hvala Vam!";

}

?>

<!DOCTYPE html>
<html lang="me">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Kontakt | Adria Travel</title>

    <link rel="stylesheet" href="style.css?v=<?= time() ?>">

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

    <div class="naslov-kontakta">

        <span>ADRIA TRAVEL</span>

        <h1>Kontaktirajte nas</h1>

        <p>
            Tu smo da odgovorimo na sva Vaša pitanja
            i pomognemo Vam u planiranju putovanja.
        </p>

    </div>


    <!-- Podaci o firmi i kontakt forma -->

    <div class="kontakt-sadrzaj">

        <!-- Podaci o firmi -->

        <div class="kontakt-podaci">

            <h2>Informacije o firmi</h2>

            <p>
                Kontaktirajte nas za dodatne informacije
                o turističkim turama i rezervacijama.
            </p>

            <hr>

            <h3>Naziv firme</h3>
            <p>Adria Travel</p>

            <hr>

            <h3>Adresa</h3>
            <p>Podgorica, Crna Gora</p>

            <hr>

            <h3>Telefon</h3>
            <p>Broj telefona biće naknadno dodat.</p>

            <hr>

            <h3>Email</h3>
            <p>info@example.com</p>

            <hr>

            <h3>Radno vrijeme</h3>

            <p>Ponedjeljak - Petak</p>
            <p>08:00 - 16:00</p>

        </div>


        <!-- Kontakt forma -->

        <div class="kontakt-forma" id="kontakt-forma">

            <h2>Postavite nam pitanje</h2>

            <p>
                Popunite formu i pošaljite nam Vaše pitanje.
            </p>

            <?php if ($uspjeh != "") { ?>

                <div class="rezervacija-uspjeh">
                    <?= htmlspecialchars($uspjeh) ?>
                </div>

            <?php } ?>

            <?php if ($greska != "") { ?>

                <div class="rezervacija-greska">
                    <?= htmlspecialchars($greska) ?>
                </div>

            <?php } ?>


            <form method="POST">

                <label>Ime i prezime:</label>

                <input type="text"
                       name="ime_i_prezime"
                       maxlength="100"
                       required>


                <label>Email adresa:</label>

                <input type="email"
                       name="email"
                       maxlength="150"
                       required>


                <label>Broj telefona:</label>

                <input type="tel"
                       name="telefon"
                       maxlength="30">


                <label>Naslov pitanja:</label>

                <input type="text"
                       name="naslov"
                       maxlength="150"
                       required>


                <label>Vaše pitanje:</label>

                <textarea name="pitanje"
                          rows="6"
                          required></textarea>


                <button type="submit"
                        name="posalji_pitanje">

                    Pošalji pitanje

                </button>

            </form>

        </div>

    </div>


    <!-- Google mapa -->

    <section class="kontakt-mapa">

        <h2>Gdje se nalazimo?</h2>

        <p>Podgorica, Crna Gora</p>

        <iframe
            src="https://maps.google.com/maps?q=Podgorica%2C%20Montenegro&t=&z=13&ie=UTF8&iwloc=&output=embed"
            title="Mapa Podgorice"
            width="100%"
            height="400"
            style="border:0;"
            allowfullscreen
            loading="lazy">
        </iframe>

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