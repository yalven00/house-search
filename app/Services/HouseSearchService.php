<?php

namespace App\Services;

use App\Models\House;
use Illuminate\Database\Eloquent\Builder;

class HouseSearchService
{
    public function search(array $filters)
    {
        $query = House::query();

        if (!empty($filters['name'])) {
            $query->where('name', 'like', '%' . $filters['name'] . '%');
        }

        if (!empty($filters['bedrooms'])) {
            $query->where('bedrooms', $filters['bedrooms']);
        }

        if (!empty($filters['bathrooms'])) {
            $query->where('bathrooms', $filters['bathrooms']);
        }

        if (!empty($filters['storeys'])) {
            $query->where('storeys', $filters['storeys']);
        }

        if (!empty($filters['garages'])) {
            $query->where('garages', $filters['garages']);
        }

        if (!empty($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        return $query->get();
    }
}