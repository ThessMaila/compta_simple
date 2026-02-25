<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Transaction;

class Client extends Model
{
    protected $fillable = [
        'nom',
        'prenom',
        'adresse',
        'email',
        'telephone',
        'solde_initial',
        'date_solde_initial'
    ];

    protected $casts = [
        'solde_initial' => 'decimal:0',
        'date_solde_initial' => 'date'
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'date_solde_initial'
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function getSoldeAttribute()
    {
        $debit = $this->transactions()->sum('debit');
        $credit = $this->transactions()->sum('credit');
        $solde = $this->solde_initial + $debit - $credit;
        return $solde;
    }

    public function getSoldeTypeAttribute()
    {
        $solde = $this->solde;
        return [
            'montant' => abs($solde),
            'type' => $solde > 0 ? 'debit' : ($solde < 0 ? 'credit' : 'zero')
        ];
    }
}
