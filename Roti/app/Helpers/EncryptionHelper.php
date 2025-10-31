<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Crypt;

class EncryptionHelper
{
    // === Caesar Cipher ===
    public static function caesarEncrypt(string $text, int $shift = 3): string
    {
        $result = '';
        foreach (str_split($text) as $char) {
            if (ctype_alpha($char)) {
                $base = ctype_upper($char) ? 'A' : 'a';
                $result .= chr(((ord($char) - ord($base) + $shift) % 26) + ord($base));
            } else {
                $result .= $char;
            }
        }
        return $result;
    }

    public static function caesarDecrypt(string $text, int $shift = 3): string
    {
        return self::caesarEncrypt($text, 26 - $shift);
    }

    // === Skytale Cipher ===
    public static function skytaleEncrypt(string $text, int $key = 3): string
    {
        $result = '';
        $len = strlen($text);
        for ($i = 0; $i < $key; $i++) {
            for ($j = $i; $j < $len; $j += $key) {
                $result .= $text[$j];
            }
        }
        return $result;
    }

    public static function skytaleDecrypt(string $text, int $key = 3): string
    {
        $len = strlen($text);
        $rows = ceil($len / $key);
        $result = str_repeat(' ', $len);
        $pos = 0;
        for ($i = 0; $i < $key; $i++) {
            for ($j = $i; $j < $len; $j += $key) {
                $result[$j] = $text[$pos++];
            }
        }
        return $result;
    }

    // === Kombinasi Caesar + Skytale + AES ===
    public static function encryptHybrid(string $text): string
    {
        $caesar = self::caesarEncrypt($text, 5);
        $skytale = self::skytaleEncrypt($caesar, 4);
        return Crypt::encryptString($skytale);
    }

    public static function decryptHybrid(string $cipher): string
    {
        $aes = Crypt::decryptString($cipher);
        $skytale = self::skytaleDecrypt($aes, 4);
        return self::caesarDecrypt($skytale, 5);
    }
}
