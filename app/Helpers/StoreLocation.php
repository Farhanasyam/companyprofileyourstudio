<?php

namespace App\Helpers;

use App\Models\Setting;

/**
 * Tautan "Petunjuk arah ke toko" (Google Maps, membuka aplikasi Maps di ponsel).
 *
 * Tujuan diambil berurutan dari:
 *  1. koordinat di embed peta Pengaturan (maps_iframe, parameter !3d<lat>!2d<lng>): paling akurat
 *  2. alamat peta (maps_address)
 *  3. alamat toko (company_address)
 * Bila semuanya kosong, null: tombol tidak ditampilkan.
 */
class StoreLocation
{
    public static function directionsUrl(): ?string
    {
        $destination = self::coordinates() ?? self::address();
        if (!$destination) {
            return null;
        }

        return 'https://www.google.com/maps/dir/?' . http_build_query(['api' => 1, 'destination' => $destination]);
    }

    private static function coordinates(): ?string
    {
        $iframe = (string) Setting::get('maps_iframe', '');
        if (preg_match('/!3d(-?\d+(?:\.\d+)?)/', $iframe, $lat) && preg_match('/!2d(-?\d+(?:\.\d+)?)/', $iframe, $lng)) {
            $la = (float) $lat[1];
            $lo = (float) $lng[1];
            if ($la >= -90 && $la <= 90 && $lo >= -180 && $lo <= 180) {
                return $lat[1] . ',' . $lng[1];
            }
        }

        return null;
    }

    private static function address(): ?string
    {
        $address = trim((string) (Setting::get('maps_address') ?: Setting::get('company_address')));

        return $address !== '' ? $address : null;
    }
}
