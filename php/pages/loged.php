<?php
include "../utils/session/is_loged.inc";

include "../utils/ksql.inc";
include "../utils/user.inc";
include "../utils/session/session_man.inc";

$database = "mandacaru_bot_website_db";
$table    = "users_tb";
$connection = KSQL::connect("localhost", "root", "", $database);

/* echo "<h1>Página inicial</h1>"; */

KSQL::close($connection);
?>

</body>

</html>
