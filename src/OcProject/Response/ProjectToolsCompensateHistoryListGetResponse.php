<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Response;

use AdOceanSdk\Kernel\Data\Data;
use AdOceanSdk\Kernel\Interface\ResponseInterface;
use AdOceanSdk\Kernel\Trait\ResponseTrait;

class ProjectToolsCompensateHistoryListGetResponse extends Data implements ResponseInterface
{
    use ResponseTrait;


    /**
     * @var \AdOceanSdk\OcProject\Data\ProjectToolsCompensateHistoryListGetResponseData $data json返回值
     */
    public \AdOceanSdk\OcProject\Data\ProjectToolsCompensateHistoryListGetResponseData $data;

    public function getData(): \AdOceanSdk\OcProject\Data\ProjectToolsCompensateHistoryListGetResponseData
    {
        return $this->data;
    }
}