<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Response;

use AdOceanSdk\Kernel\Data\Data;
use AdOceanSdk\Kernel\Interface\ResponseInterface;
use AdOceanSdk\Kernel\Trait\ResponseTrait;

class EbpTaskInfoGetGetResponse extends Data implements ResponseInterface
{
    use ResponseTrait;


    /**
     * @var \AdOceanSdk\EBP\Data\EbpTaskInfoGetGetResponseData $data json返回值
     */
    public \AdOceanSdk\EBP\Data\EbpTaskInfoGetGetResponseData $data;

    public function getData(): \AdOceanSdk\EBP\Data\EbpTaskInfoGetGetResponseData
    {
        return $this->data;
    }
}