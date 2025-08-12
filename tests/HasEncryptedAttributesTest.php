<?php

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Novay\KunciSql\Traits\HasEncryptedAttributes;
use Novay\KunciSql\Helpers\KunciSql;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Buat tabel uji coba
    Schema::create('profiles', function ($table) {
        $table->id();
        $table->string('name');
        $table->string('phone');
        $table->timestamps();
    });
});

it('encrypts and decrypts seamlessly with Eloquent', function () {
    // Model uji
    $profile = new class extends Model {
        use HasEncryptedAttributes;
        protected $table = 'profiles';
        protected $fillable = ['name', 'phone'];
        protected array $encrypted = ['phone'];
    };

    // Simpan data
    $plainPhone = '08123456789';
    $created = $profile::create([
        'name' => 'Budi',
        'phone' => $plainPhone,
    ]);

    // Pastikan di DB tersimpan terenkripsi
    $raw = DB::table('profiles')->where('id', $created->id)->value('phone');
    expect($raw)->not->toBe($plainPhone);

    // Pastikan akses Eloquent mengembalikan plaintext
    $fetched = $profile::find($created->id);
    expect($fetched->phone)->toBe($plainPhone);
});
