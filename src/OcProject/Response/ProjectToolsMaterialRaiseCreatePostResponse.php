<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Response;

use AdOceanSdk\Kernel\Data\Data;
use AdOceanSdk\Kernel\Interface\ResponseInterface;
use AdOceanSdk\Kernel\Trait\ResponseTrait;

class ProjectToolsMaterialRaiseCreatePostResponse extends Data implements ResponseInterface
{
    use ResponseTrait;


    /**
     * @var \AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseCreatePostResponseData $data json返回值
     */
    public \AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseCreatePostResponseData $data;

    public function getData(): \AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseCreatePostResponseData
    {
        return $this->data;
    }
}