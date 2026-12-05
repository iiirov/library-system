<?php

$url = 'http://127.0.0.1:8000/soap/library';
$client = new SoapClient(null, ['location' => $url, 'uri' => $url, 'trace' => true]);

function pretty(string $xml): string
{
    $dom = new DOMDocument();
    $dom->preserveWhiteSpace = false;
    $dom->formatOutput = true;
    $dom->loadXML($xml);
    return $dom->saveXML();
}

$result = $client->getBookAvailability('9781000000000');
echo "=== SOAP REQUEST ===\n" . pretty($client->__getLastRequest()) . "\n";
echo "=== SOAP RESPONSE ===\n" . pretty($client->__getLastResponse()) . "\n";
print_r($result);