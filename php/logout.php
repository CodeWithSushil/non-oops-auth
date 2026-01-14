<?php
session_unset();
session_destroy();

setcookie('user_name', "", time() - (86400 * 30), "/");

header("Location: /login");
exit();

