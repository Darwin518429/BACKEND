<?php
/* ============================================================
   VISTA LOGIN
   Variables que arriben del controlador (Login.php):
   ============================================================ */

/** @var array       $errors      errors de cada camp: ['mail' => ..., 'pass' => ...] */
/** @var string|null $error       error general  → notificació vermella */
/** @var string|null $avis        avís           → notificació groga (timeout, captcha) */
/** @var bool        $calCaptcha  true a partir de 3 intents fallits */

$baseUrl = '/Practicas/Backend/pt04_Darwin_Biag';
$errMail = $errors['mail'] ?? '';
$errPass = $errors['pass'] ?? '';
?>
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sessió</title>
    <link href="<?php echo $baseUrl ?>/public/css/global.css" rel="stylesheet">
    <link href="<?php echo $baseUrl ?>/public/css/login.css" rel="stylesheet">
    <!-- Tailwind per a les classes noves (notificació, casella Recorda'm) -->
    <script defer  src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body>
    <?php
    $components = ['idioma', 'login'];
    $url = $baseUrl . "/app/controller/registrarUsuari.php";
    $valor = "Registrar";
    include __DIR__ . "/../layout/headerOriginal.php";
    ?>

    <!-- Notificacions ($error, $avis) -->
    <?php include __DIR__ . "/../layout/notificacions.php"; ?>

    <main id="contingut" tabindex="-1">
        <div class="juntarPanel_img">
            <form class="form_Registrar" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
                <fieldset>
                    <legend>Iniciar sessió</legend>

                    <!-- Email: es conserva el valor i l'error surt al .hint -->
                    <div class="juntarCamps">
                        <label for="email">Email</label>
                        <input id="email" name="emailLog" type="email" autocomplete="email" aria-required="true"
                            aria-describedby="emailHint"
                            value="<?php echo htmlspecialchars($_POST['emailLog'] ?? '') ?>"
                            <?php echo $errMail !== '' ? 'aria-invalid="true"' : '' ?>>
                        <p class="hint <?php echo $errMail !== '' ? 'visible' : '' ?>" id="emailHint"><?php echo htmlspecialchars($errMail) ?></p>
                    </div>

                    <!-- Contrasenya: no es torna a escriure mai (seguretat) -->
                    <div class="juntarCamps">
                        <label for="pass">Contrasenya</label>
                        <input class="campslog" id="pass" name="passLog" type="password" autocomplete="current-password"
                            aria-required="true" aria-describedby="passHint"
                            <?php echo $errPass !== '' ? 'aria-invalid="true"' : '' ?>>
                        <p class="hint <?php echo $errPass !== '' ? 'visible' : '' ?>" id="passHint"><?php echo htmlspecialchars($errPass) ?></p>
                    </div>
                </fieldset>

                <a href="#">Heu oblidat la contrasenya?</a>

                <!-- Recorda'm (Login.php llegeix keep-session).
                     Els "!" fan que ".form_Registrar input" no estiri la casella -->
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="keep-session" class="size-4! p-0! shrink-0 accent-[var(--color-deep-mocha)]">
                    Recorda'm
                </label>

                <!-- reCAPTCHA: només surt a partir de 3 intents fallits ($calCaptcha) -->
                <?php if (!empty($calCaptcha)): ?>
                    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                    <div class="g-recaptcha" data-sitekey="<?php echo RECAPTCHA_SITE_KEY ?>"></div>
                <?php endif; ?>

                <button class="botons" name="btn-enviar" type="submit">Iniciar</button>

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
                <h1 class="titolImatge">Els teus apunts,<br>
                    en un mateix lloc</h1>

                <picture>
                    <source srcset="<?php echo $baseUrl ?>/public/img/login/login.webp" type="image/webp">
                    <img class="imatge" src="<?php echo $baseUrl ?>/public/img/login/login.png" alt="Fulls de paper i un llapis">
                </picture>
            </figure>
        </div>
    </main>

    <footer>
        <p>© 2026 WinDocs · Privacitat · Contacte</p>
    </footer>
</body>

</html>