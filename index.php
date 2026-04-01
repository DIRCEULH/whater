<?php
error_reporting(E_ERROR | E_PARSE);

include("find-weather.php");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags always come first -->
    <meta charset="utf-8">
    <title>Clima Tempo QQ</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-alpha.5/css/bootstrap.min.css" integrity="sha384-AysaV+vQoT3kOAXZkl02PThvDr8HYKPZhNT5h/CXfBThSRXQ6jW5DO2ekP5ViFdi" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="css/weather-teller.css">
    <link rel="icon" href="img/unnamed.png" type="image/x-icon" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js" integrity="sha384-3ceskX3iaEnIogmQchP8opvBy3Mi7Ce34nWjpBIwVTHfGYWQS9jwHDVRnpKKHJg7" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tether/1.3.7/js/tether.min.js" integrity="sha384-XTs3FgkjiBgo8qjEjBk0tGmf3wPrWtA6coPfQDfFEY8AnYJwjalXCiosYRBIBZX8" crossorigin="anonymous"></script>
     <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-alpha.5/js/bootstrap.min.js" integrity="sha384-BLiI7JTZm+JWlgKa0M0kGRpJbF2J8q+qreVrKBC47e3K6BW78kGLrCkeRX6I9RoK" crossorigin="anonymous"></script>
     <script type="text/javascript" src="javascript/weather-teller.js"></script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
        
</head>
<div id="google_translate_element"  style="position:fixed;"></div>

<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: 'en', includedLanguages: 'pt', layout: google.translate.TranslateElement.InlineLayout.HORIZONTAL, multilanguagePage: true}, 'google_translate_element');
}
</script>
  
<body >

<div class="container" id="main-form" style="width:35%; height:auto;margin-top:-0.1px; position:fixed;  box-shadow: 0px 0px 10px white; margin-left:500px;  border-radius:5px; float:left; padding:px; background-color: rgba(0, 0, 0, 0.4); opacity: inherit; color:white;">


 
<img src="img/qq.png" alt="Smiley face" height="75" width="150"> 
    <h1 >Previsão do Tempo</h1><img src="img/unnamed.png" alt="Smiley face" height="50" width="50">

    <form>
        <div class="form-group">
            <label for="city" class="lead">Entre com a sua Cidade</label>
            <input type="text" class="form-control "  name="city" id="city" placeholder="Sao-Borja, Cachoeirinha, Porto-Alegre" title="Sem acentos" >

        </div>
        <button type="submit" class="btn btn-primary">Pesquisar</button><br></br>
    </form>

    <div id="weather">
        <?php
            if(isset($weather) && $weather!=''){
                echo "<h4>". "O Tempo em  ".$_GET['city'].":</h4>";
                echo '<div class="alert alert-info" role="alert">'.$weather.'</div>';
            }
            else if($weather=='' && isset($_GET['city']) ){
                echo '<div class="alert alert-danger" role="alert">Desculpe, a cidade de '.$_GET['city'].' não foi encontrada</div>';

            }
            else if(isset($_GET['city'])){
               echo' <div class="alert alert-danger" role="alert">Digite corretamente</div>';
            }

        ?>

    </div>
	
	
    </div>







<!--<style>
	body{
  background: url('img/tempo.jpg') center center no-repeat fixed; 
  -webkit-background-size: cover;
  -moz-background-size: cover;
  -o-background-size: cover;
  background-size: cover;
}	
 </style>-->
</body>

</html>