<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Response;

use AdOceanSdk\Kernel\Data\Data;
use AdOceanSdk\Kernel\Interface\ResponseInterface;
use AdOceanSdk\Kernel\Trait\ResponseTrait;

class EbpRolePermissionGetGetResponse extends Data implements ResponseInterface
{
    use ResponseTrait;


    /**
     * @var \AdOceanSdk\EBP\Data\EbpRolePermissionGetGetResponseData $data json返回值
     */
    public \AdOceanSdk\EBP\Data\EbpRolePermissionGetGetResponseData $data;

    public function getData(): \AdOceanSdk\EBP\Data\EbpRolePermissionGetGetResponseData
    {
        return $this->data;
    }
}