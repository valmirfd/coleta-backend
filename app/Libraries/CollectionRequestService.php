<?php

declare(strict_types=1);

namespace App\Libraries;

use App\Models\CollectionRequestModel;
use App\Models\CompanyModel;
use App\Models\WasteTypeModel;
use CodeIgniter\Shield\Models\UserModel;

class CollectionRequestService
{
    private CollectionRequestModel $builder;

    public function __construct()
    {
        $this->builder = model(CollectionRequestModel::class);
    }

    public function all(): array
    {

        $collections = $this->builder
            ->orderBy('id', 'DESC')
            ->asObject()
            ->findAll();

        if (empty($collections)) {
            return [];
        }

        $collections = $this->relateForeingData($collections);

        return $collections;
    }

    public function allFromUser(): array
    {
        $this->builder->where('user_id', auth()->user()->id);

        $collections = $this->builder
            ->orderBy('id', 'DESC')
            ->asObject()
            ->findAll();

        if (empty($collections)) {
            return [];
        }

        $collections = $this->relateForeingData($collections);

        return $collections;
    }

    public function getByIdFromUser(string|int $id): object|null
    {
        $this->builder->where('user_id', auth()->user()->id);

        $collection = $this->builder->asObject()->find($id);

        return $collection === null ? null : $this->relateForeingData([$collection])[0];
    }

    public function getById(string|int $id): object|null
    {

        $collection = $this->builder->asObject()->find($id);

        return $collection === null ? null : $this->relateForeingData([$collection])[0];
    }

    private function relateForeingData(array $collections): array
    {
        $wasteTypes = model(WasteTypeModel::class)
            ->whereIn('id', array_column($collections, 'waste_type_id'))
            ->asObject()
            ->findAll();

        $companies = model(CompanyModel::class)
            ->whereIn('id', array_column($collections, 'company_id'))
            ->asObject()
            ->findAll();

        $users = model(UserModel::class)
            ->whereIn('id', array_column($collections, 'user_id'))
            ->asObject()
            ->findAll();



        foreach ($collections as &$collection) {

            foreach ($wasteTypes as $waste) {
                if ((int) $collection->waste_type_id === (int) $waste->id) {
                    $collection->waste_type = $waste;
                    break;
                }
            }

            foreach ($companies as $company) {
                if ((int) $collection->company_id === (int) $company->id) {
                    $collection->company = $company;
                    break;
                }
            }

            foreach ($users as $user) {
                if ((int) $collection->user_id === (int) $user->id) {
                    $collection->user = $user;
                    break;
                }
            }
        }

        return $collections;
    }
}
