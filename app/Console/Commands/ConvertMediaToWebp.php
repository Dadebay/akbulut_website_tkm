<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Admin panelinden yuklenmis resimleri (media tablosu) WebP'ye cevirir ve dosya adlarini duzenler.
 *
 *   php artisan media:webp --dry-run      -> sadece ne yapilacagini listeler
 *   php artisan media:webp                -> cevirir (eski dosyalar SILINMEZ)
 *   php artisan media:webp --purge        -> daha once cevrilmis kayitlarin eski dosyalarini siler
 *
 * Her kayit icin: orijinal + mevcut donusumler (thumb/card) .webp olur, dosya adi sadelestirilir
 * (kucuk harf, bosluk/parantez yok), media satiri guncellenir ve icerik metinlerindeki
 * (ornegin urun aciklamalari) eski resim baglantilari yenisiyle degistirilir.
 */
class ConvertMediaToWebp extends Command
{
    protected $signature = 'media:webp
        {--dry-run : Hicbir sey yazmadan sadece listele}
        {--quality=82 : WebP kalitesi (1-100)}
        {--limit=0 : Sadece ilk N kaydi isle (deneme icin)}
        {--purge : Cevrilmis kayitlarin eski (jpg/png) dosyalarini sil}';

    protected $description = 'Yuklenmis resimleri WebP yapar, dosya adlarini duzenler, baglantilari gunceller';

    private int $quality = 82;

    public function handle(): int
    {
        if (! function_exists('imagewebp')) {
            $this->error('PHP GD WebP destegi yok.');
            return self::FAILURE;
        }
        $this->quality = max(1, min(100, (int) $this->option('quality')));
        $dry = (bool) $this->option('dry-run');

        if ($this->option('purge')) {
            return $this->purge($dry);
        }

        $rows = DB::table('media')
            ->where(function ($q) {
                $q->where('mime_type', 'like', 'image/jpeg')->orWhere('mime_type', 'like', 'image/png')
                  ->orWhere('mime_type', 'like', 'image/pjpeg')->orWhere('mime_type', 'like', 'image/x-png');
            })
            ->orderBy('id')->get();
        if ((int) $this->option('limit') > 0) {
            $rows = $rows->take((int) $this->option('limit'));
        }

        $stat = ['done' => 0, 'missing' => 0, 'failed' => 0, 'before' => 0, 'after' => 0, 'linksUpdated' => 0];
        $this->info(($dry ? '[DENEME] ' : '') . $rows->count() . ' kayit incelenecek');

        foreach ($rows as $m) {
            $disk = Storage::disk($m->disk);
            $dir = $m->id;
            $dbOld = $m->file_name;                       // veritabanindaki ad
            $old = $this->resolveName($disk, (string) $dir, $dbOld) ?? $dbOld; // diskteki gercek ad (unicode farki olabilir)
            $oldPath = "{$dir}/{$old}";
            if (! $disk->exists($oldPath)) { $stat['missing']++; continue; }

            $oldBase = pathinfo($old, PATHINFO_FILENAME);
            $newBase = $this->slug($oldBase);
            $newName = $newBase . '.webp';
            $convs = array_keys(json_decode($m->generated_conversions ?: '[]', true) ?: []);

            if ($dry) {
                $stat['done']++;
                if ($stat['done'] <= 12) { $this->line("  #{$m->id} {$m->disk}/{$old}  ->  {$newName}  (" . implode('+', $convs) . ')'); }
                continue;
            }

            try {
                // 1) orijinal
                $newPath = "{$dir}/{$newName}";
                $this->toWebp($disk->path($oldPath), $disk->path($newPath));
                $before = $disk->size($oldPath);
                $after = $disk->size($newPath);

                // 2) mevcut donusumler (thumb, card ...)
                $cdisk = Storage::disk($m->conversions_disk ?: $m->disk);
                $oldExt = pathinfo($old, PATHINFO_EXTENSION);
                $newConvs = [];
                foreach ($convs as $c) {
                    $nc = "{$dir}/conversions/{$newBase}-{$c}.webp";
                    $found = null;
                    // Spatie donusumleri varsayilan olarak .jpg uretir (orijinal png olsa bile)
                    foreach (array_unique(['jpg', 'jpeg', $oldExt, strtolower($oldExt), 'png', 'JPG']) as $ext) {
                        $want = "{$oldBase}-{$c}.{$ext}";
                        $real = $this->resolveName($cdisk, "{$dir}/conversions", $want);
                        if ($real) { $found = "{$dir}/conversions/{$real}"; break; }
                    }
                    if ($found) {
                        $this->toWebp($cdisk->path($found), $cdisk->path($nc));
                        $newConvs[$c] = true;
                    } else {
                        $newConvs[$c] = false; // dosya zaten yoktu, URL zaten bozuktu
                    }
                }

                // 3) veritabani + icerik metinleri tek islemde
                DB::transaction(function () use ($m, $newName, $after, $newConvs) {
                    DB::table('media')->where('id', $m->id)->update([
                        'file_name' => $newName,
                        'mime_type' => 'image/webp',
                        'size' => $after,
                        'generated_conversions' => json_encode($newConvs),
                        'responsive_images' => '[]',
                    ]);
                });
                $stat['linksUpdated'] += $this->rewriteLinks((int) $m->id, $dbOld, $newName);

                $stat['before'] += $before; $stat['after'] += $after; $stat['done']++;
            } catch (\Throwable $e) {
                $stat['failed']++;
                $this->warn("  #{$m->id} {$old}: " . $e->getMessage());
            }
        }

        $mb = fn ($b) => round($b / 1048576, 1) . ' MB';
        $this->newLine();
        $this->info(($dry ? '[DENEME] ' : '') . "islenecek/islenen: {$stat['done']}   dosyasi olmayan: {$stat['missing']}   hata: {$stat['failed']}");
        if (! $dry) {
            $this->info("orijinal boyut: {$mb($stat['before'])} -> {$mb($stat['after'])}   guncellenen icerik baglantisi: {$stat['linksUpdated']}");
            $this->line('Eski dosyalar silinmedi. Her sey dogruysa: php artisan media:webp --purge');
        }
        return $stat['failed'] ? self::FAILURE : self::SUCCESS;
    }

