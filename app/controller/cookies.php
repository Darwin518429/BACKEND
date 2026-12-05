<?php
function crearCookie(string $k, string $valor):int{
try{
 $num =    (int)$valor;
setcookie($k, $valor, time() + 3600);

return  $num;
}
catch(Error $e){
echo "<script> console.log({$e}) </script>";
return 5; // per defecte
}
}



function esborrarCookie(string $nom): void
{
    setcookie($nom, '', time() - 3600, '/');
}
?>