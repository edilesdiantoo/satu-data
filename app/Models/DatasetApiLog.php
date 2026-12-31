<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DatasetApiLog extends Model
{
    use HasFactory;

    protected $table = 'tbl_dataset_api_logs';

    protected $fillable = [
        'dataset_api_id',
        'datasets_id',
        'user_id',
        'id_opd',
        'auth_method',
        'is_system_call',
        'ip_address',
        'origin_host',
        'user_agent',
    ];

    protected $casts = [
        'is_system_call' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function opd()
    {
        return $this->belongsTo(Opd::class, 'id_opd');
    }

    public function datasetApi()
    {
        return $this->belongsTo(DatasetApi::class, 'dataset_api_id');
    }
}
