<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Konfigurator samochodów</title>
</head>

<body>
    <?php
    $server = 'localhost';
    $user = 'root';
    $password = '';
    $database = 'samochody';

    $connection = mysqli_connect($server, $user, $password, $database);
    ?>
    <header>
        <h1>Serwis konfiguracji samochodów</h1>
    </header>
    <nav>
        <h2>Samochody</h2>
        <h2>Konfigurator</h2>
        <h2>Kontakt</h2>
    </nav>
    <main>
        <section id="left">
            <?php
            $query = 'SELECT pojazdy.marka, pojazdy.model, pojazdy.cena, kolory.nazwa, kolory.doplata FROM pojazdy, kolory WHERE pojazdy.kolor = kolory.id AND pojazdy.model = "alfa"';
            $result = mysqli_query($connection, $query);
            echo "<table>";
            while ($table = mysqli_fetch_row($result)) {
                $dodanie = $table[2] + $table[4];
                echo
                    "<tr>
                <td class='left-table'>$table[0]</td>
                <td class='left-table'>$table[1]</td>
                <td class='left-table'>$table[3]</td>
                <td class='left-table'>$dodanie</td>
                <tr>";
            }
            ;
            echo "</table>"
                ?>
        </section>
        <section id="mid">
            <?php
            $query = 'SELECT pojazdy.marka, pojazdy.model, pojazdy.cena FROM pojazdy GROUP BY pojazdy.id ORDER BY RAND() LIMIT 2;';
            $result = mysqli_query($connection, $query);
            $table = mysqli_fetch_row($result);
            echo "<table>
                <tr>
                    <th colspan='2'>
                        <h4>Konfiguracja</h4>
                    </th>
                    <th>
                        <h4>Cena</h4>
                    </th>
                </tr>
                <tr>
                    <td colspan='3'>
                        <img class='cars' src='res/a1.jpg' alt='Konfiguracja 1'>
                    </td>
                </tr>
                <tr>
                    <td>Marka</td>
                    <td>$table[0]</td>
                    <td rowspan='2'>$table[2]</td>
                </tr>
                <tr>
                    <td>Model</td>
                    <td>$table[1]</td>
                </tr>";
            $table = mysqli_fetch_row($result);
                echo 
                "<tr>
                    <td colspan='3'>
                        <img class='cars' src='res/a2.jpg' alt='Konfiguracja 2'>
                    </td>
                </tr>
                <tr>
                    <td>Marka</td>
                    <td>$table[0]</td>
                    <td rowspan='2'>$table[2]</td>
                </tr>
                <tr>
                    <td>Model</td>
                    <td>$table[1]</td>
                </tr>";
                
            ?>
            </table>
        </section>
        <section id="right">
            <h3>111 222 444</h3>
            <img src="res/a3.png" alt="Samochód">
        </section>
    </main>
    <footer>
        <p>Stronę wykonał:00000000000</p>
    </footer>
</body>

</html>