<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Response;

use AdOceanSdk\Kernel\Data\Data;
use AdOceanSdk\Kernel\Interface\ResponseInterface;
use AdOceanSdk\Kernel\Trait\ResponseTrait;

class ProjectStdProjectToolsGetResponse extends Data implements ResponseInterface
{
    use ResponseTrait;


    /**
     * @var \AdOceanSdk\OcProject\Data\ProjectStdProjectToolsGetResponseData $data json返回值
     */
    public \AdOceanSdk\OcProject\Data\ProjectStdProjectToolsGetResponseData $data;

    public function getData(): \AdOceanSdk\OcProject\Data\ProjectStdProjectToolsGetResponseData
    {
        return $this->data;
    }
}