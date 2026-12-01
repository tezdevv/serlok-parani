<?php
session_start();

unset(
    $_SESSION["id_client"],
    $_SESSION["client_login"],
    $_SESSION["username"]
);

header("Location: ../common/login-page.html");
exit;
?>