<?php
/* ============================================================
   VISTA LOGIN (disseny nou: pagines/logIn.html)
   - Classes i estructura: les del teu disseny, sense canvis.
   - [BACKEND] = el que he afegit o adaptat per al PHP.
   - El controlador (Login.php) NO canvia.
   ============================================================ */

/** @var array $errors      ['mail' => ..., 'pass' => ..., 'general' => ...] */
/** @var bool  $calCaptcha  true a partir de 3 intents fallits */

// [BACKEND] Ruta base i errors per camp ('' si no n'hi ha)
$baseUrl    = '/Practicas/Backend/pt04_Darwin_Biag';
$errMail    = $errors['mail'] ?? '';
$errPass    = $errors['pass'] ?? '';
$errGeneral = $errors['general'] ?? '';
?>
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sessio</title>
    <link href="<?php echo $baseUrl ?>/public/css/global.css" rel="stylesheet">
    <link href="<?php echo $baseUrl ?>/public/css/login.css" rel="stylesheet">
    <!-- [BACKEND] reCAPTCHA -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>

<body>
    <?php
    $components = ['idioma', 'login'];
    $url = "/Practicas/Backend/pt04_Darwin_Biag/app/controller/registrarUsuari.php";
    $valor = "Registrar";
    include __DIR__ . "/../layout/headerOriginal.php";
    ?>

    <main id="contingut" tabindex="-1">
        <div class="juntarPanel_img">
            <!-- [BACKEND] envia al mateix controlador per POST -->
            <form class="form_Registrar" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
                <fieldset>
                    <legend>Iniciar sessió</legend>
                    <div class="juntarCamps">
                        <label for="email">Email</label>
                        <!-- [BACKEND] name="emailLog" + valor conservat + error al .hint -->
                        <input id="email" name="emailLog" type="email" autocomplete="email" aria-required="true"
                            aria-describedby="emailHint"
                            value="<?php echo htmlspecialchars($_POST['emailLog'] ?? '') ?>"
                            <?php echo $errMail !== '' ? 'aria-invalid="true"' : '' ?>>
                        <p class="hint <?php echo $errMail !== '' ? 'visible' : '' ?>" id="emailHint"><?php echo htmlspecialchars($errMail) ?></p>
                    </div>
                    <div class="juntarCamps">
                        <label for="pass">Contrasenya</label>
                        <!-- [BACKEND] name="passLog" + error al .hint (la contrasenya no es torna a escriure) -->
                        <input class="campslog" id="pass" name="passLog" type="password" autocomplete="current-password"
                            aria-required="true" aria-describedby="passHint"
                            <?php echo $errPass !== '' ? 'aria-invalid="true"' : '' ?>>
                        <p class="hint <?php echo $errPass !== '' ? 'visible' : '' ?>" id="passHint"><?php echo htmlspecialchars($errPass) ?></p>
                    </div>
                </fieldset>

                <!-- [BACKEND] error general (credencials, BD, timeout, login social...) -->
                <?php if ($errGeneral !== ''): ?>
                    <p class="hint visible" role="alert"><?php echo htmlspecialchars($errGeneral) ?></p>
                <?php endif; ?>

                <a href="#">Heu oblidat la contrasenya?</a>

                <!-- [BACKEND] Recorda'm (Login.php llegeix keep-session).
                     Els "!" fan que ".form_Registrar input" no estiri la casella -->
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="keep-session" class="size-4! p-0! shrink-0 accent-[var(--color-deep-mocha)]">
                    Recorda'm
                </label>

                <!-- [BACKEND] reCAPTCHA a partir de 3 intents fallits -->
                <?php if (!empty($calCaptcha)): ?>
                    <div class="g-recaptcha" data-sitekey="<?php echo RECAPTCHA_SITE_KEY ?>"></div>
                <?php endif; ?>

                <!-- [BACKEND] name="btn-enviar" (el que comprova Login.php) -->
                <button class="botons" name="btn-enviar" type="submit">Iniciar</button>

                <div class="separador">
                    <span></span>
                    <p>O AMB</p>
                    <span></span>
                </div>
                <div class="botonsSocials">
                    <!-- [BACKEND] login social -->
                    <a class="botons" href="<?php echo $baseUrl ?>/app/controller/oauth/google.php">Google</a>
                    <a class="botons" href="<?php echo $baseUrl ?>/app/controller/oauth/github.php">Git hub</a>
                </div>
            </form>

            <figure class="contenidorImatge">
                <h1 class="titolImatge">Els teus apunts,<br>
                    en un mateix lloc</h1>

                <picture>
                    <!-- [BACKEND] rutes absolutes -->
                    <source srcset="<?php echo $baseUrl ?>/public/img/login/login.webp" type="image/webp">
                    <img class="imatge" src="<?php echo $baseUrl ?>/public/img/login/login.png" alt="ICONE LLAPIS">
                </picture>
            </figure>
        </div>
    </main>

    <footer>
        <p>© 2026 WinDocs · Privacitat · Contacte</p>
    </footer>
</body>

</html>
