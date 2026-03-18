<?php

namespace Andyts93\LaravelOvoko\Facades;

use Carbon\Carbon;

/**
 * @method static array getManufacturers()
 * @method static array getModels(int $brandId)
 * @method static array getCarStatuses()
 * @method static array getPartStatuses()
 * @method static array getPartQualities()
 * @method static array importCar(array $params)
 * @method static array updateCar(int $carId, array $params)
 * @method static array importPart(array $params)
 * @method static array updatePart(int $partId, array $params)
 * @method static array getOrders(Carbon $dateFrom, Carbon $dateTo)
 * @method static array changePartStatus(int $partId, int $status)
 */
class OvokoApi extends \Illuminate\Support\Facades\Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'ovoko-api';
    }
}
