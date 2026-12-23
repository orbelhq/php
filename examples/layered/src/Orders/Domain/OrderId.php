<?php

declare(strict_types=1);

namespace App\Orders\Domain;

/**
 * The id of an order, a UUID (RFC 9562, version 4) that it has before it is stored.
 */
final class OrderId
{
    public static function next(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr(ord($bytes[6]) & 0x0F | 0x40);
        $bytes[8] = chr(ord($bytes[8]) & 0x3F | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
    }
}
