<?php

$title      = "De heer";
$surname    = "Van Winteren";
$age        = 33;
$yearsCollecting = 4;

$cars       = 33;
$horses     = 37;
$instruments= 29;

$rarestInstrument     = "gitaar";
$rarestInstrumentAge  = 132;

$favHorseName = "Bensley";
$favHorseAge  = 8;
$favHorseType = "hengst";

$fullName    = "$title $surname";
$objectsList = "$cars auto's, $horses paarden en $instruments zeldzame muziekinstrumenten";

// Voor opdracht 2 – HTML meteen in de variabelen
$iSurname    = "<em>$surname</em>";
$iFullName   = "$title $iSurname";

$objectsListU = "<strong>$cars</strong> <u>auto's</u>, " .
                "<strong>$horses</strong> <u>paarden</u> en " .
                "<strong>$instruments</strong> <u>zeldzame muziekinstrumenten</u>";

$rarestLineU = "Het zeldzaamste instrument in het bezit van $iSurname is een " .
               "<strong>$rarestInstrumentAge</strong> jaar oude <u>$rarestInstrument</u>.";

$favHorseLineU = "Zijn lievelingspaard is <em>$favHorseName</em>, de " .
                 "<strong>$favHorseAge</strong> jarige $favHorseType.";

?>
<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8" />
  <title>Opdracht Van Winteren</title>
</head>
<body>
  <h1>Opdracht Van Winteren</h1>

  <section>
    <h2>Opdracht 1</h2>
    <p>
      <?php
      echo $fullName . ", " . $age . " jaar, verzamelt al " . $yearsCollecting . " jaar bijzondere objecten. ";
      echo $surname . " heeft momenteel " . $objectsList . ". ";
      echo "Het zeldzaamste instrument in het bezit van " . $surname . " is een " . $rarestInstrumentAge . " jaar oude " . $rarestInstrument . ". ";
      echo "Zijn lievelingspaard is " . $favHorseName . ", de " . $favHorseAge . " jarige " . $favHorseType . ".";
      ?>
    </p>
  </section>

  <hr />

  <section>
    <h2>Opdracht 2 met HTML</h2>
    <p>
      <?php
      echo $iFullName . ", <strong>$age</strong> jaar, verzamelt al <strong>$yearsCollecting</strong> jaar bijzondere objecten. ";
      echo $iSurname . " heeft momenteel " . $objectsListU . ". ";
      echo $rarestLineU . " ";
      echo $favHorseLineU;
      ?>
    </p>
  </section>
</body>
</html>
