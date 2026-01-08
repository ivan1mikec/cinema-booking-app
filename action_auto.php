<html>
	<body>

	<?php
    session_start();

if(isset($_GET["action"]) && $_GET["action"]=="brisi_auto_iz_baze") {
    $mysqli = mysqli_connect("localhost", "root", "", "cineart");
    $rezervacija_id = $_GET['rezervacija'];
    $user_id = $_SESSION['id'];
    
    $rezerv_sql = "SELECT * FROM rezervacije WHERE ID = ".$rezervacija_id . " AND USER_ID = " . $user_id;
    $rezerv_result = mysqli_query($mysqli, $rezerv_sql); 
    $rezervacija = mysqli_fetch_assoc($rezerv_result);
    $termin_id = $rezervacija["TERMIN_ID"];

    $sql_update = "UPDATE termin SET MJESTA = MJESTA + 1 WHERE ID = ".$termin_id;
    mysqli_query($mysqli, $sql_update);
    
    $sql = "DELETE FROM rezervacije WHERE ID = " . $rezervacija_id;
    mysqli_query($mysqli, $sql); 
    header("Location: cinema.php");
}
else if (isset($_GET["action"]) && $_GET["action"]=="brisi_slide_iz_baze"){
    $mysqli = mysqli_connect("localhost", "root", "", "cineart");
$kojilink = $_GET['link'];
$srtt = "DELETE FROM slideshow WHERE Id = ".$kojilink;
mysqli_query($mysqli, $srtt); 
header("Location: admin.php");



}
else if (isset($_GET["action"]) && $_GET["action"]=="brisi_usera_iz_baze") {
    $mysqli = mysqli_connect("localhost", "root", "", "cineart");
    $user_id = $_GET['user'];
   
   
    $klk= "SELECT * from rezervacije WHERE USER_ID= ".$user_id;
    $hihi=mysqli_query($mysqli, $klk); 
    while($row = mysqli_fetch_assoc($hihi)) { 
      $koko=  $row['TERMIN_ID'];
      $kak= "UPDATE termin SET MJESTA = MJESTA + 1 WHERE ID = ".$koko;
    $haba=mysqli_query($mysqli, $kak); 
    }
    $sql = "DELETE FROM users WHERE ID = " . $user_id;
    mysqli_query($mysqli, $sql);  
    $srt = "DELETE FROM rezervacije WHERE USER_ID = ".$user_id;
    mysqli_query($mysqli, $srt); 
    header("Location: admin.php");
   
}
else if (isset($_GET["action"]) && $_GET["action"]=="brisi_termin_iz_baze") {
    $mysqli = mysqli_connect("localhost", "root", "", "cineart");
    $termin_id = $_GET['termin'];
    $termin_did = $_GET['ram'];
   
    $sql = "DELETE FROM rezervacije WHERE ID = " . $termin_id;
    mysqli_query($mysqli, $sql); 
    $sii= "UPDATE termin SET MJESTA = MJESTA + 1 WHERE ID = ".$termin_did;
    mysqli_query($mysqli, $sii); 
    header("Location: admin.php");
}
else if (isset($_GET["action"]) && $_GET["action"]=="brisi_termin_iz_filma") {
    $mysqli = mysqli_connect("localhost", "root", "", "cineart");
    $termini = $_GET['ter'];
   
    $sql = "DELETE FROM termin WHERE ID = " . $termini;
    mysqli_query($mysqli, $sql); 
    $sqlp = "DELETE FROM rezervacije WHERE TERMIN_ID = " . $termini;
    mysqli_query($mysqli, $sqlp); 
    header("Location: admin.php");
}


