<?php

//1. Tout le jeu vit dans app/index.php (vous pouvez y inclure d'autres fichiers).
//2. Le coup se joue avec un formulaire en POST vers index.php.
//3. Le nombre d'allumettes que vous retirez arrive dans le champ take.
//4. Le nombre d'allumettes restantes avant votre coup arrive dans un champ caché remaining.
//5. Le lien « Rejouer » mène à index.php sans données POST.

require_once 'inc/page.inc.php';

$page = new HTMLPage('Le jeu des allumettes');

// À vous de jouer : le jeu se construit ici.
$allumette;

$allumette = 21;

//partie qui fonctionne pas :

function remove1match (int $allumette){
    $allumette - 1 === $allumette
}

//fin de la partie qui ne fonctionne pas
// Je vais pleurer



$html = <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Le jeu des allumettes</title>
</head>
<body>
    <h1>Le jeux des allumettes</h1> 
    <h2>Les règles du jeu :</h2>
    <p>La partie commence avec 21 allumettes, et c'est vous qui commencez. <br> 
        À votre tour, vous retirez 1, 2 ou 3 allumettes, jamais plus qu'il n'en reste <br>
        Ensuite, PHP joue : il retire lui aussi 1 à 3 allumettes, au hasard. Celui qui prend la <br>
        dernière allumette a perdu.
    </p>
    <br>
    <h4>Nombre d'allumettes restantes : $allumette</h4>

    <form action="form.php" method="POST">
        <label for="takematch">Prendre des allumettes (1, 2 ou 3)</label>
        <input id="takematch" type="select">

        <input id="submid" name="submit" type="submit">
    </form>
</body>
</html>
HTML;

echo $page->render();
echo $html;
