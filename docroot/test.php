<?php

// Report all PHP errors
error_reporting(E_ALL);

$url = 'https://api.shatterproofnlp.org/parse-batch';
$raw_text = "charles bronson needs a shovel";
$data  = '[{"id": 0,"text": "' . $raw_text . '"}]';

$data = trim($data);

echo "Testing using [$data]<br/><br/>\n";

$curl = curl_init ( $url ) ;
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, $data );
curl_setopt($curl, CURLOPT_HEADER, false);
curl_setopt($curl, CURLOPT_HTTPHEADER, array("accept: application/json","Content-Type: application/json"));
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_VERBOSE, false);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false); // this is not that great, really should point to a certificate file
curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 30);
curl_setopt($curl, CURLOPT_TIMEOUT, 30);

$result = curl_exec($curl);
$status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
echo "status is " . $status . "<br/>\n";

$result = curl_exec($curl);
print_r($result);
echo "<br/>";
var_dump( curl_error($curl));

?>