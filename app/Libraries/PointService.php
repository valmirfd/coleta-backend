<?php

declare(strict_types=1);

namespace App\Libraries;

use App\Models\CollectionRecordModel;
use App\Models\PointModel;
use App\Models\RouteModel;
use App\Models\WasteTypeModel;

class PointService
{
    private PointModel $builder;

    public function __construct()
    {
        $this->builder = model(PointModel::class);
    }

    public function all(): array
    {

        $points = $this->builder->asObject()->findAll();

        if (empty($points)) {
            return [];
        }

        //Relacionamos os dados que um ponto de coleta possui
        $points = $this->relateForeingData($points);


        return $points;
    }

    public function getById(int|string $id): object|null
    {
        $point = $this->builder->asObject()->find($id);

        return $point === null ? null : $this->relateForeingData([$point])[0];
    }

    private function relateForeingData(array $points): array
    {
        $routesIds = array_column($points, 'route_id');
        $pointsIds = array_column($points, 'id');

        $routes = model(RouteModel::class)
            ->whereIn('id', $routesIds)
            ->asObject()
            ->findAll();

        $collectionsRecords = model(CollectionRecordModel::class)
            ->whereIn('point_id', $pointsIds)
            ->asObject()
            ->findAll();

        $wasteTypesIds = array_column($collectionsRecords, 'waste_type_id');

        $wasteTypes = empty($wasteTypesIds) ? [] : model(WasteTypeModel::class)
            ->whereIn('id', $wasteTypesIds)
            ->asObject()
            ->findAll();

        foreach ($collectionsRecords as &$collection) {
            foreach ($wasteTypes as $waste) {
                if ((int) $collection->waste_type_id === (int) $waste->id) {
                    $collection->waste_type = $waste;
                    break;
                }
            }
        }

        foreach ($points as &$point) {

            $point->collections_records = array_filter($collectionsRecords, function ($collection) use ($point) {
                return (int) $collection->point_id === (int) $point->id;
            });

            foreach ($routes as $route) {
                if ((int) $point->route_id === (int) $route->id) {
                    $point->route = $route;
                    break;
                }
            }
        }

        return $points;
    }
}
