<?php
$date = new DateTime;
echo $date->format('d/m/Y H:i:s') . "<br>";
echo $date->format('Y-m-d H:i:s') . "<br><br>";
afficherDate(time_sleep_until(microtime(true) + 2));

function afficherDate()
{
    $nouvelle_date = new DateTime;
    echo $nouvelle_date->format('d/m/Y H:i:s') . "<br>";
    echo $nouvelle_date->format('Y-m-d H:i:s');
}
