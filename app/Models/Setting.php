<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'nama_toko', 'tagline', 'biaya_layanan',
        'ongkos_kirim', 'no_rekening', 'nama_rekening', 'nama_bank'
    ];

    public static function get(): self
    {
        $setting = self::first();
        if (!$setting) {
            $setting = self::create([
                'nama_toko'    => 'SnackJoy',
                'tagline'      => 'Cemilan Enak, Mood Jadi Naik!',
                'biaya_layanan' => 2000,
                'ongkos_kirim' => 15000,
            ]);
        }
        return $setting;
    }
}