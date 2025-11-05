<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Actualités | Site ERASMUS</title>
        <link rel="stylesheet" href="style.css">
    </head>
        <body>
            <div class="off-screen-menu">
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="actus.php">Posts d'actualité</a></li>
                    <li><a href="galerie.php">Galerie</a></li>
                </ul>
            </div>
            <div class="body_wrapper">
                <div class="sidebar">
                    <div class="ham-menu">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
                <header>
                    <h2>Journal de Bord Erasmus</h2>
                </header>
                <div class="titrePage_container">
                <h2>Actualités</h2>
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="actus.php">Posts d'actualité</a></li>
                    <li><a href="galerie.php">Galerie</a></li>
                </ul>
                </div>
                <main class="articles">
                    <?php
                        $file = 'admin/articles.json';

                        if (file_exists($file)) {
                            $articles = json_decode(file_get_contents($file), true);
                        } else {
                            echo 'Problème de lecture du fichier .json contenant les articles.';
                        }

                        foreach ($articles as $article) {
                            echo '<div class="actu">';
                                echo '<div class="actu_title">';
                                    echo '<p>Publié le '.$article['date'] .'</p>';
                                    echo '<h2>'.$article['titre'] . '</h2>';
                                echo '</div>';
                                echo '<p class="actu_text">'.$article['texte'] . '</p>';
                            echo '</div>';
                        };
                    ?>
                </main>
            <script src="script.js"></script>
        </body>
</html>