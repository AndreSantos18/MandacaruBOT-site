<?php
include "./utils/is_cooked.inc";

include "./utils/ksql.inc";
include "./utils/user.inc";
include "./utils/cookie_cooker.inc";

$database = "mandacaru_bot_website_db";
$table    = "users_tb";
$connection = KSQL::connect("localhost", "root", "", $database);

/* echo "<h1>Página inicial</h1>"; */

KSQL::close($connection);
?>

</body>

</html>
