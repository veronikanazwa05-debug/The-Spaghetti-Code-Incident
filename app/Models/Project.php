<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Project extends Model
{
    protected $fillable = [
        'client_id', 'title', 'description', 'category',
        'budget_min', 'budget_max', 'bid_deadline', 'status',
    ];

    protected function casts(): array
    {
        return [
            'budget_min' => 'integer',
            'budget_max' => 'integer',
            'bid_deadline' => 'date',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class);
    }

    /** Penawaran pemenang (status accepted), jika sudah dipilih. */
    public function acceptedBid(): HasOne
    {
        return $this->hasOne(Bid::class)->where('status', 'accepted');
    }

    /** Cari berdasarkan judul atau kategori; karakter wildcard LIKE di-escape. */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }
        $like = '%' . addcslashes(mb_substr($term, 0, 100), '\\%_') . '%';

        return $query->where(function (Builder $w) use ($like) {
            $w->where('title', 'like', $like)->orWhere('category', 'like', $like);
        });
    }

    /** Lelang terbuka: status open dan batas lelang belum lewat. */
    public function isOpen(): bool
    {
        return $this->status === 'open' && $this->bid_deadline->gte(today());
    }
}
