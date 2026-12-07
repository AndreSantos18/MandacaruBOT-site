<?php
session_start();

include "../utils/ksql.inc";
include "../utils/session/session_man.inc";

if(isset($_SESSION['userEmail']) && isset($_SESSION['profile_role']) && $_SESSION['profile_role'] == "adm") {
    $database = "mandacaru_bot_website_db";
    $table    = "members_tb";
    $connection = KSQL::connect("localhost", "root", "", $database);

    $email = mysqli_real_escape_string($connection, trim($_POST["f_email"] ?? ""));
    $page_return = "crud/search_member.html";

    // email em branco lista todos os membros
    if($email == "") {
        $response = KSQL::get_select_from_response($connection, $table, "ORDER BY name");
    }
    else {
        $response = KSQL::get_select_from_response($connection, $table, "WHERE email='$email'");
    }

    if($response && mysqli_num_rows($response) >= 1) {
        echo "<br/>Membros encontrados:<br/>";
        echo "<table border='1' class='membros__tabela'>";
        echo "<tr><th>Nome</th><th>Email</th><th>Entrada</th><th>Saída</th><th>Situação</th></tr>";
        while($row = mysqli_fetch_assoc($response)) {
            $in = date("d/m/Y", strtotime($row["check_in"]));
            $out = ($row["check_out"] == null) ? "-" : date("d/m/Y", strtotime($row["check_out"]));
            $active = ($row["active"] == 1) ? "Ativo" : "Inativo";
            echo "<tr><td>".htmlspecialchars($row["name"])."</td><td>".htmlspecialchars($row["email"])."</td><td>$in</td><td>$out</td><td>$active</td></tr>";
        }
        echo "</table><br/>";
        echo "<a href='../../html/$page_return'>Nova pesquisa</a>";
    }
    else {
        echo "<br/>Nenhum membro encontrado";
        echo "<a href='../../html/$page_return'>Tentar novamente</a>";
    }

    KSQL::close($connection);
}
else {
    $_SESSION['error'] = "Autenticação de administrador necessária para pesquisar membro";
    header("Location:./autentication_fail.php");
}

?>
