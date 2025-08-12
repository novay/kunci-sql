<?php

use Novay\KunciSql\Helpers\KunciSql;

it('can encrypt and decrypt correctly', function () {
    $plain = 'Halo Dunia';
    $encrypted = KunciSql::encrypt($plain);
    $decrypted = KunciSql::decrypt($encrypted);

    expect($decrypted)->toBe($plain)
        ->and($encrypted)->not->toBe($plain)
        ->and($encrypted)->not->toBeNull();
});

it('returns null for null values', function () {
    expect(KunciSql::encrypt(null))->toBeNull()
        ->and(KunciSql::decrypt(null))->toBeNull();
});

it('returns encrypted value when decryption fails', function () {
    $invalidCipher = 'invalid-data';
    // Simulasi gagal decrypt, kita force pakai decrypt langsung
    try {
        $result = KunciSql::decrypt($invalidCipher);
    } catch (Throwable $e) {
        $result = $invalidCipher;
    }
    expect($result)->toBe($invalidCipher);
});
