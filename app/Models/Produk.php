<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = [
        'nama', 'deskripsi', 'kategori', 'harga', 'stok',
        'gambar', 'kalori', 'protein', 'karbohidrat', 'lemak',
        'serat', 'diet_tags', 'aktif'
    ];

    protected $casts = [
        'diet_tags' => 'array',
        'aktif'     => 'boolean',
    ];

    public function transaksiDetails()
    {
        return $this->hasMany(TransaksiDetail::class);
    }

    // Smart Filter helpers
    public function hasDietTag(string $tag): bool
    {
        return in_array($tag, $this->diet_tags ?? []);
    }

    public function isLowCalorie(): bool  { return $this->kalori < 100; }
    public function isHighProtein(): bool { return $this->protein >= 5; }
    public function isGlutenFree(): bool  { return $this->hasDietTag('gluten-free'); }
    public function isVegan(): bool       { return $this->hasDietTag('vegan'); }

    public function getDietBadgesAttribute(): array
    {
        $badges = [];
        if ($this->isLowCalorie())  $badges[] = ['label' => 'Low Calorie',  'color' => 'danger',  'icon' => '🔥'];
        if ($this->isGlutenFree())  $badges[] = ['label' => 'Gluten-Free',  'color' => 'warning', 'icon' => '🌾'];
        if ($this->isHighProtein()) $badges[] = ['label' => 'High Protein', 'color' => 'primary', 'icon' => '💪'];
        if ($this->isVegan())       $badges[] = ['label' => 'Vegan',        'color' => 'success', 'icon' => '🌿'];
        return $badges;
    }

    public function getGambarUrlAttribute(): string
    {
        return $this->gambar
            ? asset('storage/' . $this->gambar)
            : asset('img/no-image.png');
    }

    // Scope: Smart Filter
    public function scopeFilter($query, array $filters)
    {
        if (!empty($filters['search'])) {
            $query->where('nama', 'like', '%' . $filters['search'] . '%');
        }
        if (!empty($filters['kategori'])) {
            $query->where('kategori', $filters['kategori']);
        }
        if (!empty($filters['diet'])) {
            foreach ($filters['diet'] as $diet) {
                if ($diet === 'low-calorie')  $query->where('kalori', '<', 100);
                if ($diet === 'high-protein') $query->where('protein', '>=', 5);
                if ($diet === 'gluten-free')  $query->whereJsonContains('diet_tags', 'gluten-free');
                if ($diet === 'vegan')        $query->whereJsonContains('diet_tags', 'vegan');
            }
        }
        return $query->where('aktif', true);
    }
}