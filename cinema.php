<?php
session_start();
$mysqli = mysqli_connect("localhost", "root", "", "cineart");
?>

<!DOCTYPE html>

<html>
<title>CineArt™</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://www.w3schools.com/lib/w3-theme-blue-grey.css">
<link rel='stylesheet' href='https://fonts.googleapis.com/css?family=Open+Sans'>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link href="https://fonts.googleapis.com/css?family=Quicksand:300,500" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Archivo+Black|Judson:400,700" rel="stylesheet">
<style>
    * { /* selects all elements */
        box-sizing: border-box;
    }

    body {
        display: flex;
        min-height:222vh;
        flex-direction: column;
        margin: 0;
        background-image: url('background.jpg' );
        background-repeat:no-repeat;
        background-color:black;
        
    }

    #main {
        display: flex;
        flex: 1;
        
    }

    #main > article {
            max-width: 41.75%;
           
           
            order: 2;
            flex: 1;
            
     }

     #main > nav {
            max-width: 26%;
            
            order: 3;
            flex: 1;
      }

    #main > aside {
          
            order: 2;
            flex: 1;
            max-width: 32.25%;
     }

    

    header, footer {
        background: #4D636F;
        
    }
    
    

    footer {
        height: 14.1vh;
    }


    .myprofile {
        height: 33.5vh;
       
        font-family: Arial;

    }
   

    .slika {
        position: relative;
        top: -20px;
        left: -20px;
        background-position: 0px 0px;
        width: 339px;
        height: 37px;
        background-image: url("slike/slika5.gif");
    }
    .slika:HOVER {
            background-position: -342px 0px;
            width: 339px;
            height: 37px;
            background-image: url("slike/slika5.gif");
     }


    .slika1 {
        position: relative;
        top: -20px;
        left: -20px;
        background-position: 0px 0px;
        width: 339px;
        height: 37px;
        background-image: url("slike/slika6.gif");
    }
    .slika1:HOVER {
            background-position: -342px 0px;
            width: 339px;
            height: 37px;
            background-image: url("slike/slika6.gif");
     }


    .slika2 {
        position: relative;
        top: -20px;
        left: -20px;
        background-position: 0px 0px;
        width: 339px;
        height: 37px;
        background-image: url("slike/slika7.gif");
    }

    .slika2:HOVER {
            background-position: -342px 0px;
            width: 339px;
            height: 37px;
            background-image: url("slike/slika7.gif");
     }


    
    #main > aside > div2 {
        background-color: white;
        margin-top: 25px;
        margin-bottom: 20px;
        margin-left: 265px;
        margin-right: 10px;
        padding: 20px;
        font-size: 30px;
        max-width: 60%;
    }
    .myprofile3 {
        height: 14vh;
        font-family: Arial;
        border-radius: 10px;
    }
    #main > aside > div > p3 {
       font-size: 14.4px;
       text-align: right;
    }
   
    .k5 {
        background-color: #4e6969;
        color: white
    }
    .k6 {
        background-color: #669999;
        color: white
    }
    .k7 {
        background-color: #85adad;
        color: white
    }
    .k8 {
        background-color: #a3c2c2;
        color: black
    }
    .k9 {
        background-color: #abc7c7;
        color: black
    }
    .k10 {
        background-color: #d1e0e0;
        color: black
    }
    .k11 {
        background-color: #e8f0f0;
        color: black
    }

    #main > article > div {
        background-color: white;
        margin-top: 25px;
        margin-bottom: 20px;
        margin-left: 10px;
        margin-right: 10px;
        padding: 20px;
        font-size: 15px;
        max-width: 100%;
       
        
    }
    .sredina {
        color: gray;
        height: 19vh;
        border-radius: 10px;
    }
    .slika3 {
        position: relative;
        background-position: 0px 0px;
        width: 83px;
        height: 38px;
        background-image: url("slike/slika8.gif");
    }
    .slika3:HOVER {
        background-position: -83px 0px;
        width: 83px;
        height: 38px;
        background-image: url("slike/slika8.gif");
    }
    .sredina1 {
        color: black;
        position: relative;
        height: 60vh;
        border-radius: 10px;
        
    }
    .p1{
        position:relative;
        color:gray;
        left:535px;
        top:-20px;
        font-size:13px; 
        
    }
    .pp{
        position:fixed;
        color:black;
        font-variant: small-caps; 
           
        right:-40px;
        bottom: -30px;
        background-color: rgb(175, 199, 231);
        margin: 50px;
      
        
    }
    .pc{
        position:relative;
        color:red;
        font-variant: small-caps; 
           font-weight: bold;
        right:50px;
        bottom: -20px;
      
        margin: 50px;
      
        
    }
    .pp:hover{
        position:relative;
        text-decoration:underline;
        color:black;
        font-variant: small-caps; 
       
        background-color: rgb(175, 199, 231);
        margin: 50px;
      
        
    }
    .slika4{
        display:inline-block;
        max-height:46%;
        max-width:50%;
    }
    .slika5 {
        background-position: 0px 0px;
        width:82px;
        height:38px;
        background-image: url("slike/slika9.gif");
    }
    .slika5:hover {
            background-position: -82px 0px;
            width: 82px;
            height: 38px;
            background-image: url("slike/slika9.gif");
    }
    .slika6 {
        background-position: 0px 0px;
        width: 124px;
        height: 38px;
        background-image: url("slike/slika10.gif");
    }

    .slika6:hover {
            background-position: -124px 0px;
            width: 124px;
            height: 38px;
            background-image: url("slike/slika10.gif");
    }
    .sredina2 {
        color: black;
        height: 30.5vh;
        border-radius: 10px;
    }
    .p2{
        position:relative;
        color:gray;
        left:520px;
        top:-20px;
        font-size:13px; 
        
    }
    .sredina3 {
        color: black;
        height: 93vh;
        border-radius: 10px;
    }
    .p3 {
        position: relative;
        color: gray;
        left: 513px;
        top: -20px;
        font-size: 13px;
    }
    .resize{
        width:735px;
        max-height:100%;
        
    }
    #main > nav > div {
        background-color: white;
        margin-top: 25px;
        margin-bottom: 20px;
        margin-left: 10px;
        margin-right: 10px;
        
        font-size: 13px;
        max-width: 60%;
        
    }
    .nav1 {
        height: 90vh;
        margin:30px;
   }
    .resize1{
        max-height:100%;
        max-width:100%;
    }
    .bolded{
        font-weight:bold;
    }
    .slika7 {
        background-position: 0px 0px;
        width: 196px;
        height: 38px;
        background-image: url("slike/slika11.gif");
    }
    .slika7:hover {
            background-position: -196px 0px;
            width: 196px;
            height: 38px;
            background-image: url("slike/slika11.gif");
    }
    .slika7:active {
            background-position: -392px 0px;
            width: 198px;
            height: 40px;
            background-image: url("slike/slika11.gif");
    }
    .nav2{
        height:48vh;
    }
    .slika8 {
        background-position: 0px 0px;
        width: 98px;
        height: 38px;
        background-image: url("slike/slika12.gif");
    }
    .slika8:hover {
        background-position: -98px 0px;
        width: 98px;
        height: 38px;
        background-image: url("slike/slika12.gif");
    }
    .slika8:active{
        background-position: -196px 0px;
        width:99px;
        height:40px;
        background-image: url("slike/slika12.gif");
    }
    .slika9 {
        background-position: 0px 0px;
        width: 98px;
        height: 38px;
        background-image: url("slike/slika13.gif");
    }
    .slika9:hover {
        background-position: -98px 0px;
        width: 98px;
        height: 38px;
        background-image: url("slike/slika13.gif");
    }

    .slika9:active {
        background-position: -196px 0px;
        width: 99px;
        height: 40px;
        background-image: url("slike/slika13.gif");
    }
    .nav3{
        height:11vh;
    }
    .p6{
        font-size:15px;
        padding:5px;
    }
    .nav4{
        height:16vh;
    }

    .slike1 {
        background-position:0,0;
        width: 13.9vh;
        height: 5.6vh;
        background-image: url("slike/1.2.png");
    }
        .slike1:HOVER {
            background-position: 0,0;
            width: 13.9vh;
            height: 5.6vh;
            background-image: url("slike/1.3.png");
        }
   
    .slike2 {
        width: 7vh;
        height: 5.6vh;
        background-image: url("slike/1fa-globe.png");
    }
    .slike2:HOVER {
        width: 7vh;
        height: 5.6vh;
        background-image: url("slike/globcrni.png");
    }
    .slike3 {
        width: 7vh;
        height: 5.6vh;
        background-image: url("slike/4fa-user.png");
    }
    .slike3:HOVER {
        width: 7vh;
        height: 5.6vh;
        background-image: url("slike/b4.png");
    }
  

    .slike4 {
        width: 7vh;
        height: 5.6vh;
        background-image: url("slike/1fa-envelope.png");
    }
    .slike4:HOVER {
        width: 7vh;
        height: 5.6vh;
        background-image: url("slike/b3.png");
    }
    .slike5 {
        width: 7vh;
        height: 5.6vh;
        background-image: url("slike/belliconwhite.png");
    }
    .slike5:HOVER {
        width: 7vh;
        height: 5.6vh;
        background-image: url("slike/b2.png");
    }
    .flex-container {
        display: flex;
        background-color: #4D636F;
    }

        .flex-container > div {
            margin: 0px;
            padding: 6px;
            padding-top:10px;
            text-align: center;
            height: 5.6vh;
            width: 30vh;
            font-size: 20px;
            font-family: "Impact", Charcoal, sans-serif;
        }

            .flex-container > div:hover {
                background-color: white
            }

        .flex-container > miv {
            background-color: #3A4B53;
            margin: 0px;
            font-family: "Impact", Charcoal, sans-serif;
         
            padding:9px;
            height: 5.6vh;
            width: 40vh;
            text-align: center;
            color: black;
            font-size: 25px;
        }
        .flex-container > giv:hover {
                background-color: white
            }
            .flex-container > miv:hover {
                background-color: #CCCCCC;
                color: #3A4B53;
            }
        .flex-container > giv {
            margin: 0px;
            font-family: "Impact", Charcoal, sans-serif;
            text-align: center;
            
            padding:6px;
            padding-top: 10px;
            margin-left: 1000px;
            padding-right: 1px;
            height: 5.6vh;
            width: 30vh;
            font-size: 20px;
        }

    .flex-container2 {
        display: flex;
        flex-direction: column;
        font-size: large;
        color: white;
    }

        .flex-container2 > div {
           
            padding-left: 15px;
            padding-top:10px;
            font-family: Arial, Helvetica, sans-serif;
            width: 100%;
        }

        .flex-container2 > giv {
            height: 5.6vh;
            width: 100%;
            font-size: 15px;
            padding-top: 15px;
            padding-left: 15px;
            font-family: Arial, Helvetica, sans-serif;
            background-color: #3A4B53;
        }
    .pozicija{
        position:relative;
        left:1475px;
        top:10px;
    }
    a:link{
        text-decoration: none;



    }
    .ps
    {
        font-family:"Arial", Helvetica, sans-serif ;
        font-weight: bold;  
        text-align: left;
        font-size: 20px;    
 }
 .pss
    {
        font-family:"Arial", Helvetica, sans-serif ;
          
        text-align: left;
        font-size: 15px;    

    }
    .pss1
    {
        font-family:"Arial", Helvetica, sans-serif ;
          
        text-align: left;
        font-size: 18px;    

    }
    .psg
    {
        font-family:"Arial", Helvetica, sans-serif ;
          
        text-align: right;
        font-size: 15px;    

    }
    #main > aside > div >p{
        margin:0;
        text-align:center;
        
    }
    #main > aside > div > p1 {
        margin: 0;
        position:relative;
       
    }

    
    .myprofile2 {
         height:40vh;
         overflow:scroll;
    }
    #main > aside > div {
                background-color: white;
                margin-top: 25px;
                margin-bottom: 20px;
                margin-left: 265px;
                margin-right: 10px;
                padding: 20px;
                opacity: 100%;
                max-width: 60%;
                
     }
     .pg {
        background-color: #2f4f4f;
        color: white;
        border-radius:6px;
        
    }
     .k1 {
        background-color: #2f4f4f;
        color: white;
       padding-left:2px;
 padding-right:2px;
 border-radius:15px;
 margin-top:2px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
        
    }
    .k2 {
        background-color: gray;
        color: white;
       padding-left:2px;
 padding-right:2px;
 border-radius:15px;
 margin-top:2px;
  text-align: centre;
  text-decoration: none;
  display: inline-block;
    }
    .k3 {
        background-color: red;
        color: white
    }
    .k4 {
        background-color: #4e6969;
        color: white
    }
    .mps
    {
        font-family:"Arial", Helvetica, sans-serif ;
        display:inline;
        font-size: 35px;  
        font-weight: bold;        

    }
    .gps
    {
        font-family:"Arial", Helvetica, sans-serif ;
        display:inline;
        text-align: center;
        font-size: 20px;  
        font-weight: bold;        

    }
    .par {
	
        position:relative;
        color:black;
        font-variant: small-caps; 
           font-weight: bold;
        right:-220px;
        bottom: -18px;
        background-color: rgb(175, 199, 231);
        margin: 50px;
	
	border-width: 7px;
	border-style: groove;
	border-block: gray;
	


	
	
}

