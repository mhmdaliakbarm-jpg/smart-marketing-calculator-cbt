<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Calculation extends Model
{
    protected $fillable = ['user_id', 'category_id', 'product_name', 'inputs', 'results', 'share_token'];

    protected $casts = [
        'inputs'  => 'array',
        'results' => 'array',
    ];

    /* ---------- RELASI ---------- */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function items()
    {
        return $this->hasMany(CalculationItem::class);
    }

    /* ---------- SCOPE: pemfilteran & pengurutan ---------- */

    // Kolom yang boleh dipakai untuk mengurutkan (daftar putih)
    public const SORTABLE = ['created_at', 'product_name', 'updated_at'];

    /**
     * Filter: q (nama produk), category_id.
     * Urut: sort (kolom), dir (asc/desc).
     */
    public function scopeFilter(Builder $query, array $f): Builder
    {
        return $query
            ->when(! empty($f['q']), fn ($q) => $q->where('product_name', 'like', '%' . $f['q'] . '%'))
            ->when(! empty($f['category_id']), fn ($q) => $q->where('category_id', $f['category_id']))
            ->orderBy(
                in_array($f['sort'] ?? '', self::SORTABLE, true) ? $f['sort'] : 'created_at',
                ($f['dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc'
            );
    }

    // Eager loading terbatas: hanya kolom yang dipakai tampilan
    public function scopeWithLite(Builder $query): Builder
    {
        return $query->with([
            'category:id,name',
            'user:id,name',
            'items:id,calculation_id,type,amount',
        ]);
    }

    /* ---------- TRANSAKSI (2 tabel sekaligus) ---------- */

    /**
     * Simpan perhitungan (tabel calculations) beserta rincian biayanya
     * (tabel calculation_items) dalam SATU transaksi. Bila salah satu gagal,
     * keduanya dibatalkan (rollback). Trigger database juga mencatat log
     * di dalam transaksi yang sama.
     */
    public static function createWithItems(User $user, ?string $name, ?int $categoryId, array $inputs): self
    {
        return DB::transaction(function () use ($user, $name, $categoryId, $inputs) {
            $calc = static::create([
                'user_id'      => $user->id,
                'category_id'  => $categoryId,
                'product_name' => $name ?: 'Produk tanpa nama',
                'inputs'       => $inputs,
                'results'      => static::compute($inputs),
                'share_token'  => Str::random(24),
            ]);

            $calc->items()->createMany([
                ['type' => 'bahan_baku',   'amount' => $inputs['bb']],
                ['type' => 'kemasan',      'amount' => $inputs['kem']],
                ['type' => 'tenaga_kerja', 'amount' => $inputs['tk']],
                ['type' => 'overhead',     'amount' => $inputs['ovh']],
            ]);

            return $calc;
        });
    }

    /**
     * Rumus bisnis (sama dengan yang di public/js/calculator.js).
     * bb=bahan baku, kem=kemasan, tk=tenaga kerja, ovh=overhead (biaya tetap),
     * vol=volume batch, mg=margin %, tv=target penjualan.
     */
    public static function compute(array $i): array
    {
        $vol    = max(1, (float) $i['vol']);
        $fixed  = (float) $i['ovh'];
        $varTot = (float) $i['bb'] + (float) $i['kem'] + (float) $i['tk'];
        $margin = (float) $i['mg'] / 100;
        $target = (float) $i['tv'];

        $total = $varTot + $fixed;                 // biaya total batch
        $hpp   = $total / $vol;                    // HPP per unit
        $price = $hpp / (1 - $margin);             // harga jual rekomendasi
        $vc    = $varTot / $vol;                   // biaya variabel per unit
        $cm    = $price - $vc;                     // margin kontribusi
        $bep   = $cm > 0 ? $fixed / $cm : 0;       // BEP (unit)
        $omzet = $target * $price;                 // total omzet
        $laba  = $omzet - ($fixed + $target * $vc);

        return compact('total', 'hpp', 'price', 'vc', 'cm', 'bep', 'omzet', 'laba');
    }
}
