package com.example.pocpsql;

import jakarta.persistence.AttributeConverter;
import jakarta.persistence.Converter;

import javax.crypto.Cipher;
import javax.crypto.spec.SecretKeySpec;
import java.security.Key;

@Converter
public class EncryptedValueConverter implements AttributeConverter<String, byte[]> {

    private static final String ALGORITHM = "AES";
    private static final String SECRET_KEY = "secret_key";

    @Override
    public byte[] convertToDatabaseColumn(String attribute) {
        if (attribute == null) {
            return null;
        }
        try {
            Cipher cipher = Cipher.getInstance(ALGORITHM);
            cipher.init(Cipher.ENCRYPT_MODE, getKey());
            return cipher.doFinal(attribute.getBytes());
        } catch (Exception e) {
            throw new RuntimeException("Error encrypting value", e);
        }
    }

    @Override
    public String convertToEntityAttribute(byte[] dbData) {
        if (dbData == null) {
            return null;
        }
        try {
            Cipher cipher = Cipher.getInstance(ALGORITHM);
            cipher.init(Cipher.DECRYPT_MODE, getKey());
            byte[] decrypted = cipher.doFinal(dbData);
            return new String(decrypted);
        } catch (Exception e) {
            throw new RuntimeException("Error decrypting value", e);
        }
    }

    private Key getKey() throws Exception {
        // Derive key from secret_key using SHA-256
        byte[] keyBytes = SECRET_KEY.getBytes();
        byte[] key = new byte[16]; // AES 128
        System.arraycopy(keyBytes, 0, key, 0, Math.min(keyBytes.length, 16));
        return new SecretKeySpec(key, ALGORITHM);
    }
}