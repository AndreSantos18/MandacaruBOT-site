<?php
include "../utils/session/session_man.inc";
SessionMan::start();
SessionMan::close();
header("Location:../../index.php");
?>
