<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Response;

use AdOceanSdk\Kernel\Data\Data;
use AdOceanSdk\Kernel\Interface\ResponseInterface;
use AdOceanSdk\Kernel\Trait\ResponseTrait;

class EbpGroupBindAccountDeletePostResponse extends Data implements ResponseInterface
{
    use ResponseTrait;


    /**
     * @var \AdOceanSdk\EBP\Data\EbpGroupBindAccountDeletePostResponseData $data json返回值
     */
    public \AdOceanSdk\EBP\Data\EbpGroupBindAccountDeletePostResponseData $data;

    public function getData(): \AdOceanSdk\EBP\Data\EbpGroupBindAccountDeletePostResponseData
    {
        return $this->data;
    }
}