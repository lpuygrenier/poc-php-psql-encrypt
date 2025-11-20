-- Enable pgcrypto extension for encryption
CREATE EXTENSION IF NOT EXISTS pgcrypto;

-- Create poc table
CREATE TABLE poc (
    id SERIAL PRIMARY KEY,
    value VARCHAR,
    encrypted_value BYTEA
);

-- Insert 200,000 rows with cycling values from aaaa to zzzz and encrypted values
INSERT INTO poc (value, encrypted_value)
SELECT
    chr(97 + (i / (26*26*26)) % 26) ||
    chr(97 + (i / (26*26)) % 26) ||
    chr(97 + (i / 26) % 26) ||
    chr(97 + i % 26) AS value,
    pgp_sym_encrypt(
        chr(97 + (i / (26*26*26)) % 26) ||
        chr(97 + (i / (26*26)) % 26) ||
        chr(97 + (i / 26) % 26) ||
        chr(97 + i % 26),
        'secret_key'
    ) AS encrypted_value
FROM generate_series(0, 199999) AS i;

-- Create poc table
CREATE TABLE poc_java (
    id SERIAL PRIMARY KEY,
    value VARCHAR,
    encrypted_value BYTEA
);