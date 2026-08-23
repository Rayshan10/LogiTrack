<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
    'kode_barang',
    'nama_barang',
    'kategori',
    'jumlah',
    'deskripsi',
    'qr_code',
    'status',

    'urgensi',
    'lama_penyimpanan',
    'tingkat_keterlambatan',

    'nilai_saw',
    ];


    /**
     * Generate a unique automatic barang code.
     * Existing code width is preserved when possible; otherwise BRG001 is used.
     */
    public static function generateKodeBarang(): string
    {
        $maxNomor = 0;
        $width = 3;

        foreach (self::query()->pluck('kode_barang') as $kode) {
            if (preg_match('/^BRG(\d+)$/i', trim($kode), $matches)) {
                $nomor = (int) $matches[1];
                $maxNomor = max($maxNomor, $nomor);
                $width = max($width, strlen($matches[1]));
            }
        }

        do {
            $maxNomor++;
            $kodeBaru = 'BRG' . str_pad(
                (string) $maxNomor,
                $width,
                '0',
                STR_PAD_LEFT
            );
        } while (self::where('kode_barang', $kodeBaru)->exists());

        return $kodeBaru;
    }

    public function trackings()
    {
        return $this->hasMany(Tracking::class)
            ->latest();
    }

    public function getRouteKeyName()
    {
        return 'kode_barang';
    }
}