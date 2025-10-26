<!-- Variabile, Formulare & Transmitere Date

PARTEA I: VARIABILE & TIPURI DE DATE

1.1 Variabile în PHP: -->

<?php
// Variabilele încep cu $ și sunt case-sensitive
$nume = "Ion Popescu";
$varsta = 25;
$salariu = 3500.50;
$esteAngajat = true;

// Afișare
echo "Salariat: $nume, vârstă: $varsta ani<br>";
echo "Salariu: $salariu RON<br>";
?>

<!-- Reguli:
- încep cu $;
- nume: litere, cifre, underscore (nu încep cu cifră);
- case-sensitive: $Nume ≠ $nume.

1.2 Constante: -->

<?php
// Definire constantă (NU se poate schimba!)
define("TVA", 0.19);
define("FIRMA", "SC TechData SRL");

// Utilizare (fără $)
$pret = 1000;
$pretCuTVA = $pret * (1 + TVA);
echo "Preț cu TVA: $pretCuTVA RON<br>";
echo "Firmă: " . FIRMA;
?>

<!-- Diferențe variabile vs constante:

Variabile            Constante
$var = 100;          define("VAR", 100);
se pot modifica      NU se pot modifica
cu $                 fără $
case-sensitive       implicit case-sensitive

1.3 Tipuri de Date: -->

<?php
// 1. STRING (șir de caractere);
$nume = "Maria";
$prenume = 'Ana';
$complet = $nume . " " . $prenume; // Concatenare cu .

// 2. INTEGER (întreg);
$varsta = 30;
$an = 2025;

// 3. FLOAT (real);
$pret = 99.99;
$procent = 15.5;

// 4. BOOLEAN (adevărat/fals);
$esteClient = true;
$areReducere = false;

// 5. ARRAY (listă/tabel);
$produse = array("Laptop", "Mouse", "Tastatură");
$preturi = [2500, 50, 150]; // Sintaxă modernă

// 6. NULL (lipsă valoare);
$adresa = null;

// Verificare tip:
echo gettype($varsta); // integer
echo gettype($pret); // double
?>

<!-- 1.4 Conversii între tipuri: -->

<?php
// CONVERSIE AUTOMATĂ (implicită);
$numar = "100"; // string
$rezultat = $numar + 50; // PHP convertește automat la integer
echo $rezultat; // 150

// CONVERSIE FORȚATĂ (explicită);
$text = "123.45";
$intreg = (int)$text; // 123
$real = (float)$text; // 123.45
$sir = (string)99; // "99"
$bool = (bool)0; // false

// Funcții de conversie:
$x = intval("500"); // 500 (integer)
$y = floatval("3.14"); // 3.14 (float)
$z = strval(100); // "100" (string)

// Verificare tip:
if (is_int($varsta)) {
 echo "Vârsta este număr întreg";
}

if (is_string($nume)) {
 echo "Numele este text";
}
?>

<!-- Tabel Conversii Comune:

Din                         În                    Metodă
"123"                       123                   (int)"123" sau intval("123");
123                         "123"                 (string)123 sau strval(123);
"3.14"                      3.14                  (float)"3.14" sau floatval("3.14");
0 sau ""                    false                 (bool)0;
orice altceva               true                  (bool)100. -->

<!-- FORMULARE HTML & PHP

2.1 Formular HTML Simplu:

Fișier: formular.html -->

<!DOCTYPE html>
<html lang="ro">
  <head>
    <meta charset="UTF-8">
    <title>Formular Înregistrare</title>
  </head>
  <body>
    <h2>Înregistrare Client</h2>

    <form action="procesare.php" method="POST">

    <label>Nume:</label><br>
    <input type="text" name="nume" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Vârstă:</label><br>
    <input type="number" name="varsta" min="18" max="100"><br><br>

    <label>Gen:</label><br>
    <input type="radio" name="gen" value="M"> Masculin<br>
    <input type="radio" name="gen" value="F"> Feminin<br><br>

    <label>Servicii:</label><br>
    <input type="checkbox" name="servicii[]" value="Web"> Web Design<br>
    <input type="checkbox" name="servicii[]" value="SEO"> SEO<br>
    <input type="checkbox" name="servicii[]" value="Marketing">Marketing<br><br>

    <button type="submit">Trimite</button>
    </form>
  </body>
</html>

<!-- 2.2 Procesare Date - Metoda POST

Formular cu POST

Fișier: procesare.php -->

<?php
// PRELUARE DATE din formular cu $_POST
$nume = $_POST['nume'];
$email = $_POST['email'];
$varsta = $_POST['varsta'];
$gen = $_POST['gen'];

// Checkbox returnează array
$servicii = isset($_POST['servicii']) ? $_POST['servicii'] : [];

// AFIȘARE
echo "<h2>Date Primite:</h2>";
echo "Nume: $nume<br>";
echo "Email: $email<br>";
echo "Vârstă: $varsta ani<br>";
echo "Gen: " . ($gen == 'M' ? 'Masculin' : 'Feminin') . "<br>";
echo "<h3>Servicii selectate:</h3>";
if (!empty($servicii)) {
 foreach ($servicii as $serviciu) {  //foreach citește fiecare element unul câte unul și execută un bloc de cod pentru fiecare
 echo "- $serviciu<br>";
 }
} 
else {
 echo "Niciun serviciu selectat";
}
?>

