<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Response;

use AdOceanSdk\Kernel\Data\Data;
use AdOceanSdk\Kernel\Interface\ResponseInterface;
use AdOceanSdk\Kernel\Trait\ResponseTrait;

class EbpAdvBindGroupGetGetResponse extends Data implements ResponseInterface
{
    use ResponseTrait;


    /**
     * @var \AdOceanSdk\EBP\Data\EbpAdvBindGroupGetGetResponseData $data json返回值
     */
    public \AdOceanSdk\EBP\Data\EbpAdvBindGroupGetGetResponseData $data;

    public function getData(): \AdOceanSdk\EBP\Data\EbpAdvBindGroupGetGetResponseData
    {
        return $this->data;
    }
}