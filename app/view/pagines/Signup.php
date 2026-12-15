<?php
/* ============================================================
   VISTA REGISTRE (nova interfície)
   - Classes i estructura: les del teu disseny (pagines/signUp.html).
   - [BACKEND] = el que he afegit o adaptat per al PHP.

   Variables del controlador (registrarUsuari.php), les de sempre:
   ============================================================ */

/** @var array $errors  ['nom', 'cognom', 'mail', 'pass', 'pass_2', 'general'] */

// [BACKEND] Ruta base i funció petita per no repetir el mateix codi a cada camp
$baseUrl = '/Practicas/Backend/pt04_Darwin_Biag';
$errors  = $errors ?? [];

// Retorna l'error d'un camp o '' si no n'hi ha
function errCamp(array $errors, string $camp): string
{
    return $errors[$camp] ?? '';
}
?>
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alta d'usuari</title>
    <!-- [BACKEND] rutes absolutes (abans ../public/...) -->
    <link href="<?php echo $baseUrl ?>/public/css/global.css" rel="stylesheet">
    <link href="<?php echo $baseUrl ?>/public/css/sigin.css" rel="stylesheet">
</head>

<body>
    <?php
    $components = ['idioma', 'login'];
    $url = "/Practicas/Backend/pt04_Darwin_Biag/app/controller/Login.php";
    $valor = "Inicia sessió";
    include __DIR__ . "/../layout/headerOriginal.php";
    ?>

    <main id="contingut" tabindex="-1">
        <div class="juntarPanel_img">
            <!-- [BACKEND] action al mateix controlador i method="post" -->
            <form class="form_Registrar" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
                <fieldset>
                    <legend>REGISTRAR</legend>

                    <!-- [BACKEND] a cada camp: name (el que llegeix el controlador), valor conservat,
                         aria-invalid i l'error del servidor dins el .hint -->
                    <div class="juntarCamps">
                        <label for="nom">Nom</label>
                        <input id="nom" name="nom" type="text" aria-describedby="nomHint"
                            value="<?php echo htmlspecialchars($_POST['nom'] ?? '') ?>"
                            <?php echo errCamp($errors, 'nom') !== '' ? 'aria-invalid="true"' : '' ?>>
                        <p class="hint <?php echo errCamp($errors, 'nom') !== '' ? 'visible' : '' ?>" id="nomHint"><?php echo htmlspecialchars(errCamp($errors, 'nom')) ?></p>
                    </div>
                    <div class="juntarCamps">
                        <label for="cognom">Cognom</label>
                        <input id="cognom" name="cognom" type="text" aria-describedby="cognomHint"
                            value="<?php echo htmlspecialchars($_POST['cognom'] ?? '') ?>"
                            <?php echo errCamp($errors, 'cognom') !== '' ? 'aria-invalid="true"' : '' ?>>
                        <p class="hint <?php echo errCamp($errors, 'cognom') !== '' ? 'visible' : '' ?>" id="cognomHint"><?php echo htmlspecialchars(errCamp($errors, 'cognom')) ?></p>
                    </div>
                    <div class="juntarCamps">
                        <label for="email">Email</label>
                        <!-- [BACKEND] name="mail" (el que llegeix registrarUsuari.php) -->
                        <input id="email" name="mail" type="email" aria-describedby="emailHint"
                            value="<?php echo htmlspecialchars($_POST['mail'] ?? '') ?>"
                            <?php echo errCamp($errors, 'mail') !== '' ? 'aria-invalid="true"' : '' ?>>
                        <p class="hint <?php echo errCamp($errors, 'mail') !== '' ? 'visible' : '' ?>" id="emailHint"><?php echo htmlspecialchars(errCamp($errors, 'mail')) ?></p>
                    </div>
                    <div class="juntarCamps">
                        <label for="pass">Contrasenya</label>
                        <!-- [BACKEND] les contrasenyes NO es tornen a escriure (seguretat) -->
                        <input id="pass" name="pass" type="password" aria-describedby="passHint"
                            <?php echo errCamp($errors, 'pass') !== '' ? 'aria-invalid="true"' : '' ?>>
                        <p class="hint <?php echo errCamp($errors, 'pass') !== '' ? 'visible' : '' ?>" id="passHint"><?php echo htmlspecialchars(errCamp($errors, 'pass')) ?></p>
                    </div>
                    <div class="juntarCamps">
                        <label for="pass_2">Repetir contrasenya</label>
                        <input id="pass_2" name="pass_2" type="password" aria-describedby="pass_2Hint"
                            <?php echo errCamp($errors, 'pass_2') !== '' ? 'aria-invalid="true"' : '' ?>>
                        <p class="hint <?php echo errCamp($errors, 'pass_2') !== '' ? 'visible' : '' ?>" id="pass_2Hint"><?php echo htmlspecialchars(errCamp($errors, 'pass_2')) ?></p>
                    </div>
                    <!-- [/BACKEND] -->
                </fieldset>

                <!-- [BACKEND] Error general (correu repetit, BD...) -->
                <?php if (errCamp($errors, 'general') !== ''): ?>
                    <p class="hint visible" role="alert"><?php echo htmlspecialchars(errCamp($errors, 'general')) ?></p>
                <?php endif; ?>

                <!-- [BACKEND] name="btn-enviar" (el que comprova registrarUsuari.php) -->
                <button class="botons" name="btn-enviar" type="submit">Registrar</button>

                <div class="separador">
                    <span></span>
                    <p>O AMB</p>
                    <span></span>
                </div>

                <div class="botonsSocials">
                    <!-- [BACKEND] enllaços a HybridAuth -->
                    <a class="botons" href="<?php echo $baseUrl ?>/app/controller/oauth/google.php">Google</a>
                    <a class="botons" href="<?php echo $baseUrl ?>/app/controller/oauth/github.php">Git hub</a>
                </div>
            </form>

            <figure class="contenidorImatge">
                <h1 class="titolImatge">Comença a crear <br> els teus apunts</h1>

                <picture>
                    <source srcset="<?php echo $baseUrl ?>/public/img/signin/Llapis.webp" type="image/webp">
                    <img class="imatge" src="<?php echo $baseUrl ?>/public/img/signin/Llapis.png" alt="IMATGE LLAPIS I PAPER">
                </picture>
            </figure>
        </div>
    </main>

    <footer>
        <p>© 2026 WinDocs · Privacitat · Contacte</p>
    </footer>
</body>

</html>
