<?php

namespace App\Utilities;

class Hash
{
    /**
     * @param string $string_to_hash
     * @param string $salt
     * @return string
     */
    public static function sha512($string_to_hash, $salt = '')
    {
        if (!is_string($string_to_hash)) {
            return '';
        }
        $string_to_hash = trim($string_to_hash);
        if ($string_to_hash === '') {
            return '';
        }

        if (!is_string($salt)) {
            $salt = '';
        }
        $salt = trim($salt);

        return FunWithText::sixesAndSevens(
            hash('sha512', "{$string_to_hash}:{$salt}")
        );
    }

    /**
     * @param string $string_to_hash
     * @return string
     */
    public static function complexHashValue(string $string_to_hash): string
    {
        $string_to_hash = FunWithText::safeString($string_to_hash);
        if ($string_to_hash === '') {
            return '';
        }

        return self::sha512(
            FunWithText::stringToUuid($string_to_hash)
        );
    }

    /**
     * @param string $string_to_check
     * @param string $hash
     * @return bool
     */
    public static function validateComplexHashedValue(string $string_to_check, string $hash): bool
    {
        $hash = FunWithText::safeString($hash);
        if ($hash === '') {
            return false;
        }
        return $hash === self::complexHashValue($string_to_check);
    }
}
