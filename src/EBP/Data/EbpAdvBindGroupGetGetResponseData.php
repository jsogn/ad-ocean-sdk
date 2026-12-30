<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Data;

use AdOceanSdk\Kernel\Data\Data;

// json返回值
class EbpAdvBindGroupGetGetResponseData extends Data
{

    /**
     * @var array<\AdOceanSdk\EBP\Data\EbpAdvBindGroupGetGetResponseGroupInfosData> $group_infos 每个账户可能对应多个组织
     */
    public array $group_infos;

}