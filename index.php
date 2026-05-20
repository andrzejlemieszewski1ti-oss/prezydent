<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sprawdzenie wieku</title>
</head>
<body>

<form method="post">
    <input type="number" name="wiek" placeholder="Podaj wiek">
    <button type="submit">Sprawdź</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $wiek = $_POST["wiek"];

    if (empty($wiek)) {
        echo "Nie podałeś wieku!";
    } 
    elseif ($wiek < 18) {
        echo "Nie możesz prowadzić samochodu ani być prezydentem.";
    } 
    elseif ($wiek >= 18 && $wiek < 35) {
        echo "Możesz prowadzić samochód, ale nie możesz być prezydentem.";
    } 
    else {
        echo "Możesz prowadzić samochód i być prezydentem.";
    }
}
?>

</body>
</html>