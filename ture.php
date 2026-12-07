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
";

$rezultat = $conn->query($upit);
$ture = $rezultat->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="me">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css?v=<?= time() ?>">

    <title>Turističke ture | Adria Travel</title>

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


    <!-- Naslov stranice -->

    <div class="naslov-svih-tura">

        <span>DISCOVER MONTENEGRO</span>

        <h1>Naše turističke ture</h1>

        <p>
            Od jadranske obale do planinskih vrhova.
            Pronađite putovanje po svojoj mjeri.
        </p>

    </div>


    <!-- Prikaz svih tura -->

    <div class="sve-ture">

        <?php if (count($ture) == 0) { ?>

            <p>Trenutno nema dostupnih turističkih tura.</p>

        <?php } ?>


        <?php for ($i = 0; $i < count($ture); $i++) { ?>

            <div class="kartica-ture">

                <div class="fotografija-ture">

                    <img
                        src="<?= htmlspecialchars($ture[$i]['slika'] ?? '') ?>"
                        alt="<?= htmlspecialchars($ture[$i]['naziv']) ?>"
                    >

                    <span class="trajanje-ture">

                        <?= htmlspecialchars($ture[$i]['trajanje']) ?>

                    </span>

                </div>


                <div class="sadrzaj-kartice-ture">

                    <h2>
                        <?= htmlspecialchars($ture[$i]['naziv']) ?>
                    </h2>

                    <p class="gradovi-ture">

                        <?= htmlspecialchars($ture[$i]['gradovi'] ?? '') ?>

                    </p>

                    <hr>

                    <p class="opis-ture">

                        <?= htmlspecialchars($ture[$i]['opis'] ?? '') ?>

                    </p>


                    <div class="dno-kartice-ture">

                        <div class="iznos-ture">

                            <span>Cijena po osobi</span>

                            <p>

                                <?php if ($ture[$i]['cijena'] !== null) { ?>

                                    <?= number_format(
                                        $ture[$i]['cijena'],
                                        2,
                                        ',',
                                        '.'
                                    ) ?> €

                                <?php } else { ?>

                                    Na upit

                                <?php } ?>

                            </p>

                        </div>

                        <a class="vise-o-turi"
                           href="tura.php?id=<?= $ture[$i]['id'] ?>">

                            Saznaj više

                        </a>

                    </div>

                </div>

            </div>

        <?php } ?>

    </div>


    <!-- Dodatne informacije -->

    <div class="pomoc-izbor-ture">

        <h2>Ne znate koju turu da izaberete?</h2>

        <p>
            Kontaktirajte nas i pomoći ćemo vam da pronađete
            idealno putovanje kroz Crnu Goru.
        </p>

        <a href="kontakt.php" class="dugme-ture">
    Kontaktirajte nas
</a>

        

    </div>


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