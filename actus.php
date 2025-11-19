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
                    <div class="socials">
                        <a href="https://github.com/HugoNblt" target="_blank"><img src="images/Github_Logo.svg" alt="Logo Github"></a>
                        <a href="https://www.linkedin.com/in/hugo-noblot-4b23832aa/" target="_blank"><img src="images/Linkedin_Logo.svg" alt="Logo Linkedin"></a>
                        <a href="https://www.instagram.com/hugo11.05/" target="_blank"><img src="images/Instagram_Logo.png" alt="Logo Instagram"></a>
                    </div>
                </div>
                <header>
                    <h2>Journal de Bord d'un Francais sous -20°</h2>
                    <h5>Les aventures d'un étudiant parachuté en Finlande</h5>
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