    /** jpg/png -> webp (seffaflik korunur). */
    private function toWebp(string $src, string $dst): void
    {
        $data = @file_get_contents($src);
        $img = $data !== false ? @imagecreatefromstring($data) : false;
        if (! $img) { throw new \RuntimeException('Resim okunamadi: ' . basename($src)); }
        if (! imageistruecolor($img)) { imagepalettetotruecolor($img); }
        imagealphablending($img, false);
        imagesavealpha($img, true);
        @mkdir(dirname($dst), 0775, true);
        $ok = imagewebp($img, $dst, $this->quality);
        imagedestroy($img);
        if (! $ok || ! is_file($dst) || filesize($dst) < 100) { throw new \RuntimeException('WebP yazilamadi: ' . basename($dst)); }
        @chmod($dst, 0664);
    }

    /** Dosya adini unicode (NFC/NFD) farkina bakmadan klasorde bulur; yoksa null. */
    private function resolveName($disk, string $dir, string $name): ?string
    {
        if ($disk->exists("{$dir}/{$name}")) { return $name; }
        $fold = function (string $n): string {
            if (class_exists(\Normalizer::class)) { $n = \Normalizer::normalize($n, \Normalizer::FORM_C); }
            return Str::ascii($n); // a + ¨  ile  ä  ayni kabul edilir (intl yoksa da calisir)
        };
        $want = $fold($name);
        foreach ($disk->files($dir) as $f) {
            $base = basename($f);
            if ($fold($base) === $want) { return $base; }
        }
        return null;
    }

    private function slug(string $base): string
    {
        $s = Str::slug(Str::ascii($base), '-');
        return $s !== '' ? Str::limit($s, 80, '') : 'image';
    }

    /** Metin sutunlarinda ".../{id}/{eski-ad}" baglantilarini yenisiyle degistirir. */
    private function rewriteLinks(int $id, string $old, string $new): int
    {
        $variants = array_unique([$old, rawurlencode($old), str_replace(' ', '%20', $old), urlencode($old)]);
        $count = 0;
        foreach (['products', 'news', 'abouts', 'privacies', 'categories', 'galleries', 'sliders'] as $table) {
            if (! Schema::hasTable($table)) { continue; }
            foreach (Schema::getColumnListing($table) as $col) {
                $type = Schema::getColumnType($table, $col);
                if (! in_array($type, ['text', 'longtext', 'mediumtext', 'string', 'varchar'], true)) { continue; }
                foreach ($variants as $v) {
                    $needle = "/{$id}/{$v}";
                    $n = DB::table($table)->where($col, 'like', '%' . $needle . '%')->get(['id', $col]);
                    foreach ($n as $row) {
                        $updated = str_replace($needle, "/{$id}/{$new}", $row->$col);
                        if ($updated !== $row->$col) {
                            DB::table($table)->where('id', $row->id)->update([$col => $updated]);
                            $count++;
                        }
                    }
                }
            }
        }
        return $count;
    }

    /** WebP'ye cevrilmis kayitlarin ARTIK kullanilmayan eski dosyalarini siler. */
    private function purge(bool $dry): int
    {
        $this->warn('Eski jpg/png dosyalari silinecek. Webp\'ye cevrilmis kayitlar icin yalnizca media/ dizinindeki yetim dosyalar taranir.');
        $removed = 0;
        foreach (DB::table('media')->where('mime_type', 'image/webp')->get() as $m) {
            $disk = Storage::disk($m->disk);
            $keep = [$m->file_name];
            foreach (array_keys(json_decode($m->generated_conversions ?: '[]', true) ?: []) as $c) {
                $keep[] = 'conversions/' . pathinfo($m->file_name, PATHINFO_FILENAME) . "-{$c}.webp";
            }
            foreach (array_merge($disk->files((string) $m->id), $disk->files("{$m->id}/conversions")) as $f) {
                $rel = ltrim(substr($f, strlen((string) $m->id)), '/');
                if (in_array($rel, $keep, true) || ! preg_match('/\.(jpe?g|png|jfif)$/i', $f)) { continue; }
                if (! $dry) { $disk->delete($f); }
                $removed++;
            }
        }
        $this->info(($dry ? '[DENEME] ' : '') . "silinecek/silinen eski dosya: {$removed}");
        return self::SUCCESS;
    }
}
