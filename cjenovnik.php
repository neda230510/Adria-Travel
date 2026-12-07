<?php
include('connect.php');

$upit = "
    SELECT ture.id, ture.naziv, ture.trajanje,
           cjenovnik.cijena,
           cjenovnik.popust_odrasli,
           cjenovnik.popust_mladi,
           cjenovnik.popust_djeca
    FROM ture
    INNER JOIN cjenovnik
        ON ture.id = cjenovnik.tura_id
    ORDER BY ture.id
";

$rezultat = $conn->query($upit);
?>

<!DOCTYPE html>
<html lang="me">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cjenovnik | Adria Travel</title>

    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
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

    <section class="naslov-cjenovnika">

        <span>ADRIA TRAVEL</span>

        <h1>Cjenovnik naših tura</h1>

        <p>
            Pronađite idealno putovanje za sebe
            i svoju porodicu.
        </p>

    </section>

    <section class="cjenovnik-sadrzaj">

        <div class="cjenovnik-tabela">

            <table>

                <thead>
                    <tr>
                        <th>Naziv ture</th>
                        <th>Trajanje</th>
                        <th>Odrasli</th>
                        <th>Mladi</th>
                        <th>Djeca</th>
                
                    </tr>
                </thead>

                <tbody>

                    <?php while ($tura = $rezultat->fetch_assoc()) {

                        $cijena = $tura['cijena'];

                        $odrasli = $cijena * 
                            (1 - $tura['popust_odrasli'] / 100);

                        $mladi = $cijena * 
                            (1 - $tura['popust_mladi'] / 100);

                        $djeca = $cijena * 
                            (1 - $tura['popust_djeca'] / 100);
                    ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($tura['naziv']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($tura['trajanje']) ?>
                        </td>

                        <td>
                            <?= number_format($odrasli, 2, ',', '.') ?> €
                        </td>

                        <td>
                            <?= number_format($mladi, 2, ',', '.') ?> €

                            <small>
                                Popust <?= $tura['popust_mladi'] ?>%
                            </small>
                        </td>

                        <td>
                            <?= number_format($djeca, 2, ',', '.') ?> €

                            <small>
                                Popust <?= $tura['popust_djeca'] ?>%
                            </small>
                        </td>

                        

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

        <p class="cjenovnik-napomena">
            Sve cijene su izražene u eurima po osobi.
            Popusti su uračunati u prikazane cijene.
        </p>

    </section>

    <section class="cjenovnik-poziv">

        <h2>Spremni za novo putovanje?</h2>

        <p>
            Istražite našu ponudu i izaberite
            svoju sljedeću avanturu.
        </p>

        <a href="ture.php" class="dugme-ture">
            Pogledajte sve ture
        </a>

        <a href="kontakt.php" class="dugme-nazad">
            Kontaktirajte nas
        </a>

    </section>

    <footer>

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