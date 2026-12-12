<?php


function crearCookie(string $name, string $valor):void{

setcookie($name, $valor, [
    'expires'  => time() + 60 * 60 * 24 * 30,   // Caduca en 30 dies (0 = al tancar el navegador)
    'path'     => '/',                          // S'envia tota la web 
    'domain'   => '',                           // Nomes a la web on es va crear  (lo más seguro)
    'secure'   => !empty($_SERVER['HTTPS']),    //Nomes per  HTTPS si la web lo tiene (en XAMPP será false)
    'httponly' => true,                         // JavaScript no puede leerla
    'samesite' => 'Strict',                        // Nomes en la propia web 
]);

}


function esborrarCookie(string $name): void
{
    //NOMES AFECTA AL NAVEGADOR NO EN EL SERVIDOR 
    setcookie($name, '', [
        'expires'  => time() - 3600,   // Data passada → el navegador l'esborra
        'path'     => '/',             // El mateix path amb què es va crear
        'domain'   => '',
        'secure'   => !empty($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    unset($_COOKIE[$name]);            // Netejar $_COOKIE en el servidor 
}


//PER PAGINACIO
function llegirCookie(string $name, array $permesos, string $perDefecte): string
{
    if (!isset($_COOKIE[$name])) {
        return $perDefecte;
    }
        //COMRPOVAR VLAORS QUE HAURIA DE TENIR LA COOKIE 

        // in_array(valor, array, estricte);
        //Comprovar un valor dintre del array  estricte = mateix tipus i el contingut tambe 
    if (!in_array($_COOKIE[$name], $permesos, true)) {
        esborrarCookie($name);
        return $perDefecte;
    }

    return $_COOKIE[$name];
}
?>