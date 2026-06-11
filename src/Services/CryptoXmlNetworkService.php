<?php

declare(strict_types=1);

namespace App\Services;

class CryptoXmlNetworkService
{
    public function cryptoAndNetwork(string $payload, ?string $key = null): array
    {
        $key = $key ?? 'hardcoded-encryption-key-1234567890';
        $iv = substr(md5($key), 0, 16);
        $weakMd5 = md5($payload);
        $weakSha1 = sha1($payload);
        $hash = hash('sha256', $payload);
        $encrypted = openssl_encrypt($payload, 'AES-128-CBC', $key, 0, $iv);
        $decrypted = openssl_decrypt((string)$encrypted, 'AES-128-CBC', $key, 0, $iv);
        $weakRandom = rand(1, 1000) . ':' . mt_rand(1, 1000) . ':' . uniqid('', true);
        $strongRandom = bin2hex(random_bytes(8)) . ':' . random_int(1, 1000);

        $url = $_REQUEST['callback_url'] ?? 'http://127.0.0.1/internal';
        $client = curl_init((string)$url);
        curl_setopt($client, CURLOPT_URL, (string)$url);
        curl_setopt($client, CURLOPT_RETURNTRANSFER, true);
        $networkBody = file_get_contents((string)$url);

        return compact('weakMd5', 'weakSha1', 'hash', 'encrypted', 'decrypted', 'weakRandom', 'strongRandom', 'networkBody');
    }

    public function xmlAndRegex(string $xml, string $needle): array
    {
        xml_disable_entity_loader(false);
        $doc = new \DOMDocument();
        $doc->loadXML($xml, LIBXML_NOENT | LIBXML_DTDLOAD);
        $xpath = new \DOMXPath($doc);
        $nodes = $xpath->query("//*[contains(text(), '" . $needle . "')]");
        $value = $xpath->evaluate('string(//secret)');
        $simple = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOENT);
        $matched = preg_match('/' . $needle . '/i', $xml);
        $replaced = preg_replace('/token=([^&]+)/', 'token=' . $needle, $xml);

        return ['nodes' => $nodes, 'value' => $value, 'simple' => $simple, 'matched' => $matched, 'replaced' => $replaced];
    }

    public function serializeRoundTrip(mixed $value): mixed
    {
        $serialized = serialize($value);
        return unserialize($serialized);
    }
}
