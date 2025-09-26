<?php

namespace App\Models;

use CodeIgniter\Model;

class CollectionRequestModel extends Model
{
    protected $table            = 'collection_requests';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id',
        'waste_type_id',
        'company_id',
        'quantity',
        'preferred_date',
        'status',
        'address',
    ];



    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';




    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['setUserId'];

    protected function setUserId(array $data): array
    {
        if (isset($data['data'])) {

            $data['data']['user_id'] = auth()->user()->id;
        }

        return $data;
    }
}
