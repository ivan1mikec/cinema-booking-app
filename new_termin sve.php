<html>
	<body>

    <?php 
  $mysqli = mysqli_connect("localhost", "root", "", "cineart");
    
    $idfifi=$_GET['tihi'];
    ?>

    <h1>Novi termin:</h1>
    <form action="action_auto.php" method="GET">
    <input type="hidden" name="action" value="action_novi_termin">
    DATUM: <input type="date" name="datum" ></br>
    VRIJEME: <input type="time" name="vrijeme"></br>
    DVORANA: <input type="radio" name="dvorana" value="30"> Velika dvorana (30 sjedala)<br>
  <input type="radio" name="dvorana" value="20"> Mala dvorana (20 sjedala)<br>
    
    FORMAT: <input type="radio" name="format" value="2D"> 2D<br>
  <input type="radio" name="format" value="3D"> 3D<br>
  
   
    <input type="hidden"  name="idtt" value="<?php print("$idfifi"); ?>">
    <input type="submit" name="unesi" value="Promjeni">
    </form>
	
	</body>
</html>