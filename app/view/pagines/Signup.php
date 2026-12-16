<?php
/* ============================================================
   VISTA REGISTRE
   Variables que arriben del controlador (registrarUsuari.php):
   ============================================================ */

/** @var array       $errors  errors de cada camp: ['nom', 'cognom', 'mail', 'pass', 'pass_2'] */
/** @var string|null $error   error general (correu repetit, BD...) → notificació vermella */

$baseUrl = '/Practicas/Backend/pt04_Darwin_Biag';

// Error de cada camp ('' si no n'hi ha)
$errNom    = $errors['nom'] ?? '';
$errCognom = $errors['cognom'] ?? '';
$errMail   = $errors['mail'] ?? '';
$errPass   = $errors['pass'] ?? '';
$errPass2  = $errors['pass_2'] ?? '';
?>
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar-se</title>
    <link href="<?php echo $baseUrl ?>/public/css/global.css" rel="stylesheet">
    <link href="<?php echo $baseUrl ?>/public/css/sigin.css" rel="stylesheet">
    <!-- Tailwind per a les classes noves (notificació) -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
    <?php
    $components = ['idioma', 'login'];
    $url = $baseUrl . "/app/controller/Login.php";
    $valor = "Inicia sessió";
    include __DIR__ . "/../layout/headerOriginal.php";
    ?>

    <!-- Notificacions ($error) -->
    <?php include __DIR__ . "/../layout/notificacions.php"; ?>

    <main id="contingut" tabindex="-1">
        <div class="juntarPanel_img">
            <form class="form_Registrar" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
                <fieldset>
                    <legend>REGISTRAR</legend>

                    <!-- A cada camp: es conserva el valor i l'error surt al .hint -->
                    <div class="juntarCamps">
                        <label for="nom">Nom</label>
                        <input id="nom" name="nom" type="text" aria-describedby="nomHint"
                            value="<?php echo htmlspecialchars($_POST['nom'] ?? '') ?>"
                            <?php echo $errNom !== '' ? 'aria-invalid="true"' : '' ?>>
                        <p class="hint <?php echo $errNom !== '' ? 'visible' : '' ?>" id="nomHint"><?php echo htmlspecialchars($errNom) ?></p>
                    </div>

                    <div class="juntarCamps">
                        <label for="cognom">Cognom</label>
                        <input id="cognom" name="cognom" type="text" aria-describedby="cognomHint"
                            value="<?php echo htmlspecialchars($_POST['cognom'] ?? '') ?>"
                            <?php echo $errCognom !== '' ? 'aria-invalid="true"' : '' ?>>
                        <p class="hint <?php echo $errCognom !== '' ? 'visible' : '' ?>" id="cognomHint"><?php echo htmlspecialchars($errCognom) ?></p>
                    </div>

                    <div class="juntarCamps">
                        <label for="email">Email</label>
                        <input id="email" name="mail" type="email" autocomplete="email" aria-describedby="emailHint"
                            value="<?php echo htmlspecialchars($_POST['mail'] ?? '') ?>"
                            <?php echo $errMail !== '' ? 'aria-invalid="true"' : '' ?>>
                        <p class="hint <?php echo $errMail !== '' ? 'visible' : '' ?>" id="emailHint"><?php echo htmlspecialchars($errMail) ?></p>
                    </div>

                    <!-- Contrasenyes: no es tornen a escriure mai (seguretat) -->
                    <div class="juntarCamps">
                        <label for="pass">Contrasenya</label>
                        <input id="pass" name="pass" type="password" autocomplete="new-password" aria-describedby="passHint"
                            <?php echo $errPass !== '' ? 'aria-invalid="true"' : '' ?>>
                        <p class="hint <?php echo $errPass !== '' ? 'visible' : '' ?>" id="passHint"><?php echo htmlspecialchars($errPass) ?></p>
                    </div>

                    <div class="juntarCamps">
                        <label for="pass_2">Repetir contrasenya</label>
                        <input id="pass_2" name="pass_2" type="password" autocomplete="new-password" aria-describedby="pass_2Hint"
                            <?php echo $errPass2 !== '' ? 'aria-invalid="true"' : '' ?>>
                        <p class="hint <?php echo $errPass2 !== '' ? 'visible' : '' ?>" id="pass_2Hint"><?php echo htmlspecialchars($errPass2) ?></p>
                    </div>
                </fieldset>

                <button class="botons" name="btn-enviar" type="submit">Registrar</button>

                <div class="separador">
                    <span></span>
                    <p>O AMB</p>
                    <span></span>
                </div>

                <!-- Login social (HybridAuth) -->
                <div class="botonsSocials">
                    <a class="botons" href="<?php echo $baseUrl ?>/app/controller/oauth/google.php">Google</a>
                    <a class="botons" href="<?php echo $baseUrl ?>/app/controller/oauth/github.php">GitHub</a>
                </div>
            </form>

            <figure class="contenidorImatge">
                <h1 class="titolImatge">Comença a crear <br> els teus apunts</h1>

                <picture>
                    <source srcset="<?php echo $baseUrl ?>/public/img/signin/Llapis.webp" type="image/webp">
                    <img class="imatge" src="<?php echo $baseUrl ?>/public/img/signin/Llapis.png" alt="Un llapis escrivint sobre uns fulls">
                </picture>
            </figure>
        </div>
    </main>

    <footer>
        <p>© 2026 WinDocs · Privacitat · Contacte</p>
    </footer>
</body>

</html>