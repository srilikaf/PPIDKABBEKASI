<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Pengaturan situs (kunci => nilai). Pemakaian:
 *   Setting::get('email')            -> nilai, atau bawaan bila belum diisi
 *   Setting::kontak()                -> data untuk halaman Kontak
 */
class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    private const CACHE_KEY = 'site_settings';

    /** Nilai bawaan bila admin belum mengisi. */
    public const DEFAULTS = [
        'alamat'        => 'Gedung DISKOMINFOSANTIK, Komplek Pemerintah Kabupaten Bekasi, Desa Sukamahi, Kecamatan Cikarang Pusat',
        'telp'          => '+62 878-4685-2687',
        'email'         => 'ppid@bekasikab.go.id',
        'whatsapp'      => '6287846852687',
        'jam_singkat'   => 'Senin – Jumat, 08.00 – 16.00 WIB',
        'jam_layanan'   => "Senin - Kamis | 08.00 - 16.00 WIB\nJumat | 08.00 - 16.00 WIB",
        'facebook'      => 'https://www.facebook.com/diskominfokabupatenbekasi',
        'instagram'     => 'https://www.instagram.com/diskominfosantik_bekasi.kab/',
        'x'             => 'https://x.com/diskomkabbekasi',
        'youtube'       => 'https://www.youtube.com/@diskominfosantikkab.bekasi8858',
        'footer_teks'   => 'Pejabat Pengelola Informasi dan Dokumentasi Pemerintah Kabupaten Bekasi.',
        'hak_cipta'     => 'Pemerintah Kabupaten Bekasi',
    ];

    /** Semua pengaturan (sudah digabung dengan nilai bawaan). */
    public static function allValues(): array
    {
        $stored = Cache::rememberForever(self::CACHE_KEY, function () {
            try {
                return static::query()->pluck('value', 'key')->all();
            } catch (\Throwable $e) {
                return []; // tabel belum dibuat: pakai nilai bawaan
            }
        });

        $merged = self::DEFAULTS;
        foreach ($stored as $key => $value) {
            if (array_key_exists($key, $merged) && $value !== null && $value !== '') {
                $merged[$key] = $value;
            } elseif (array_key_exists($key, $merged) && $value === '') {
                $merged[$key] = ''; // sengaja dikosongkan admin
            }
        }

        return $merged;
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        return static::allValues()[$key] ?? $default;
    }

    public static function saveMany(array $values): void
    {
        foreach ($values as $key => $value) {
            if (! array_key_exists($key, self::DEFAULTS)) {
                continue;
            }
            static::updateOrCreate(['key' => $key], ['value' => $value ?? '']);
        }

        Cache::forget(self::CACHE_KEY);
    }

    /** Baris jam layanan: [['Senin - Kamis', '08.00 - 16.00 WIB'], ...] */
    public static function waktuLayanan(): array
    {
        $rows = [];
        foreach (preg_split('/\r\n|\r|\n/', (string) static::get('jam_layanan')) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = array_map('trim', explode('|', $line, 2));
            $rows[] = [$parts[0], $parts[1] ?? ''];
        }

        return $rows;
    }

    /** Sosial media yang sudah diisi: ['Facebook' => url, ...] */
    public static function sosmed(): array
    {
        return [
            'Facebook'  => static::get('facebook') ?: null,
            'Instagram' => static::get('instagram') ?: null,
            'X'         => static::get('x') ?: null,
            'YouTube'   => static::get('youtube') ?: null,
        ];
    }

    /** Bentuk data yang dipakai halaman Kontak. */
    public static function kontak(): array
    {
        return [
            'alamat' => static::get('alamat'),
            'telp'   => static::get('telp') ?: null,
            'email'  => static::get('email'),
            'sosmed' => static::sosmed(),
            'waktu'  => static::waktuLayanan(),
        ];
    }
}