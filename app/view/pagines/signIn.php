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
$url = "/Practicas/Backend/pt04_Darwin_Biag/app/controller/login.php";
$valor = "Inicia Sessió";
include __DIR__ . "/../layout/headersigIn.php";
?>
    <main>
        <div class="juntarPanel_img">
            <form class="form_Registrar" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                <legend>REGISTRAR</legend>
                <div class="juntarCamps">
                    <label for="nom">Nom</label>
                    <input id="nom" type="text" name="nom" value="<?php echo htmlspecialchars($_POST['nom'] ?? ''); ?>" >
                </div>
                <div class="juntarCamps">
                    <label for="cog">Cognom</label>
                    <input id="cog" type="text" name="cognom" value="<?php echo htmlspecialchars($_POST['cognom'] ?? ''); ?>" >
                </div>
                <div class="juntarCamps">
                    <label for="email">Email</label>
                    <input id="email" type="text"  name="mail"  value="<?php echo htmlspecialchars($_POST['mail'] ?? ''); ?>" >
                </div>
                <div class="juntarCamps">
                    <label for="pass">Contrasenya</label>
                    <input id="pass" type="password" name="pass" value="<?php echo htmlspecialchars($_POST['pass'] ?? ''); ?>" >

                </div>
                <div class="juntarCamps">
                    <label for="pass_2">Repetir contrasenya</label>
                    <input id="pass_2" name="pass_2"  type="password" value="<?php echo htmlspecialchars($_POST['pass_2'] ?? ''); ?>" >
                </div>



                <button class="botons"name='btn-enviar' type="submit">Registrar</button>

                <div class="separador">
                    <span></span>
                    <p>O AMB</p>
                    <span></span>
                </div>
                <button class="botons" type="submit">Google</button>
                <button class="botons" type="submit">Git hub</button>
                    
                <?php if (!empty($errors)): ?>
                       <br/> 
                        <ul style="background-color: red;">
                    
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>

                        </ul>
                    <?php endif; ?>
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