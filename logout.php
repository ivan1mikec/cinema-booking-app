<?php
  session_start();
     // micanje svih vrijednosti sesije
  session_unset();
     // uništavanje sesije
  session_destroy();
     // redirekcija na index.php stranicu
  header("location: Loginscreen.php");
?>
