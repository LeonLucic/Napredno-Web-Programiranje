<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    protected $fillable = [
        'user_id',
        'naziv',
        'opis',
        'cijena',
        'obavljeni_poslovi',
        'datum_pocetka',
        'datum_zavrsetka',
    ];

    protected $casts = [
        'cijena' => 'decimal:2',
        'datum_pocetka' => 'date',
        'datum_zavrsetka' => 'date',
    ];

    public function voditelj(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function clanovi(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withTimestamps();
    }
}