.kiki {
 font-weight: bold;   
 padding-top: -5px;
}

.dym{  background-color: gray;
  color: white;
  padding: 30px 20px;
  margin: 3px 800px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
   
     
       margin:20px 800px;
       margin-top:20px;
 
 border-radius:5px;
 
  text-align: centre;
  text-decoration: none;
  display: inline-block;



}
input[type=button], input[type=submit], input[type=reset] {
  background-color:  #4D636F;
  border: none;
  position: absolute;
  top:88%;
  left: 78%;
  color: white;
  border-radius: 8px;
  padding: 13px 32px;
  text-decoration: none;
  margin:10px;
  cursor: pointer;
}
input[type=button], input[type=submit]:hover, input[type=reset]:hover {
  background-color: #3A4B53;
  
}
.par:hover {
	
    position:relative;
    color:black;
    font-variant: small-caps; 
       font-weight: bold;
    right:-220px;
    bottom: -18px;
    background-color: rgb(175, 199, 231);
    margin: 50px;

border-width: 7px;
border-style: ridge;
border-block: gray;
}
.pii {
  background-color: #4D636F;
  color: white;
 
 
 padding-left:2px;
 padding-right:2px;
 border-radius:15px;
 margin-top:2px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
}
.one {
    background-color: #4D636F;
  color: white;
  padding: 14px 25px;
  margin: 3px 800px;
  text-align: center;
  text-decoration: none;
  display: inline-block;

}
 .pg {
  background-color: #4D636F;
  
  color: white;
  padding: px;
  margin-left: 87px;
  margin-top: 20px;

  text-align: center;
  text-decoration: none;
  display: inline-block;
}

 .pg:hover{
  background-color: #3A4B53;
}

