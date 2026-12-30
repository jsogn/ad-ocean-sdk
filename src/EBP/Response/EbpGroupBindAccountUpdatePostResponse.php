<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Response;

use AdOceanSdk\Kernel\Data\Data;
use AdOceanSdk\Kernel\Interface\ResponseInterface;
use AdOceanSdk\Kernel\Trait\ResponseTrait;

class EbpGroupBindAccountUpdatePostResponse extends Data implements ResponseInterface
{
    use ResponseTrait;


    /**
     * @var \AdOceanSdk\EBP\Data\EbpGroupBindAccountUpdatePostResponseData $data json返回值
     */
    public \AdOceanSdk\EBP\Data\EbpGroupBindAccountUpdatePostResponseData $data;

    public function getData(): \AdOceanSdk\EBP\Data\EbpGroupBindAccountUpdatePostResponseData
    {
        return $this->data;
    }
}