<!-- 2.3 Procesare Date - Metoda GET

Formular cu GET

Fișier: formular_get.html -->

<!DOCTYPE html>
<html lang="ro">
  <head>
    <meta charset="UTF-8">
    <title>Formular GET</title>
  </head>
  <body>
    <form action="procesare_get.php" method="GET">
      <input type="text" name="produs" placeholder="Caută produs">
      <input type="number" name="pret_max" placeholder="Preț maxim">
      <button type="submit">Caută</button>
    </form>
  </body>
</html>

<!-- Procesare GET: -->

<?php
// procesare_get.php
// Datele apar în URL: procesare_get.php?produs=Laptop&pret_max=3000
$produs = $_GET['produs'];
$pretMax = $_GET['pret_max'];
echo "Căutare: $produs<br>";
echo "Preț maxim: $pretMax RON<br>";
// URL-ul este: procesare_get.php?produs=Laptop&pret_max=3000
?>

<!-- 2.4 POST vs GET - Când folosim?

POST                                                       GET
Date sensibile (parole, date personale)                    Căutări, filtrări
Fișiere upload                                             Link-uri partajabile
Formular înregistrare/login                                Paginare, sortare
Datele NU apar în URL                                      Datele apar în URL
Limitare: server (MB)                                      Limitare: ~2000 caractere

Exemplu POST: 

Login, înregistrare, plăți:
<form action="login.php" method="POST">

Exemplu GET:

Căutare produse, filtrare:
<form action="cauta.php" method="GET"> -->

<!-- EXERCIȚII PRACTICE

Exercițiul 1: Calculator TVA

formular_tva.html -->
<!DOCTYPE html>
<html lang="ro">
  <head>
    <meta charset="UTF-8">
    <title>Calculator TVA</title>
  </head>
  <body>
    <form action="calcul_tva.php" method="POST">
      <label>Preț fără TVA:</label>
      <input type="number" name="pret" step="0.01" required>

      <label>Cotă TVA (%):</label>
      <select name="cota_tva">
        <option value="19">19%</option>
        <option value="9">9%</option>
        <option value="5">5%</option>
      </select>

      <button type="submit">Calculează</button>
    </form>
  </body>
</html>

<!-- calcul_tva.php -->
<?php
define("TVA_STANDARD", 0.19);
$pret = floatval($_POST['pret']);
$cotaTVA = intval($_POST['cota_tva']) / 100;
$tva = $pret * $cotaTVA;
$pretCuTVA = $pret + $tva;
echo "<h3>Rezultat:</h3>";
echo "Preț fără TVA: " . number_format($pret, 2) . " RON<br>";
echo "TVA ($cotaTVA%): " . number_format($tva, 2) . " RON<br>";
echo "<strong>Preț cu TVA: " . number_format($pretCuTVA, 2) . " RON</strong>";
?>

<!-- Exercițiul 2: Gestiune Studenți

Formular: -->

<!DOCTYPE html>
<html lang="ro">
  <head>
    <meta charset="UTF-8">
    <title>Gestiune Studenți</title>
  </head>
  <body>
    <form action="student.php" method="POST">
      <input type="text" name="nume" placeholder="Nume student" required>
      <input type="number" name="nota1" min="1" max="10" placeholder="Nota 1" required>
      <input type="number" name="nota2" min="1" max="10" placeholder="Nota 2" required>
      <input type="number" name="nota3" min="1" max="10" placeholder="Nota 3" required>

      <button type="submit">Calculează Media</button>
    </form>
  </body>
</html>

<!-- Procesare: -->
<?php
$nume = htmlspecialchars($_POST['nume']);
$nota1 = (int)$_POST['nota1'];
$nota2 = (int)$_POST['nota2'];
$nota3 = (int)$_POST['nota3'];
$medie = ($nota1 + $nota2 + $nota3) / 3;
$medie = round($medie, 2);
$situatie = ($medie >= 5) ? "PROMOVAT" : "RESPINS";
$culoare = ($medie >= 5) ? "green" : "red";
echo "<h2>Student: $nume</h2>";
echo "Note: $nota1, $nota2, $nota3<br>";
echo "Medie: <strong>$medie</strong><br>";
echo "<span style='color:$culoare; font-weight:bold;'>$situatie</span>";
?>

<!-- Variabile & Constante: 
$variabila = 100; // Se poate modifica
define("CONSTANTA", 100); // NU se poate modifica

Tipuri de date:
$string = "text";
$integer = 100;
$float = 99.99;
$boolean = true;
$array = [1, 2, 3];

Conversii:
$numar = (int)"123"; // string → integer
$text = (string)456; // integer → string
$real = floatval("3.14"); // string → float

Formulare POST:
<form action="proceseaza.php" method="POST">
 <input type="text" name="camp">
 <button type="submit">Trimite</button>
</form> -->

<?php
$valoare = $_POST['camp'];
?>

<!-- Formulare GET: -->
<form method="GET" action="cauta.php">
 <input type="text" name="query">
 <button type="submit">Caută</button>
</form>

<?php
$query = $_GET['query'];
// URL: cauta.php?query=laptop
?>

<!-- Securitate:

Validare:
if (empty($_POST['nume'])) {
 echo "Câmp obligatoriu!";
}

Securizare:
$safe = htmlspecialchars($_POST['input']); -->