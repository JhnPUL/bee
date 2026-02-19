<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlockchainConfig extends Model
{
    protected $fillable = [
        'smart_contract_name','contract_address','network_name',
        'chain_id','contract_version','wallet_label','wallet_public_key',
        'created_by',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
