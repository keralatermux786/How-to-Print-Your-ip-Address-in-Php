<?php
echo "Welcome Back"."\n";

//echo file_get_contents("http://ip-api.com/json");
$data = json_decode(file_get_contents("http://ip-api.com/json"),true);
$ip = $data["query"];
$country = $data["country"];
$city = $data["city"];
$timezone = $data["timezone"];

print $ip." | ".$country." | ".$city." | ".$timezone."\n";
?>
