<?php
session_start();


$mysqli = mysqli_connect("localhost", "root", "", "cineart");
// Check connection
if (mysqli_connect_errno())
  {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
  }
else
    {
      if(isset($_POST["username"], $_POST["password"])) 
    {     

       
       
           
        
}
?>

<!DOCTYPE html>

<html>
<title>CineArt™ New Title</title>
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
        min-height:100vh;
        flex-direction: column;
        margin: 0;
        background-image: url('dark.jpg' );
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
        background-color: white;
        
        height: 82vh;
        width:50vh;
        margin-top:10vh;
        margin-left:80vh;
        padding-top:10px;
        
        margin-bottom: 15.5vh;
        border-radius: 10px;
        
        
    }
    input[type=text], select {
  width: 80%;
  padding: 10px 25px;
  
 align-content: center;
  margin:5px;
  display: inline-block;
  border: 1px solid #ccc;
  border-radius: 4px;
  box-sizing: border-box;
}
input[type=submit] {
  width: 100%;
  background-color: rgb(117, 134, 182);
  color: black;
  padding: 14px 20px;
  margin-left:10px;
  
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

input[type=submit]:hover {
  background-color: #0c398d;
}


input[type=submit] {
  width: 80%;
  background-color: rgb(175, 186, 204);
  color: black;
  padding: 14px 20px;
  margin: 8px 0;
  margin-left:43px;
  margin-top:15px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}
    .p1{
        position:relative;
        color:gray;
        left:535px;
        top:-20px;
        font-size:13px; 
        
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
        height: 35.5vh;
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
        
       
    }

    
    .myprofile2 {
         height:40vh;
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
     .k1 {
        background-color: #2f4f4f;
        color: white
        
    }
    .k2 {
        background-color: gray;
        color: white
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
    input[type=text], select {
  width: 95%;
  padding: 12px 20px 5px;
  margin: 8px 10px;
  align-items: center;
  display: inline-block;
  border: 1px solid #ccc;
  border-radius: 4px;
  padding-left: 20px;
  padding-left: 10px;
  box-sizing: border-box;
}
input[type=number], select {
  width: 20%;
  padding: 5px ;
  margin: 8px 10px;
  align-items: center;
  display: inline-block;
  border: 1px solid #ccc;
  border-radius: 4px;
  padding-left: 20px;
  padding-left: 10px;
  box-sizing: border-box;
}
input[type=email], select {
  width: 95%;
  padding: 12px 20px 5px;
  margin: 8px 10px;
  align-items: center;
  display: inline-block;
  border: 1px solid #ccc;
  border-radius: 4px;
  padding-left: 20px;
  padding-left: 10px;
  box-sizing: border-box;
}
input[type=password], select {
  width: 95%;
  
  width: 95%;
  padding: 12px 20px 5px;
  margin: 8px 10px;
  align-items: center;
  display: inline-block;
  border: 1px solid #ccc;
  border-radius: 4px;
  padding-left: 20px;
  padding-left: 10px;
  box-sizing: border-box;
}
input[type=submit] {
  width: 80%;
  
  background-color: #4D636F;
  
  color: white;
  padding: 14px 20px;
  margin: 8px 45px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}
a:link, a:visited {
    background-color: #4D636F;
  color: white;
  padding: 10px 50px;
  margin: 1px 140px;
  margin-left:147px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
}

a:hover, a:active {
  background-color: #3A4B53;
}
input[type=submit]:hover {
  background-color: #3A4B53;
}
.w3-input {
      
      width: 30px;
  padding: 12px 20px 5px;
  margin: 8px 10px;
  align-items: center;
  display: inline-block;
  border: 1px solid #ccc;
  border-radius: 4px;
  padding-left: 20px;
  padding-left: 10px;
  box-sizing: border-box;


    }
</style>
<body>
        <article>
        <?php 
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

    ?>
                <div class="sredina1">
                <center>   <img src="pop.jpg" width="80"  />  <p class="mps"></br>Edit filma</p></center> 
                <hr />  
                <?php 
   
   ?>
    
   
    <form action="action_auto.php" method="GET">
    <input type="hidden" name="action" value="action_edit_filmova">
    &nbsp NAZIV: <input type="text" name="naziv" value="<?php print("$naziv"); ?>"></br>
    &nbsp OPIS FILMA: <input type="text" name="opis" value="<?php print("$opis"); ?>"></br>
    &nbsp REDATELJ: <input type="text" name="redatelj" value="<?php print("$redatelj"); ?>"></br>
    &nbsp ULOGE: <input type="text" name="uloge" value="<?php print("$uloge"); ?>"></br>
    &nbsp TRAJANJE: <input type="number"   name="trajanje" value="<?php print("$trajanje"); ?>"> min</br>
    &nbsp ZANR: <input type="text" name="zanr" value="<?php print("$zanr"); ?>" ></br>
    &nbsp POCETAK: &nbsp &nbsp &nbsp <input type="date" name="pocetak" value="<?php print("$pocetak"); ?>"></br>
     </br> &nbsp SLIKA:&nbsp&nbsp &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type="file" name="slika" value="<?php print("$slika"); ?>"></br>
    <input type="hidden"  name="id" value="<?php print("$id"); ?>">
    <input type="submit" name="unesi" value="Promjeni">
    </form>
     
   <?php 
    
    

   ?>

       
            
        </div>
    </article>
    <footer>
            <div class="flex-container2">
    
                    <center><img src="ftf.png" height="105px"/></center> <br />
                    <giv> REZERVACIJE ULAZNICA i PODRŠKA: 060 32 32 33 KONTAKT KROZ MAIL:CINEART@GMAIL.COM</giv>
    
                   
    
                
                
                </div>
               
    
            </div>
        </footer>

</body>


</html>
<?php
}
?>