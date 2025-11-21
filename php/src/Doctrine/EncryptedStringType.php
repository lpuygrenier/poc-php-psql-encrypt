<?php

namespace App\Doctrine;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\BinaryType;

class EncryptedStringType extends BinaryType
{
    const ENCRYPTED_STRING = 'encrypted_string';

    private static $algorithm = 'aes-128-ecb';
    private static $secretKey = 'secret_key';

    public function getName()
    {
        return self::ENCRYPTED_STRING;
    }

    public function convertToPHPValue($value, AbstractPlatform $platform)
    {
        if ($value === null) {
            return null;
        }

        $value = is_resource($value) ? stream_get_contents($value) : $value;
        $decrypted = openssl_decrypt($value, self::$algorithm, self::$secretKey, OPENSSL_RAW_DATA);
        return $decrypted ?: null;
    }

    public function convertToDatabaseValue($value, AbstractPlatform $platform)
    {
        if ($value === null) {
            return null;
        }

        $encrypted = openssl_encrypt($value, self::$algorithm, self::$secretKey, OPENSSL_RAW_DATA);
        return $encrypted;
    }
}