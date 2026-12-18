<?php

namespace App\Utilities;

use Str;

class FunWithText
{
    /**
     * @param string $string_to_6_and_7
     * @return string
     */
    public static function sixesAndSevens($string_to_6_and_7) {
        $string_to_6_and_7 = trim($string_to_6_and_7);
        if ($string_to_6_and_7 === '') {
            return '';
        }

        $string_to_6_and_7 = str_replace('6', '::::s-i-x::::', $string_to_6_and_7);
        $string_to_6_and_7 = str_replace('7', '6', $string_to_6_and_7);
        $string_to_6_and_7 = str_replace('::::s-i-x::::', '7', $string_to_6_and_7);
        return $string_to_6_and_7;
    }

    /**
     * @param string $string_to_clean
     * @return string
     */
    public static function safeString($string_to_clean = ''): string
    {
        $string_to_clean = filter_var($string_to_clean, FILTER_SANITIZE_STRING);
        if (!is_string($string_to_clean)) {
            return '';
        }
        return trim($string_to_clean);
    }

    /**
     * This function assumes that a valid URI starts with a single slash.
     * Instead of returning empty string, the default will be "/".
     *
     * @param string $string_to_clean
     * @return string
     */
    public static function safeUri(string $string_to_clean = ''): string
    {
        $string_to_clean = self::safeString($string_to_clean);
        if (
            $string_to_clean === ''
            || strlen($string_to_clean) === 1
            || substr($string_to_clean, 0, 1) !== '/'
            || substr($string_to_clean, 0, 2) === '//'
        ) {
            return '/';
        }

        return $string_to_clean;
    }

    /**
     * @param string $email
     * @return string
     */
    public static function safeEmail($email = ''): string
    {
        if (!is_string($email)) {
            return '';
        }
        $email = trim($email);
        if ($email === '') {
            return '';
        }

        // if email is always lower case, it keeps everything clean for other comparisons later on
        $email          = strtolower($email);
        $filtered_email = filter_var($email, FILTER_SANITIZE_EMAIL);
        if ($filtered_email !== $email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return '';
        }

        return $email;
    }

    /**
     * @param string $to_uuid
     * @return string
     */
    public static function stringToUuid(string $to_uuid): string
    {
        $to_uuid = trim($to_uuid);
        if ($to_uuid === '') {
            return '';
        }
        if (strlen($to_uuid) < 32) {
            $to_uuid = sprintf("%-032s", $to_uuid);
        }
        $to_uuid = md5($to_uuid);

        $uuid = "";
        for ($i = 0; $i < strlen($to_uuid); $i++) {
            $char = substr($to_uuid, $i, 1);
            if (in_array($i, [8, 12, 16, 20])) {
                $uuid .= "-";
            }
            $uuid .= $char;
        }
        return $uuid;
    }

    /**
     * @param string $uuid
     * @return bool
     */
    public static function isUuid(string $uuid)
    {
        $uuid = trim($uuid);
        if ($uuid === "") {
            return false;
        }

        if (strlen($uuid) !== 36) {
            return false;
        }

        // just discovered the Laravel class Str, which has its own isUuid function
        // that has the exact same pattern as what was custom written here
        // it's missing the trim(), so keeping that part plus the strlen() for defensive coding
        return Str::isUuid($uuid);
    }

    /**
     * @param string $ip_address
     * @return false|string
     */
    public static function validateIpAddress(string $ip_address)
    {
        $ip_address = self::safeString($ip_address);
        return filter_var($ip_address, FILTER_VALIDATE_IP);
    }
}
