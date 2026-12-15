
<?php
/** @var bool $calCaptcha */
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sessio</title>
    <link href="/Practicas/Backend/pt04_Darwin_Biag/public/css/global.css" rel="stylesheet">
    <link href="/Practicas/Backend/pt04_Darwin_Biag/public/css/login.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!--  CAPTCHA -->
    <script defer src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>

<body>
    <?php
    $components = ['idioma','login'];
    $url = "/Practicas/Backend/pt04_Darwin_Biag/app/controller/registrarUsuari.php";
    $valor = "Registrar";
    include __DIR__ . "/../layout/headerOriginal.php";
    ?>
    <main>
        <div class="juntarPanel_img">
            <form class="form_Registrar" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                <legend>Iniciar sessió</legend>

                <div class="juntarCamps  ">
                    <label for="email">Email</label>
                    <input id="email" name="emailLog" type="email" value="<?php echo htmlspecialchars($_POST['emailLog'] ?? ''); ?>">

                    <?php if (isset($errors['mail'])): ?>
                        <p class="error"><?php echo htmlspecialchars($errors['mail']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="juntarCamps">
                    <label for="pass">Contrasenya</label>
                    <input class="campslog" name="passLog" value="<?php echo htmlspecialchars($_POST['passLog'] ?? ''); ?>" id="pass" type="password">
                    <?php if (isset($errors['pass'])): ?>
                        <p class="pass"><?php echo htmlspecialchars($errors['pass']) ?></p>
                    <?php endif; ?>
                </div>

                <?php if (isset($errors['general'])): ?>
                    <p class="pass"><?php echo htmlspecialchars($errors['general']) ?></p>
                <?php endif; ?>
                
                <a href="#"> Heu oblidat la contrasenya?</a>
               
               
                <label class="flex justify-end items-center gap-2 text-sm">
                     Recorda'm
    <input type="checkbox" name="keep-session" class="accent-[var(--color-deep-mocha)]">
   
</label>
                <!--  CAPTCHA -->
                    <?php if ($calCaptcha): ?>
    <div class="g-recaptcha" data-sitekey="<?php echo RECAPTCHA_SITE_KEY ?>"></div>
<?php endif; ?>
<!--  CAPTCHA -->
                <button class="botons" name='btn-enviar' type="submit">Iniciar</button>

                <div class="separador">
                    <span></span>
                    <p>O AMB</p>
                    <span></span>
                </div>
               <a href="/Practicas/Backend/pt04_Darwin_Biag/app/controller/oauth/google.php" class="botons">
                     Google
                </a>
                <a href="/Practicas/Backend/pt04_Darwin_Biag/app/controller/oauth/github.php" class="botons">GitHub</a>
            </form>


            <figure class="contenidorImatge">
                <h2 class="titolImatge"> Els teus apunts,<br>
                    en un mateix lloc</h2>

                <picture>
                    <!-- ATRIBUT PER CONTROLAER TAMANY media="(max-width:480px)"-->
                    <source srcset="/Practicas/Backend/pt04_Darwin_Biag/public/img/login/login.png">

                    <!-- IMATGE PRINCIPAL  GRAN -->
                    <img class="imatge" src="/Practicas/Backend/pt04_Darwin_Biag/public/img/login/login.webp" alt="WEBP FORMAT ICONE LLAPIS">
                </picture>

            </figure>
        </div>

    </main>
    <footer>
        <p>© 2026 WinDocs · Privacitat · Contacte</p>

    </footer>
</body>

</html>