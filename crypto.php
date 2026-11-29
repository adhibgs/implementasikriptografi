<?php
// Kunci simetris (sama untuk enkripsi dan dekripsi)
define('SECRET_KEY', 'KUNCI_RAHASIA_123');

/**
 * Fungsi inti Stream XOR
 * Melakukan operasi XOR byte-per-byte antara data dan kunci secara berulang.
 */
function streamXor($data, $key) {
    $output = '';
    $keyLen = strlen($key);
    $dataLen = strlen($data);

    for ($i = 0; $i < $dataLen; $i++) {
        // Operasi XOR antara karakter data ke-i dengan karakter kunci secara berulang
        $output .= $data[$i] ^ $key[$i % $keyLen];
    }
    return $output;
}

/**
 * Enkripsi: Plaintext -> Stream XOR -> Base64 Encode
 */
function encryptData($plaintext, $key = SECRET_KEY) {
    $xorResult = streamXor($plaintext, $key);
    return base64_encode($xorResult);
}

/**
 * Dekripsi: Base64 Decode -> Stream XOR -> Plaintext
 */
function decryptData($ciphertext, $key = SECRET_KEY) {
    $decoded = base64_decode($ciphertext);
    return streamXor($decoded, $key);
}
?>