<?php

namespace Andyts93\LaravelOvoko\Facades;

/**
 * @method static array getManufacturers()
 * @method static array getModels(int $brandId)
 * @method static array getCarStatuses()
 * @method static array getPartStatuses()
 * @method static array getPartQualities()
 * @method static array importCar(array $params)
 * @method static array importPart(array $params)
 */
class OvokoApi extends \Illuminate\Support\Facades\Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'ovoko-api';
    }
}
