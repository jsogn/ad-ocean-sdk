<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Response;

use AdOceanSdk\Kernel\Data\Data;
use AdOceanSdk\Kernel\Interface\ResponseInterface;
use AdOceanSdk\Kernel\Trait\ResponseTrait;

class ProjectToolsMaterialRaiseGetResponse extends Data implements ResponseInterface
{
    use ResponseTrait;


    /**
     * @var \AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseGetResponseData $data json返回值
     */
    public \AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseGetResponseData $data;

    public function getData(): \AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseGetResponseData
    {
        return $this->data;
    }
}