* {box-sizing:border-box}



</style>


<body onload="startaj(1);">
<?php 
    if(isset($_SESSION['username'])) { 
        $rt=$_SESSION["username"];
        $rp=$_SESSION["password"];
      
        
        $sqlu = "SELECT * FROM users WHERE NAME = '".$rt."' AND PASSWORD='".$rp."'"; 
        
       
        $result = mysqli_query($mysqli, $sqlu);
        

    
    ?>

    <header>
        <div class="flex-container">
            <miv> CineArt </miv>
            <div> FILMOVI </div>
            <div> LOKACIJE</div>
            <div> IMDB </div>
            <div>USKORO </div>
            <giv> <a href="logout.php">ODJAVA</a></giv>
        </div>
    </header>
    <div id="main">
        <aside>
            <div class="myprofile">
                <p class="kiki">
                    Moj Profil<br/>
                    <img style = "padding-top: 5px" src="icon.png" width="70" height="70" />
                    <hr />
                </p>
                <p1>
                <?php    
                while($row = mysqli_fetch_assoc($result)) { 
                   
                    ?>
                    <p1 class="pii">ID</p1> <?php 
                    print(": {$row['ID']}");
                    $bibi=$row['ID'];
                    print("</br>");?>
                   
                  <?php ?>
                   <p1 class="pii">Ime </p1> <?php
                    print(": {$row['NAME']}");
                    print("</br>"); ?>
                    <p1 class="pii">Prezime </p1> <?php 
                    print(": {$row['LASTNAME']}");
                    print("</br>");
                    ?>
                    <p1 class="pii">Email</p1> <?php 
                    print(": {$row['EMAIL']}");
                    print("</br>");
                    ?>
                    <p1 class="pii">Lozinka</p1> <?php 
                    print(": {$row['PASSWORD']}");
                  ?> <p1 class="pg"> <?php  print("<td><a href='edit_profil.php?id={$row['ID']}&ime={$row['NAME']}&prezime={$row['LASTNAME']}&email={$row['EMAIL']}&password={$row['PASSWORD']}'?>Promjeni podatke</a></td>");
                   ?> </p1> <?php
                  print("<td><form action='action_auto.php' method='GET'> 
                    <input type='hidden' name='id' value='{$row['ID']}'> 
                   
                  
                    </form></td>");

                    }
                    ?>
                 
                    
                </p1>
                
            </div>


            <div class="myprofile2">
                <p1 class="ps"> Rezervirani filmovi: </p1> </br>
                <hr/>
               <?php
                $sql3 = "SELECT * FROM rezervacije WHERE USER_ID = '".$bibi."'"; 
                    
       
                $rezz = mysqli_query($mysqli, $sql3);
                while($row1 = mysqli_fetch_assoc($rezz)){
                    $rezervacija_id = $row1['ID'];
                    $termin_id = $row1['TERMIN_ID'];

                    $sql_termin = "SELECT * FROM termin WHERE ID = $termin_id";
                    $rez_termin = mysqli_query($mysqli, $sql_termin);
                    $termin = mysqli_fetch_assoc($rez_termin);

                    $film_id = $termin["FILM_ID"];

                    $sql_film = "SELECT * FROM filmovi WHERE ID = $film_id";
                    $rez_film = mysqli_query($mysqli, $sql_film);
                    $film = mysqli_fetch_assoc($rez_film);
                    $klasic = $termin["FORMAT"] == "2D" ? "k2" : "k1"; ?>
                    <p3 class="<?php echo $klasic; ?>">
                   <?php echo $film["NAZIV"] . " (".$termin["FORMAT"].")"; ?>
                     <?php
                    echo '<a href="action_auto.php?action=brisi_auto_iz_baze&rezervacija= '.$rezervacija_id.'"><img src="xtx.png" class="desno" height="27" width="20" /></a>';
                    echo "<br/>";
                    echo "Datum i vrijeme: ";
                    echo $termin["DATE"] . " " . $termin["TIME"];
                     ?>
                </p3><br/> <?php
                   
                    echo "<br/>";
                    
                   
                }
                ?>
            </div>


           
        </aside>




        <article>

        <style>
.mySlides {display:none}
.w3-left, .w3-right, .w3-badge {cursor:pointer}
.w3-badge {height:13px;width:13px;padding:0}
</style>

<script>
var slideIndex = 1;
var intervall;

showDivs(slideIndex);

function startaj(bb){
showDivs(bb);
 intervall = setInterval(plusDiv, 5000);

}

function plusDiv() {
  showDivs(slideIndex += 1);
}

function plusDivs(n) {
  showDivs(slideIndex += n);
  clearInterval(intervall);
}

function currentDiv(n) {
  showDivs(slideIndex = n);
  clearInterval(intervall);
}

function showDivs(n) {
  var i;
  var x = document.getElementsByClassName("mySlides");
  var dots = document.getElementsByClassName("demo");
  if (n > x.length) {slideIndex = 1}
  if (n < 1) {slideIndex = x.length}
  for (i = 0; i < x.length; i++) {
    x[i].style.display = "none";  
  }
  for (i = 0; i < dots.length; i++) {
    dots[i].className = dots[i].className.replace(" w3-white", "");
  }
  x[slideIndex-1].style.display = "block";  
  dots[slideIndex-1].className += " w3-white";
}
</script>


<?php   $sqlup = "SELECT * FROM slideshow";
            $result = mysqli_query($mysqli, $sqlup); ?>
            
            <div class="w3-content w3-display-container" style="max-width:800px">
<?php
            while($slide = mysqli_fetch_assoc($result)) { 
?>

  <a href = <?php echo $slide['link'] ?> ><img class="mySlides" src="<?php echo $slide['slika'] ?>" style="width:100%"> </a>

  <?php } ?>
  <div class="w3-center w3-container w3-section w3-large w3-text-white w3-display-bottommiddle" style="width:100%">
    <div class="w3-left w3-hover-text-khaki" onclick="plusDivs(-1)">&#10094;</div>
    <div class="w3-right w3-hover-text-khaki" onclick="plusDivs(1)">&#10095;</div>
    
<?php 

$result = mysqli_query($mysqli, $sqlup);
$brojslajda = 1;
while($slide = mysqli_fetch_assoc($result)) { 

?>

    <span class="w3-badge demo w3-border w3-transparent w3-hover-white" onclick="currentDiv(<?php echo $brojslajda ?>)"></span>
   <?php
$brojslajda++; } ?>
  </div>
</div>






            <?php
            $sql = "SELECT * FROM filmovi";
            $result = mysqli_query($mysqli, $sql);

            while($row = mysqli_fetch_assoc($result)) { 

                $id=$row["ID"];
                $naziv=$row["NAZIV"];
                $opis=$row["OPIS"];
                $redatelj=$row["REDATELJ"];
                $uloge=$row["ULOGE"];
                $trajanje=$row["TRAJANJE"];
                $zanr=$row["ZANR"];
                $pocetak=$row["POCETAK"];
                $slika=$row["SLIKA"];

                ?>

                    <div class="sredina1">
                        <img src="<?php echo $slika; ?>" width="80" height="120" />  <p class="mps">&nbsp;<?php echo $naziv; ?></p>
               
                        <hr />
                        <?php echo $opis; ?>
                        <br /><br />
                        <p1 class="pii"> REDATELJ </p1>:<?php echo $redatelj; ?>  |   <p1 class="pii"> ŽANR </p1>: <?php echo $zanr; ?>
                        </br>
                        <p1 class="pii"> ULOGE </p1>: <?php echo $uloge; ?>
                        <br />
                        <p1 class="pii"> TRAJANJE FILMA: </p1>: <?php echo $trajanje; ?> minuta  </br>
                        <p1 class="pii"> POČETAK PRIKAZIVANJA </p1>: <?php echo $pocetak; ?>  <br />
                        <hr />
                        Termini: </br>

                        <?php
                        $sql_termini = "SELECT * FROM termin WHERE FILM_ID = $id";
                        $res_ter = mysqli_query($mysqli, $sql_termini);

                        echo "<form action='action_auto.php' method='POST'>";

                        while($rowt = mysqli_fetch_assoc($res_ter)) { 
                            $id_ter = $rowt["ID"];
                            $time = $rowt["TIME"];
                            $date = $rowt["DATE"];
                            $mjesta = $rowt["MJESTA"];
                            $format = $rowt["FORMAT"];

                            $klasa = $format == "2D" ? "k2" : "k1";

                        ?>

                        <p3 class="<?php echo $klasa; ?>">
                            <?php echo $date . " " . $time . " (".$mjesta.") [".$format."]"; ?>
                            <input type="radio" name="termin_id" value="<?php echo $id_ter; ?>">
                        </p3><br/>
                       
                        <?php
                        }

                        echo "<input type='submit' value='Rezerviraj' name='rezervacija'>";
                        echo "</form>";
                        ?>
                    </div>

                <?php
            }

            ?>
           
            <!--<div class="sredina1">
                <img src="tp.jpg" width="80" height="120" />  <p class="mps">&nbsp;Terminator: Dark Fate</p>
               
                <hr />
                Prošlo je 35 godina od prikazivanja prvog Terminatora, a u novom nastavku gledamo legende iz prvog filma. Serijal se vraća korijenima, ali ima i suvremenu senzibilnost baziranu na kolektivnoj anksioznosti oko umjetne inteligencije.
                <br /><br />
                REDATELJ: Tim Miller  |  ŽANR: akcija, avantura, SF
            </br>
ULOGE: Linda Hamilton, Mackenzie Davis, Edward Furlong, Arnold Schwarzenegger
                <br />
                TRAJANJE FILMA: 128 minuta  |  GODINA: 2019  |  DRŽAVA: SAD </br>
POČETAK PRIKAZIVANJA: 31.10.2019  <br />
        <hr />
        Termini: </br>
        <p1 class="pss"> Petak &nbsp; &nbsp; &nbsp;&nbsp;<p3 class="k2">&nbsp;09:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;13:00&nbsp;</p3>&nbsp;<p3 class="k3">&nbsp;16:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;19:00&nbsp;</p3>&nbsp;<p3 class="k2">&nbsp;22:00&nbsp;</p3></p1> </br>
        <p1 class="pss"> Subota &nbsp; &nbsp;&nbsp;<p3 class="k1">&nbsp;09:00&nbsp;</p3>&nbsp;<p3 class="k3">&nbsp;13:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;16:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;19:00&nbsp;</p3>&nbsp;<p3 class="k3">&nbsp;22:00&nbsp;</p3></p1> </br>
        <p1 class="pss"> Nedjelja &nbsp;&nbsp;<p3 class="k3">&nbsp;09:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;13:00&nbsp;</p3>&nbsp;<p3 class="k2">&nbsp;16:00&nbsp;</p3>&nbsp;<p3 class="k2">&nbsp;19:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;22:00&nbsp;</p3></p1> </br>
            <p1 class="pc">broj slobodnih mjesta: 21</p1>
            <p1 class="par"> rezerviraj </p1>
        
    </div>
            <div class="sredina1">
                <img src="bwp.jpg" width="80" height="120" />  <p class="mps">&nbsp;Black Widow</p>
               
                <hr />
                Following the events of Captain America: Civil War (2016), Natasha Romanoff finds herself alone and forced to confront her past.

                <br /><br />
                REDATELJ: Cate Shortland |  ŽANR: akcija, avantura, SF
            </br>
ULOGE: Scarlett Johansson, David Harbour, Florence Pugh, Rachel Weisz 
                <br />
                TRAJANJE FILMA: 140 minuta  |  GODINA: 2020  |  DRŽAVA: SAD </br>
POČETAK PRIKAZIVANJA: 1.5.2020  <br />
        <hr />
        Termini: </br>
        <p1 class="pss"> Petak &nbsp; &nbsp; &nbsp;&nbsp;<p3 class="k2">&nbsp;09:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;13:00&nbsp;</p3>&nbsp;<p3 class="k3">&nbsp;16:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;19:00&nbsp;</p3>&nbsp;<p3 class="k2">&nbsp;22:00&nbsp;</p3></p1> </br>
        <p1 class="pss"> Subota &nbsp; &nbsp;&nbsp;<p3 class="k1">&nbsp;09:00&nbsp;</p3>&nbsp;<p3 class="k3">&nbsp;13:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;16:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;19:00&nbsp;</p3>&nbsp;<p3 class="k3">&nbsp;22:00&nbsp;</p3></p1> </br>
        <p1 class="pss"> Nedjelja &nbsp;&nbsp;<p3 class="k3">&nbsp;09:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;13:00&nbsp;</p3>&nbsp;<p3 class="k2">&nbsp;16:00&nbsp;</p3>&nbsp;<p3 class="k2">&nbsp;19:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;22:00&nbsp;</p3></p1> </br>
        <p1 class="pc">broj slobodnih mjesta: 30</p1>
        <p1 class="par"> rezerviraj </p1>
            </div>
            <div class="sredina1">
                <img src="swp.jpg" width="80" height="120" />  <p class="mps">&nbsp;Star Wars:The Rise Of Skywalker</p>
               
                <hr />
                Produkcijska kuća Lucasfilm i redatelj J.J. Abrams ponovno udružuju snage kako bi gledatelje diljem svijeta odveli na epsko putovanje u udaljenu galaksiju uz novi, deveti film Ratovi zvijezda: Uspon Skywalkera. 
                <br /><br />
                REDATELJ: J.J. Abrams  |  ŽANR: akcija, avantura, SF
            </br>
            ULOGE: Daisy Ridley, Adam Driver, Mark Hamill

                <br />
                TRAJANJE FILMA: 141 minuta  |  GODINA: 2019  |  DRŽAVA: SAD </br>
POČETAK PRIKAZIVANJA: 19.12.2019  <br />
        <hr />
        Termini: </br>
        <p1 class="pss"> Petak &nbsp; &nbsp; &nbsp;&nbsp;<p3 class="k2">&nbsp;09:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;13:00&nbsp;</p3>&nbsp;<p3 class="k3">&nbsp;16:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;19:00&nbsp;</p3>&nbsp;<p3 class="k2">&nbsp;22:00&nbsp;</p3></p1> </br>
        <p1 class="pss"> Subota &nbsp; &nbsp;&nbsp;<p3 class="k1">&nbsp;09:00&nbsp;</p3>&nbsp;<p3 class="k3">&nbsp;13:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;16:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;19:00&nbsp;</p3>&nbsp;<p3 class="k3">&nbsp;22:00&nbsp;</p3></p1> </br>
        <p1 class="pss"> Nedjelja &nbsp;&nbsp;<p3 class="k3">&nbsp;09:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;13:00&nbsp;</p3>&nbsp;<p3 class="k2">&nbsp;16:00&nbsp;</p3>&nbsp;<p3 class="k2">&nbsp;19:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;22:00&nbsp;</p3></p1> </br>
        <p1 class="pc">broj slobodnih mjesta: 19</p1>
        <p1 class="par"> rezerviraj </p1>
            </div>
            <div class="sredina1">
                <img src="dsp.jpg" width="80" height="120" />  <p class="mps">&nbsp;Doctor Sleep</p>
               
                <hr />
                Doktor Sleep, odnosno dječak Danny Torrance iz Isijavanja, u ovom je filmu četrdesetogodišnjak koji pati od istih demona, alkoholizma i nasilja koji su opsjedali i njegovog oca.
            </br></br>
                REDATELJ: Mike Flanagan  |  ŽANR: horor
            </br>
            ULOGE: Ewan McGregor, Rebecca Ferguson, Zahn McClarnon
                <br />
                TRAJANJE FILMA: 152 minuta  |  GODINA: 2019  |  DRŽAVA: SAD   </br>
                POČETAK PRIKAZIVANJA: 07.11.2019  <br />
        <hr />
        Termini: </br>
        <p1 class="pss"> Petak &nbsp; &nbsp; &nbsp;&nbsp;<p3 class="k2">&nbsp;09:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;13:00&nbsp;</p3>&nbsp;<p3 class="k3">&nbsp;16:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;19:00&nbsp;</p3>&nbsp;<p3 class="k2">&nbsp;22:00&nbsp;</p3></p1> </br>
        <p1 class="pss"> Subota &nbsp; &nbsp;&nbsp;<p3 class="k1">&nbsp;09:00&nbsp;</p3>&nbsp;<p3 class="k3">&nbsp;13:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;16:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;19:00&nbsp;</p3>&nbsp;<p3 class="k3">&nbsp;22:00&nbsp;</p3></p1> </br>
        <p1 class="pss"> Nedjelja &nbsp;&nbsp;<p3 class="k3">&nbsp;09:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;13:00&nbsp;</p3>&nbsp;<p3 class="k2">&nbsp;16:00&nbsp;</p3>&nbsp;<p3 class="k2">&nbsp;19:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;22:00&nbsp;</p3></p1> </br>
        <p1 class="pc">broj slobodnih mjesta: 21</p1>
        <p1 class="par"> rezerviraj </p1>
            </div>
            <div class="sredina1">
                <img src="007p.jpg" width="80" height="120" />  <p class="mps">&nbsp;007: No Time To Die</p>
               
                <hr />
                James Bond has left active service when his friend, the CIA officer Felix Leiter, enlists his help in the search for a missing scientist.              <br /><br />
                REDATELJ: Cary Joji Fukunaga  |  ŽANR: akcija, drama
            </br>
ULOGE: Daniel Craig, Rami Malek, Ana de Armas
                <br />
                TRAJANJE FILMA: 130 minuta  |  GODINA: 2020  |  DRŽAVA: SAD </br>
POČETAK PRIKAZIVANJA: 4.4.2020  <br />
        <hr />
        Termini: </br>
        <p1 class="pss"> Petak &nbsp; &nbsp; &nbsp;&nbsp;<p3 class="k2">&nbsp;09:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;13:00&nbsp;</p3>&nbsp;<p3 class="k3">&nbsp;16:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;19:00&nbsp;</p3>&nbsp;<p3 class="k2">&nbsp;22:00&nbsp;</p3></p1> </br>
        <p1 class="pss"> Subota &nbsp; &nbsp;&nbsp;<p3 class="k1">&nbsp;09:00&nbsp;</p3>&nbsp;<p3 class="k3">&nbsp;13:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;16:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;19:00&nbsp;</p3>&nbsp;<p3 class="k3">&nbsp;22:00&nbsp;</p3></p1> </br>
        <p1 class="pss"> Nedjelja &nbsp;&nbsp;<p3 class="k3">&nbsp;09:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;13:00&nbsp;</p3>&nbsp;<p3 class="k2">&nbsp;16:00&nbsp;</p3>&nbsp;<p3 class="k2">&nbsp;19:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;22:00&nbsp;</p3></p1> </br>
        <p1 class="pc">broj slobodnih mjesta: 15</p1>
        <p1 class="par"> rezerviraj </p1>
            </div>
            <div class="sredina1">
                <img src="mmp.png" width="80" height="120" />  <p class="mps">&nbsp;Marriage Story</p>
               
                <hr />
                Charlie Barber (Adam Driver) is a successful theater director in New York City. His theater company is currently producing a play that stars his wife Nicole (Scarlett Johansson), a former teen film actress.               <br /><br />
                REDATELJ: Noar Baumback  |  ŽANR: drama
            </br>
ULOGE: Scarlett Johansson, Adam Driver, Laura Dern, Alan Alda
                <br />
                TRAJANJE FILMA: 136 minuta  |  GODINA: 2019  |  DRŽAVA: SAD </br>
POČETAK PRIKAZIVANJA: 29.8.2019  <br />
        <hr />
        Termini: </br>
        <p1 class="pss"> Petak &nbsp; &nbsp; &nbsp;&nbsp;<p3 class="k2">&nbsp;09:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;13:00&nbsp;</p3>&nbsp;<p3 class="k3">&nbsp;16:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;19:00&nbsp;</p3>&nbsp;<p3 class="k2">&nbsp;22:00&nbsp;</p3></p1> </br>
        <p1 class="pss"> Subota &nbsp; &nbsp;&nbsp;<p3 class="k1">&nbsp;09:00&nbsp;</p3>&nbsp;<p3 class="k3">&nbsp;13:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;16:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;19:00&nbsp;</p3>&nbsp;<p3 class="k3">&nbsp;22:00&nbsp;</p3></p1> </br>
        <p1 class="pss"> Nedjelja &nbsp;&nbsp;<p3 class="k3">&nbsp;09:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;13:00&nbsp;</p3>&nbsp;<p3 class="k2">&nbsp;16:00&nbsp;</p3>&nbsp;<p3 class="k2">&nbsp;19:00&nbsp;</p3>&nbsp;<p3 class="k1">&nbsp;22:00&nbsp;</p3></p1> </br>
        <p1 class="pc">broj slobodnih mjesta: 13</p1>
        <p1 class="par"> rezerviraj </p1>
            </div>-->
           
        </article>



        <nav>
        <div class="nav1">
          <div>  <center><p class="gps">Festivali</p></center> </div>
          <div>  <img src="f2.jpg" width="297px" /></div>
          <div>  <img src="f1.jpg" width="297px" /></div>
          <div>  <img src="f3.jpg" width="297px" /></div>
          <div>  <img src="f4.jpg" width="297px" /></div>
          <div>  <img src="f5.jpg" width="297px" /></div>
          
        </div>
        <div class="nav2">
                <p class="gps">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Nadolazeći filmovi</p>
            <div></div><img src="ump.png" height="422px" /></div>
        </div>
       
        </nav>

    </div>
    <footer>
        <div class="flex-container2">

                <center><img src="ftf.png" height="105px"/></center> <br />
                <giv> REZERVACIJE ULAZNICA i PODRŠKA: 060 32 32 33 KONTAKT KROZ MAIL:CINEART@GMAIL.COM</giv>

               

            
            
            </div>
           

        </div>
    </footer>
    <?php  
    } 
   
    else {

        ?>
         
        <p class="dym">Nisi prijavljen, moraš se 
                        logirati! </p> <br/>
        <a class="one" href="Loginscreen.php">Logiraj se</a>
       
     <?php 
    }
    ?>

</body>


</html>