else if(isset($_GET["action"]) && $_GET["action"]=="action_korisnik") {
    // connect na bazu, INSERT...
    $mysqli = mysqli_connect("localhost", "root", "", "cineart");
    $fname = $_GET['firstn'];
    $lname = $_GET['lastn'];
    $emailn = $_GET['email'];
    $pasi = $_GET['passw'];
    
     $sql = "INSERT INTO users (NAME, LASTNAME, EMAIL, PASSWORD, ACCESS) VALUES ('$fname', '$lname', '$emailn','$pasi', 'k')";
    mysqli_query($mysqli, $sql); 
    header("Location: Loginscreen.php");
}
else if(isset($_GET["action"]) && $_GET["action"]=="action_unos_korisnika") {
    // connect na bazu, INSERT...
    $mysqli = mysqli_connect("localhost", "root", "", "cineart");
    $fname = $_GET['nam'];
    $lname = $_GET['lnam'];
    $emailn = $_GET['emaili'];
    $pasi = $_GET['pasi'];
    $privi = $_GET['priv'];
     $sql = "INSERT INTO users (NAME, LASTNAME, EMAIL, PASSWORD, ACCESS) VALUES ('$fname', '$lname', '$emailn','$pasi', '$privi')";
    mysqli_query($mysqli, $sql); 
    header("Location: Admin.php");
}
else if(isset($_GET["action"]) && $_GET["action"]=="action_edit_filmova") {
    // connect na bazu, UPDATE...
    $mysqli = mysqli_connect("localhost", "root", "", "cineart");
    $id = $_GET['id'];
    $naziv = $_GET['naziv'];
    $opis = $_GET['opis'];
    $redatelj = $_GET['redatelj'];
    $uloge = $_GET['uloge'];
    $trajanje = $_GET['trajanje'];
    $zanr = $_GET['zanr'];
    $pocetak = $_GET['pocetak'];
    $slika = $_GET['slika'];

    $sql = "UPDATE filmovi SET NAZIV='$naziv', OPIS='$opis', REDATELJ='$redatelj', ULOGE='$uloge',TRAJANJE='$trajanje',ZANR='$zanr',POCETAK='$pocetak',SLIKA='$slika' WHERE id='$id'";
    mysqli_query($mysqli, $sql);  
    header("Location: admin.php");
}
else if(isset($_GET["action"]) && $_GET["action"]=="action_auto_edit_u_bazi") {
    // connect na bazu, UPDATE...
    $mysqli = mysqli_connect("localhost", "root", "", "cineart");
    $id = $_GET['id'];
    $ime = $_GET['ime'];
    $prezime = $_GET['prezime'];
    $email = $_GET['email'];
    $lozink = $_GET['password'];
    $_SESSION['username']= $ime;
    $_SESSION['password']= $lozink;

    $sql = "UPDATE users SET NAME='$ime', LASTNAME='$prezime', EMAIL='$email', PASSWORD='$lozink' WHERE id='$id'";
    mysqli_query($mysqli, $sql);  
    header("Location: cinema.php");
}
else if(isset($_GET["action"]) && $_GET["action"]=="action_unos_filma") {
    // connect na bazu, UPDATE...
    $mysqli = mysqli_connect("localhost", "root", "", "cineart");
    $naziv = $_GET['naziv'];
    $opis = $_GET['opis'];
    $redatelj = $_GET['redatelj'];
    $uloge = $_GET['uloge'];
    $trajanje = $_GET['trajanje'];
    $zanr = $_GET['zanr'];
    $pocetak = $_GET['pocetak'];
    $slika = $_GET['slika'];
    $sqlar= "INSERT INTO filmovi (NAZIV, OPIS, REDATELJ, ULOGE, TRAJANJE, ZANR, POCETAK, SLIKA) 
    VALUES ('$naziv', '$opis', '$redatelj', '$uloge', '$trajanje', '$zanr', '$pocetak', '$slika')";
    mysqli_query($mysqli, $sqlar);  
    header("Location: admin.php");
}

else if(isset($_GET["action"]) && $_GET["action"]=="action_unos_slide") {
    // connect na bazu, UPDATE...
    $mysqli = mysqli_connect("localhost", "root", "", "cineart");
    $naziv = $_GET['konici'];
    $opis = $_GET['slideslika'];
    
    $sqlar= "INSERT INTO slideshow (slika, link) 
    VALUES ('$opis', '$naziv')";
    mysqli_query($mysqli, $sqlar);  
    header("Location: admin.php");
}



else if(isset($_GET["action"]) && $_GET["action"]=="action_novi_termin") {
    // connect na bazu, UPDATE...
    $mysqli = mysqli_connect("localhost", "root", "", "cineart");
    $dvorana = $_GET['dvorana'];
    $format = $_GET['format'];
    $ffid = $_GET['idtt'];
    $datum = $_GET['datum'];
    $vrijeme = $_GET['vrijeme'];
  
   
    $sqlar= "INSERT INTO termin (FILM_ID, TIME, DATE, MJESTA, FORMAT) 
    VALUES ('$ffid', '$vrijeme', '$datum', '$dvorana', '$format')";
    mysqli_query($mysqli, $sqlar);  
    header("Location: admin.php");
}


if(isset($_POST["rezervacija"])) {
    $mysqli = mysqli_connect("localhost", "root", "", "cineart");
    
    $termin_id = $_POST["termin_id"];
    $user_id = $_SESSION["id"];

    $sql = "INSERT INTO rezervacije (USER_ID, TERMIN_ID) VALUES (".$user_id.", ".$termin_id.")";
    mysqli_query($mysqli, $sql);  

    $sql_u = "UPDATE termin SET MJESTA = MJESTA - 1 WHERE ID = " . $termin_id;
    mysqli_query($mysqli, $sql_u);  

    header("Location: cinema.php");
}
	?>
	
	</body>
</html>
