<?php

namespace App\Models;

use CodeIgniter\Model;

class CollectionRecordModel extends Model
{
    protected $table            = 'collection_records';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'point_id',
        'waste_type_id',
        'quantity',
        'collection_date',
        'notes',
    ];



    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
