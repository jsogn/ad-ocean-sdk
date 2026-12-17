<?php

declare(strict_types=1);

namespace AdOceanSdk\Tools\Response;

use AdOceanSdk\Kernel\Data\Data;
use AdOceanSdk\Kernel\Interface\ResponseInterface;
use AdOceanSdk\Kernel\Trait\ResponseTrait;

class ToolsGrayGetResponse extends Data implements ResponseInterface
{
    use ResponseTrait;


    /**
     * @var \AdOceanSdk\Tools\Data\ToolsGrayGetResponseData $data json返回值
     */
    public \AdOceanSdk\Tools\Data\ToolsGrayGetResponseData $data;

    public function getData(): \AdOceanSdk\Tools\Data\ToolsGrayGetResponseData
    {
        return $this->data;
    }
}