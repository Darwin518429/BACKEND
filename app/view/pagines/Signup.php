<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alta d'usuari</title>
    <link href="/Practicas/Backend/pt04_Darwin_Biag/public/css/global.css" rel="stylesheet">
    <link href="/Practicas/Backend/pt04_Darwin_Biag/public/css/sigin.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
    <?php
    $components = ['idioma','login'];
    $url = "/Practicas/Backend/pt04_Darwin_Biag/app/controller/login.php";
    $valor = "Inicia Sessió";
    include __DIR__ . "/../layout/headerOriginal.php";
    ?>
    <main>
        <div class="juntarPanel_img">
            <form class="form_Registrar" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                <legend>REGISTRAR</legend>
                <div class="juntarCamps">
                    <label for="nom">Nom</label>
                    <input id="nom" type="text" name="nom" value="<?php echo htmlspecialchars($_POST['nom'] ?? ''); ?>">
                    <?php if (isset($errors['nom'])): ?>
                        <p class="error"><?php echo htmlspecialchars($errors['nom']) ?></p>
                    <?php endif; ?>
                </div>
                <div class="juntarCamps">
                    <label for="cog">Cognom</label>
                    <input id="cog" type="text" name="cognom" value="<?php echo htmlspecialchars($_POST['cognom'] ?? ''); ?>">
                    <?php if (isset($errors['cognom'])): ?>
                        <p class="error"><?php echo htmlspecialchars($errors['cognom']) ?></p>
                    <?php endif; ?>
                </div>
                <div class="juntarCamps">
                    <label for="email">Email</label>
                    <input id="email" type="text" name="mail" value="<?php echo htmlspecialchars($_POST['mail'] ?? ''); ?>">
                    <?php if (isset($errors['mail'])): ?>
                        <p class="error"><?php echo htmlspecialchars($errors['mail']) ?></p>
                    <?php endif; ?>
                </div>
                <div class="juntarCamps">
                    <label for="pass">Contrasenya</label>
                    <input id="pass" type="password" name="pass" value="<?php echo htmlspecialchars($_POST['pass'] ?? ''); ?>">
                    <?php if (isset($errors['pass'])): ?>
                        <p class="error"><?php echo htmlspecialchars($errors['pass']) ?></p>
                    <?php endif; ?>
                </div>
                <div class="juntarCamps">
                    <label for="pass_2">Repetir contrasenya</label>
                    <input id="pass_2" name="pass_2" type="password" value="<?php echo htmlspecialchars($_POST['pass_2'] ?? ''); ?>">
                    <?php if (isset($errors['pass_2'])): ?>
                        <p class="error"><?php echo htmlspecialchars($errors['pass_2']) ?></p>
                    <?php endif; ?>
                </div>
                          
                <?php if (isset($errors['general'])): ?>
                        <p class="error"><?php echo htmlspecialchars($errors['general']) ?></p>
                    <?php endif; ?>


                <button class="botons" name='btn-enviar' type="submit">Registrar</button>

                <div class="separador">
                    <span></span>
                    <p>O AMB</p>
                    <span></span>
                </div>
                <a href="/Practicas/Backend/pt04_Darwin_Biag/app/controller/oauth/google.php" class="botons">
    Inicia sessió amb Google
</a>
                <a href="/Practicas/Backend/pt04_Darwin_Biag/app/controller/oauth/github.php" class="botons">GitHub
</a>


            </form>


            <figure class="contenidorImatge">
                <h2 class="titolImatge"> Comença a crear <br> els teus apunts</h2>

                <picture>

                    <!-- ATRIBUT PER CONTROLAER TAMANY media="(max-width:480px)"-->
                    <source srcset="/Practicas/Backend/pt04_Darwin_Biag/public/img/signin/Llapis.png">
                    <!-- IMATGE PRINCIPAL  GRAN -->
                    <img class="imatge" src="/Practicas/Backend/pt04_Darwin_Biag/public/img/signin/Llapis.webp" alt="WEBP FORMAT ICONE LLAPIS">
                </picture>

            </figure>
        </div>
    </main>
    <footer>
        <p>© 2026 WinDocs · Privacitat · Contacte</p>

    </footer>
</body>

</html>