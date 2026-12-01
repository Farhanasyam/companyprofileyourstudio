<?php

namespace App\Helpers;

/**
 * Mengubah teks jam operasional dari Pengaturan menjadi jadwal per hari,
 * dipakai untuk status "Buka/Tutup sekarang" yang dihitung di browser.
 *
 * Contoh teks yang dikenali:
 *   "Senin - Jumat: 08:00 - 17:00, Sabtu: 08:00 - 15:00"
 *   "Setiap hari 09.00-21.00"
 *   "Mon - Sat: 9:00 - 18:00; Minggu: Tutup"
 *
 * Bila ada satu bagian saja yang tidak bisa dibaca, hasilnya null dan status tidak ditampilkan:
 * lebih baik tidak ada status daripada status yang salah.
 */
class StoreHours
{
    /** Indeks hari mengikuti JavaScript Date.getDay(): 0 = Minggu ... 6 = Sabtu */
    private const DAYS = [
        'minggu' => 0, 'ahad' => 0, 'sunday' => 0, 'sun' => 0,
        'senin' => 1, 'monday' => 1, 'mon' => 1,
        'selasa' => 2, 'tuesday' => 2, 'tue' => 2,
        'rabu' => 3, 'wednesday' => 3, 'wed' => 3,
        'kamis' => 4, 'thursday' => 4, 'thu' => 4,
        'jumat' => 5, "jum'at" => 5, 'friday' => 5, 'fri' => 5,
        'sabtu' => 6, 'saturday' => 6, 'sat' => 6,
    ];

    private const EVERY_DAY = ['setiap hari', 'tiap hari', 'every day', 'everyday', 'daily'];

    /**
     * @return array<int, array{open: string, close: string}>|null  kunci = indeks hari; hari tanpa kunci = tutup
     */
    public static function parse(?string $text): ?array
    {
        $text = trim(mb_strtolower((string) $text));
        if ($text === '') {
            return null;
        }

        $schedule = [];
        foreach (preg_split('/[,;\n]+/', $text) as $segment) {
            $segment = trim($segment);
            if ($segment === '') {
                continue;
            }
            $result = self::parseSegment($segment);
            if ($result === null) {
                return null;
            }
            [$days, $hours] = $result;
            foreach ($days as $day) {
                if ($hours === null) {
                    unset($schedule[$day]);
                } else {
                    $schedule[$day] = $hours;
                }
            }
        }

        return $schedule ?: null;
    }

    /** @return array{0: int[], 1: array{open: string, close: string}|null}|null */
    private static function parseSegment(string $segment): ?array
    {
        $dayPattern = implode('|', array_map(fn ($d) => preg_quote($d, '/'), array_keys(self::DAYS)));
        $everyPattern = implode('|', array_map(fn ($d) => preg_quote($d, '/'), self::EVERY_DAY));
        $time = '(\d{1,2})[:.](\d{2})';

        if (preg_match('/^(' . $everyPattern . ')\s*:?\s*(.*)$/u', $segment, $m)) {
            $days = range(0, 6);
            $rest = $m[2];
        } elseif (preg_match('/^(' . $dayPattern . ')\b(?:\s*(?:-|–|s\/d|sampai|to)\s*(' . $dayPattern . ')\b)?\s*:?\s*(.*)$/u', $segment, $m)) {
            $from = self::DAYS[$m[1]];
            $to = $m[2] !== '' ? self::DAYS[$m[2]] : $from;
            $days = [];
            for ($d = $from; ; $d = ($d + 1) % 7) {
                $days[] = $d;
                if ($d === $to || count($days) > 7) {
                    break;
                }
            }
            $rest = $m[3];
        } else {
            return null;
        }

        $rest = trim($rest);
        if (preg_match('/^(tutup|libur|closed)\b/u', $rest)) {
            return [$days, null];
        }
        if (!preg_match('/^' . $time . '\s*(?:-|–|s\/d|sampai|to)\s*' . $time . '/u', $rest, $t)) {
            return null;
        }
        $open = sprintf('%02d:%s', $t[1], $t[2]);
        $close = sprintf('%02d:%s', $t[3], $t[4]);
        if ($t[1] > 23 || $t[3] > 24 || $t[2] > 59 || $t[4] > 59) {
            return null;
        }

        return [$days, ['open' => $open, 'close' => $close]];
    }
}
