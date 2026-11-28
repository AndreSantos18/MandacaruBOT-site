<?php
session_start();

include "../utils/session/session_man.inc";

if(isset($_SESSION['error'])) {
  echo "<br/>ERRO: ".SessionMan::get_error()."<br/>";
}
else {
  echo "<br/>Erro desconhecido<br/>";
}

echo "<a href='../../index.html'>Voltar para a página inicial</a>"

?>
