<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin | Site ERASMUS</title>
        <link rel="stylesheet" href="../style.css">
    </head>
        <body>
            <div class="off-screen-menu">
                <ul>
                    <li><a href="../index.php">Accueil</a></li>
                    <li><a href="../actus.php">Posts d'actualité</a></li>
                    <li><a href="../galerie.php">Galerie</a></li>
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
                    <h2>Admin</h2>
                </div>
                <main>
                    <h1>Ajout d'un article</h1>
                     <form method="POST" action="traitement.php">
                        Date (jj/mm/aaaa):<input type="texte" name="date"><br>
                        Titre :<input type="text" name="titre"><br>
                        Texte :<input type="text" name="texte"><br>
                        <input type="submit" name="">
                    </form>
                </main>
            </div>
            <script src="../script.js"></script>
        </body>
</html>