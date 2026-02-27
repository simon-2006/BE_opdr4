<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leverancier extends Model
{
    protected $table = 'Leverancier';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'Naam',
        'ContactPersoon',
        'LeverancierNummer',
        'Mobiel',
        'IsActief',
        'Opmerkingen',
        'ContactId'
    ];

    protected $casts = [
        'IsActief' => 'bit'
    ];

    /**
     * Relatie met contact (adresgegevens)
     * Nodig voor US01
     */
    public function contact()
    {
        return $this->belongsTo(Contact::class, 'ContactId', 'Id');
    }
}
