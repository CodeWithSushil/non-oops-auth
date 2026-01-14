<?php
require_once("./php/auth.php");
require_once("header.php");
?>
    <div class="container">
        <h2 class="txt"> Welcome <?=htmlspecialchars($_SESSION['user_name'])?> !!!</h2>
        <a class="btn" href="/logout">Logout</a>
    </div>
<?php
require_once("footer.php");
?>
