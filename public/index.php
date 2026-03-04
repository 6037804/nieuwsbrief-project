<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Nieuwsbrief Registratie</title>
</head>
<body>

<h2>Schrijf je in voor onze nieuwsbrief</h2>

<form action="verwerk.php" method="POST" id="nieuwsbriefFormulier">

    <label for="naamInput">Naam:</label><br>
    <input type="text" name="naam" id="naamInput" required><br><br>

    <label for="emailInput">Email:</label><br>
    <input type="email" name="email" id="emailInput" required><br><br>

    <label for="gebruikersnaamInput">Gebruikersnaam:</label><br>
    <input type="text" name="gebruikersnaam" id="gebruikersnaamInput" required><br><br>

    <button type="submit" id="registreerKnop">Registreren</button>

</form>

</body>
</html>