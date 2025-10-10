<?php

$file = 'articles.json';

if (file_exists($file)) {
    $articles = json_decode(file_get_contents($file), true);
    echo 'oui.';
} else {
    echo 'nonononononon existe pas';
}

$date  = htmlspecialchars($_POST['date']);
$titre = htmlspecialchars($_POST['titre']);
$texte = htmlspecialchars($_POST['texte']);

$nouvelArticle = [
    'date'  => $date,
    'titre' => $titre,
    'texte' => $texte
];

$articles[] = $nouvelArticle;

file_put_contents($file, json_encode($articles, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo "<h2>Liste des articles</h2>";
foreach ($articles as $article) {
    echo '<p>'.$article['date'] . '</p>';
    echo '<p>'.$article['titre'] . '</p>';
    echo '<p>'.$article['texte'] . '</p>';
    echo '<br><br>';
};
header('Location: ../actus.php');
?>
