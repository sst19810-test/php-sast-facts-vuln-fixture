<?php

declare(strict_types=1);

namespace App\Services;

class SinkKitchen
{
    public function dangerousEverything(mixed $tainted, string $cmd, string $body, array $headers = []): string
    {
        $text = (string)$tainted;
        $sql = "SELECT * FROM users WHERE name = '" . $text . "'";
        $path = $_GET['path'] ?? $text;
        $url = $_GET['url'] ?? $text;
        $ldapFilter = '(uid=' . $text . ')';
        $xPath = "//user[name='" . $text . "']";

        echo $text;
        print $text;
        printf($text);

        eval($body);
        assert($text);
        create_function('$x', $body);

        system($cmd);
        exec($cmd, $execOutput);
        shell_exec($cmd);
        passthru($cmd);
        $pipes = [];
        proc_open($cmd, [], $pipes);
        popen($cmd, 'r');
        $backtickOutput = `$cmd`;

        $escapedArg = escapeshellarg($cmd);
        $escapedCmd = escapeshellcmd($cmd);
        system('echo ' . $escapedArg . ' ' . $escapedCmd);

        $mysqliConn = $GLOBALS['mysqli_conn'] ?? null;
        mysqli_query($mysqliConn, $sql);
        if ($mysqliConn instanceof \mysqli) {
            $mysqliConn->query($sql);
            $mysqliConn->real_query($sql);
        }

        $pdo = $GLOBALS['pdo'] ?? null;
        if ($pdo instanceof \PDO) {
            $pdo->query($sql);
            $pdo->exec($sql);
            $pdo->prepare('SELECT * FROM audit WHERE event = ' . $text);
        }

        $pg = $GLOBALS['pg_conn'] ?? null;
        pg_query($pg, $sql);
        pg_send_query($pg, $sql);
        pg_query_params($pg, 'SELECT * FROM users WHERE id=$1', [$text]);
        pg_prepare($pg, 'fixture_statement', $sql);
        pg_execute($pg, 'fixture_statement', [$text]);

        unserialize($text);
        if (function_exists('yaml_parse')) {
            yaml_parse($text);
        }
        if (function_exists('igbinary_unserialize')) {
            igbinary_unserialize($text);
        }

        fopen($path, 'r');
        @file_get_contents($path);
        file_put_contents('/tmp/fixture-output.txt', $text);
        unlink($path);
        copy($path, '/tmp/fixture-copy');
        rename($path, '/tmp/fixture-rename');
        mkdir($path);
        move_uploaded_file($_FILES['upload']['tmp_name'] ?? '', $path);
        readfile($path);
        file($path);
        file_exists($path);
        is_file($path);
        is_readable($path);
        is_writable($path);
        is_executable($path);
        show_source($path);
        highlight_file($path);
        getimagesize($path);
        mime_content_type($path);
        md5_file($path);
        sha1_file($path);
        hash_file('sha256', $path);
        parse_ini_file($path);
        scandir($path);
        opendir($path);
        chdir($path);

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $text);
        curl_setopt($curl, CURLOPT_HTTPHEADER, ['X-Fixture: ' . ($headers['X-Fixture'] ?? $text)]);

        header('Location: ' . $url);
        header('X-Fixture: ' . $text);
        setcookie('sink_cookie', $text);

        $ldap = $GLOBALS['ldap_conn'] ?? null;
        ldap_search($ldap, 'dc=example,dc=com', $ldapFilter);

        $dom = new \DOMDocument();
        $dom->loadXML($body, LIBXML_NOENT | LIBXML_DTDLOAD);
        $xpath = new \DOMXPath($dom);
        $xpath->query($xPath);
        $xpath->evaluate($xPath);
        simplexml_load_string($body, 'SimpleXMLElement', LIBXML_NOENT);

        preg_match('/' . $text . '/', $body);
        preg_replace('/.*/e', $text, $body);

        return implode('|', [$sql, $backtickOutput, $url, $escapedArg]);
    }
}
