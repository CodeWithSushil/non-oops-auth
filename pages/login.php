<?php
require_once("./php/guest.php");
require("header.php");
?>

    <div class="container">
        <h2>Login Page</h2>
        <form action="/login" method="post">
            <div class="mb-3">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" placeholder="Email" required="">
            </div>
<div class="mb-3">
            <label for="password">Password</label>
            <input type="password" name="password" id="password"
            placeholder="Password" required="">
            </div>
            <button type="submit" name="login">Login</button>
<a class="right" href="/register">Register</a>
        </form>
    </div>
    <?php
    require_once("footer.php");
    ?>