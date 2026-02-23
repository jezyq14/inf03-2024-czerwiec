<?php

$conn = mysqli_connect('127.0.0.1', 'root', '', 'motory');

// Skrypt 1
$query = "SELECT wycieczki.nazwa, wycieczki.opis, wycieczki.poczatek, zdjecia.zrodlo FROM `wycieczki` JOIN zdjecia ON wycieczki.zdjecia_id = zdjecia.id;";
$res1 = mysqli_query($conn, $query);

// Skrypt 2
$query = "SELECT COUNT(*) FROM `wycieczki`;";
$res2 = mysqli_query($conn, $query);

mysqli_close($conn);

?>

<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Motocykle</title>

    <link rel="stylesheet" href="styl.css">
</head>

<body>
    <img src="motor.png" alt="motocykle" class="motor-image">

    <header class="banner">
        <h1>Motocykle - moja pasja</h1>
    </header>

    <main class="main">
        <section class="left">
            <h2>Gdzie pojechać?</h2>

            <dl>
                <?php while ($row = mysqli_fetch_assoc($res1)): ?>
                    <dt><?= $row['nazwa']; ?>, rozpoczyna się w <?= $row['poczatek']; ?>, <a href="/<?= $row["zrodlo"] ?>.jpg">zobacz zdjęcie</a></dt>
                    <dd><?= $row['opis']; ?></dd>
                <?php endwhile; ?>
            </dl>
        </section>

        <section class="right">
            <h2>Co kupić?</h2>

            <ol>
                <li>Honda CBR1215R</li>
                <li>Yamaha YBR125</li>
                <li>Honda YFR800i</li>
                <li>Honda CBR1100XX</li>
                <li>BMW R1200GS LC</li>
            </ol>
        </section>

        <section class="right">
            <h2>Statystyki</h2>
            <p>Wpisanych wycieczek: <?= mysqli_fetch_row($res2)[0]; ?></p>
            <p>Użytkowników forum: 200</p>
            <p>Przesłanych zdjęć: 1300</p>
        </section>
    </main>

    <footer class="footer">
        <p>Stronę wykonał: 12345678909</p>
    </footer>
</body>

</html>