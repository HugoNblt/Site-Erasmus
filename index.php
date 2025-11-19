<!DOCTYPE html>
<html lang="fr">
    <head>
        <!-- <link rel="icon" href="images/Github_Logo.svg"></link> -->
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Journal de Bord Erasmus NOBLOT Hugo</title>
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
                <h2>Accueil</h2>
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="actus.php">Posts d'actualité</a></li>
                    <li><a href="galerie.php">Galerie</a></li>
                </ul>
                </div>
                <main class="main">
                    <div class="desktop_flex">
                    <div class="gray">
                        <h2>CONTEXTE</h2>
                        <p class="gray_text">
                            Moi c'est Hugo, un étudiant <br> <span class="blue">en BUT MMI à Troyes.</span> <br><br>
                            Vers Décembre 2024 lorsque tout le monde se posaient la question de l'alternance comme de <span class="green">jeunes adultes responsables</span>, moi j'ai pris une grande décision: <br><br><span class="red">Je vais partir étudier en Finlande...</span><br>
                            <span class="hidephone">
                                <br>
                                Mon voyage commence le 31 Décembre 2025 à 19h ou je prendrais l'avion direction Tampere pour un semestre Erasmus à l'<span class="blue">Université des Sciences Appliquées de Tampere</span>.
                                <br></span>
                        </p>
                    </div>

                    <div class="last_posts">
                        <div class="lp_title">
                            <div>Derniers Posts
                                <a href="actus.php">
                                <svg xmlns="http://www.w3.org/2000/svg" class="arrow" viewBox="0 0 245.65 204.51">
                                <g id="Calque_1-2" data-name="Calque_1">
                                    <path d="M0,93.6c.77-1.65,1.34-3.44,2.36-4.91,2.81-4.05,6.83-5.69,11.74-5.68,29.66.05,59.32.03,88.98.03,23.74,0,47.49,0,71.23,0,.87,0,1.74,0,3.2,0-.92-.96-1.47-1.57-2.05-2.15-16.09-16.13-32.19-32.26-48.29-48.39-7.04-7.06-7.04-14.72,0-21.78,2.2-2.21,4.36-4.46,6.62-6.61,5.74-5.45,13.3-5.49,19.17-.18.41.38.81.77,1.2,1.17,28.83,28.83,57.65,57.68,86.51,86.48,4.2,4.19,6.14,9.01,4.22,14.74-.73,2.18-2.16,4.33-3.8,5.97-29.11,29.23-58.28,58.4-87.48,87.55-6.25,6.24-14.06,6.17-20.37-.02-2.23-2.18-4.43-4.38-6.63-6.6-6.32-6.4-6.33-14.1.07-20.5,16.35-16.33,32.73-32.62,49.11-48.92.62-.62,1.36-1.12,2.04-1.67-.08-.24-.16-.47-.24-.71h-2.63c-52.53,0-105.05-.12-157.58.12-8.69.04-14.7-2.6-17.41-11.16,0-5.6,0-11.19,0-16.79Z"/>
                                </g>
                            </svg>
                            </a> 
                            </div>
                        </div> 
                        <div class="lp_articles">
                        <?php
                        $file = 'admin/articles.json';

                        if (file_exists($file)) {
                            $articles = json_decode(file_get_contents($file), true);
                        } else {
                            echo 'Problème de lecture du fichier .json contenant les articles.';
                        }
                        foreach ($articles as $article) {
                                echo '<div class="actu_title_preview">';
                                    echo '<p>Publié le '.$article['date'] .'</p>';
                                    echo '<h2>'.$article['titre'] . '</h2>';
                                echo '</div>';
                        };
                    ?>  
                    </div>                 
                    </div>
                    </div>
                    <div class="location">
                            <h2>Ou j'étudie</h2>
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2136.5320093501223!2d23.806180913066406!3d61.503772075638345!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x468ed8a8fea5ba37%3A0xfcd8ddab97a3ecf8!2sUniversit%C3%A9%20des%20sciences%20appliqu%C3%A9es%20de%20Tampere!5e1!3m2!1sfr!2sfr!4v1760520632947!5m2!1sfr!2sfr" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    <div class="gray">
                        <h2 class="gray_title">A Propos</h2>
                        <p class="gray_text">
                            Etant dans <span class="blue">une formation axée sur le dev</span>, je trouve pertinent de faire un site à ce sujet. Cela me donne <span class="red">un petit projet</span> à coté des courss et <span class="green">me permet de progresser en développement web</span>.<br><br>
                            Mon voyage Erasmus est aussi l'occasion de <span class="blue">découvrir une nouvelle culture</span>, un nouveau pays et de <span class="red">sortir de ma zone de confort</span>.<br><br>
                            J'espère que ce site vous plaira et n'hésitez pas à me contacter via les réseaux sociaux si vous avez des questions !
                        </p>
                        <div class="footer_socials">
                            <h2>Retrouvez moi sur</h2>
                            <div class="socials_footer">
                                <a href="https://github.com/HugoNblt" target="_blank"><img src="images/Github_Logo.svg" alt="Logo Github"></a>
                                <a href="https://www.linkedin.com/in/hugo-noblot-4b23832aa/" target="_blank"><img src="images/Linkedin_Logo.svg" alt="Logo Linkedin"></a>
                                <a href="https://www.instagram.com/hugo11.05/" target="_blank"><img src="images/Instagram_Logo.png" alt="Logo Instagram"></a>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
            <script src="script.js"></script>
        </body>
        
</html>