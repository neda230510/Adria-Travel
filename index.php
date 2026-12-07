<?php

include('connect.php');

$upit = "
    SELECT
        ture.id,
        ture.naziv,
        ture.opis,
        ture.trajanje,
        ture.slika,
        cjenovnik.cijena,
        GROUP_CONCAT(grad.naziv SEPARATOR ', ') AS gradovi
    FROM ture
    LEFT JOIN cjenovnik ON ture.id = cjenovnik.tura_id
    LEFT JOIN tura_grad ON ture.id = tura_grad.id_ture
    LEFT JOIN grad ON tura_grad.id_grad = grad.id
    GROUP BY ture.id, ture.naziv, ture.opis,
             ture.trajanje, ture.slika, cjenovnik.cijena
    ORDER BY ture.id
    LIMIT 3
";

$rezultat = $conn->query($upit);
$ture = $rezultat->fetch_all(MYSQLI_ASSOC);


// Preuzimanje 4 nasumicna pitanja iz baze

$upitPitanja = "
    SELECT pitanje, odgovor
    FROM pitanja
    ORDER BY RAND()
    LIMIT 4
";

$rezultatPitanja = $conn->query($upitPitanja);
$pitanja = $rezultatPitanja->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="me">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css?v=<?= time() ?>">

    <title>Adria Travel | Discover Montenegro</title>

</head>

<body>

    <!-- Header -->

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


    <!-- Glavna slika -->

    <div class="pozadina">

        <div id="pocetna">

            <span>DISCOVER MONTENEGRO</span>

            <h1>Dobrodošli u Crnu Goru!</h1>

            <p>
                Otkrijte najljepše destinacije naše zemlje.
                Od jadranske obale do planinskih vrhova.
            </p>

            <a class="hero-dugme" href="ture.php">
                Istražite naše ture
            </a>

        </div>

    </div>


    <!-- O nama -->

    <div id="o-nama">

        <h2>O nama</h2>

        <p>
            Adria Travel vas vodi kroz najljepše predjele
            Crne Gore, zemlje bogate istorije, kulture
            i nevjerovatnih prirodnih ljepota.
        </p>

        <p>
            Naš cilj je da vam omogućimo da upoznate
            Crnu Goru na poseban i nezaboravan način.
        </p>

    </div>


    <!-- Turisticke ture -->

    <div id="destinacije">

        <h2>Izaberite svoju turu</h2>

    </div>

    <div class="ture">

        <?php foreach ($ture as $tura) { ?>

            <div class="tura">

                <h2>
                    <?= htmlspecialchars($tura['naziv']) ?>
                </h2>

                <img
                    src="<?= htmlspecialchars($tura['slika']) ?>"
                    alt="<?= htmlspecialchars($tura['naziv']) ?>"
                >

                <p>
                    Posjetite
                    <?= htmlspecialchars($tura['gradovi'] ?? '') ?>.
                </p>

                <p>
                    <?= htmlspecialchars($tura['opis'] ?? '') ?>
                </p>

                <p>
                    Trajanje:
                    <?= htmlspecialchars($tura['trajanje']) ?>
                </p>

                <p>
                    <b>
                        Cijena:
                        <?= number_format($tura['cijena'], 2, ',', '.') ?> €
                    </b>
                </p>

                <a href="tura.php?id=<?= $tura['id'] ?>">
                    Saznaj više
                </a>

            </div>

        <?php } ?>

    </div>

    <div class="pogledaj-sve-ture">

        <a href="ture.php">Pogledaj sve ture</a>

    </div>


    <!-- Zasto putovati sa nama -->

    <section class="novo-zasto">

        <span class="mali-naslov">ADRIA TRAVEL</span>

        <h2>Zašto putovati sa nama?</h2>

        <div class="prednosti">

            <article>

                <div class="ikona-prednosti">🌍</div>

                <h3>Raznovrsne destinacije</h3>

                <p>
                    Istražite najljepše gradove, planine,
                    jezera i obalu Crne Gore.
                </p>

            </article>

            <article>

                <div class="ikona-prednosti">♡</div>

                <h3>Putovanja za sve generacije</h3>

                <p>
                    Posebne cijene za djecu, mlade i odrasle.
                    Pronađite turu za cijelu porodicu.
                </p>

            </article>

            <article>

                <div class="ikona-prednosti">✓</div>

                <h3>Jednostavna rezervacija</h3>

                <p>
                    Izaberite turu, datum i broj putnika
                    u svega nekoliko koraka.
                </p>

            </article>

        </div>

    </section>


    <!-- Najcesca pitanja -->

    <section class="faq-pitanja" id="pitanja">

        <span class="mali-naslov">
            SVE ŠTO TREBA DA ZNATE
        </span>

        <h2>Najčešća pitanja putnika</h2>

        <p class="faq-podnaslov">
            Pronađite odgovore na najčešća pitanja
            prije početka svog putovanja.
        </p>

        <?php foreach ($pitanja as $pitanje) { ?>

            <details>

                <summary>
                    <?= htmlspecialchars($pitanje['pitanje']) ?>
                </summary>

                <p>
                    <?= htmlspecialchars($pitanje['odgovor']) ?>
                </p>

            </details>

        <?php } ?>

    </section>


    <!-- Poziv na putovanje -->

    <section class="poziv-putovanje">

        <h2>Vaša sljedeća avantura počinje ovdje.</h2>

        <p>
            Stvorite nezaboravne uspomene
            i upoznajte ljepote Crne Gore.
        </p>

        <a href="ture.php">Pronađite svoju turu</a>

    </section>


    <section class="kontakt-mapa">

    <span>POSJETITE NAS</span>

    <h2>Gdje se nalazimo?</h2>

    <p>
        Naša turistička agencija nalazi se u Podgorici.
        Posjetite nas i zajedno isplanirajmo vaše sljedeće putovanje.
    </p>

    <iframe
        src="https://maps.google.com/maps?q=Podgorica%2C%20Montenegro&t=&z=13&ie=UTF8&iwloc=&output=embed"
        title="Mapa lokacije Adria Travel"
        loading="lazy"
        allowfullscreen>
    </iframe>

    <a href="kontakt.php" class="dugme-ture">
    Kontaktirajte nas
</a>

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