<?php
$polaczenie = mysqli_connect("localhost", "root", "", "firma");
?>
<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>firma szkoleniowa</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div id="kontener">
<header>
<img src="baner.jpg" alt="Szkolenia">
</header>
<section id="menu">
<ul>
<li><a href="index.html">strona glowna</a></li>
<li><a href="szkolenia.php">szkolenia</a></li>
</ul>
</section>
<section id="glowny">
<?php
$wynik = mysqli_query($polaczenie, "SELECT data, temat FROM szkolenia");
$plik = fopen("harmonogram.txt", "w");
while ($wiersz = mysqli_fetch_assoc($wynik)) {
    echo "<p>".$wiersz['data']." ".$wiersz['temat']."</p>";
    fwrite($plik, $wiersz['data']." ".$wiersz['temat']."\n");
}
fclose($plik);
mysqli_close($polaczenie);
?>
</section>
<footer>
<h2>Firma szkoleniowa, ul. Główna 1, 23-456 Warszawa</h2>
<p>Autor: 123456789</p>
</footer>
</div>
</body>
</html>
