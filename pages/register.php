<?php 
require_once(APP_ROOT.'/php/guest.php');
require_once("header.php");
?>
    <div class="container">
        <h2>Register Page</h2>
        <form action="/register" method="post">
            <div class="mb-3">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" placeholder="Full Name" required="">
            </div>
            <div class="mb-3">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" placeholder="Email" required="">
            </div>
<div class="mb-3">
            <label for="password">Password</label>
            <input type="password" name="password" id="password"
            placeholder="Password" required="">
            </div>
            <button type="submit" name="register">Register</button>
<a class="right" href="/login">Login</a>
        </form>
    </div>
    <?php
    require_once("footer.php");
    ?>