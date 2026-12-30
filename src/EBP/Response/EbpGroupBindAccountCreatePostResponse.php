<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Response;

use AdOceanSdk\Kernel\Data\Data;
use AdOceanSdk\Kernel\Interface\ResponseInterface;
use AdOceanSdk\Kernel\Trait\ResponseTrait;

class EbpGroupBindAccountCreatePostResponse extends Data implements ResponseInterface
{
    use ResponseTrait;


    /**
     * @var \AdOceanSdk\EBP\Data\EbpGroupBindAccountCreatePostResponseData $data json返回值
     */
    public \AdOceanSdk\EBP\Data\EbpGroupBindAccountCreatePostResponseData $data;

    public function getData(): \AdOceanSdk\EBP\Data\EbpGroupBindAccountCreatePostResponseData
    {
        return $this->data;
    }
}