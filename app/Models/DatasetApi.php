<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DatasetApi extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'tbl_dataset_apis';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'id_opd',
        'datasets_id',
        'judul',
        'sifat_datasets',
        'id_sektor',
        'api_token',
        'endpoint_url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function opd()
    {
        return $this->belongsTo(Opd::class, 'id_opd');
    }

    public function dataset()
    {
        return $this->belongsTo(Datasets::class, 'datasets_id');
    }

    public function sektor()
    {
        return $this->belongsTo(Sektor::class, 'id_sektor');
    }

    public function logs()
    {
        return $this->hasMany(DatasetApiLog::class, 'dataset_api_id');
    }
}
