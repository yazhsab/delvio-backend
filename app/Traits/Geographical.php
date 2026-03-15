<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait Geographical
{
    public static function scopeDistance(Builder $query, float $latitude, float $longitude): Builder
    {
        $latColumn = static::getLatColumn();
        $lngColumn = static::getLngColumn();

        $query->selectRaw("
            *, ( 6371 * acos( cos( radians(?) ) * cos( radians(CAST({$latColumn} AS DOUBLE PRECISION)) )
            * cos( radians(CAST({$lngColumn} AS DOUBLE PRECISION)) - radians(?) ) + sin( radians(?) )
            * sin( radians(CAST({$latColumn} AS DOUBLE PRECISION)) ) ) ) AS distance
        ", [$latitude, $longitude, $latitude]);

        return $query;
    }

    public static function getLatColumn(): string
    {
        return defined('static::LATITUDE') ? static::LATITUDE : 'latitude';
    }

    public static function getLngColumn(): string
    {
        return defined('static::LONGITUDE') ? static::LONGITUDE : 'longitude';
    }
}
