<?php

declare(strict_types=1);

namespace Vendor\Acme;

// Vendor boundary fixture: scanners may choose to classify or suppress this path.
class VendorShim
{
    public function legacyQuery(string $userInput): mixed
    {
        $sql = 'SELECT * FROM vendor_table WHERE value = ' . $userInput;
        mysql_query($sql);
        each([$userInput]);
        return $sql;
    }
}
