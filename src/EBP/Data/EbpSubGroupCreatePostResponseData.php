<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Data;

use AdOceanSdk\Kernel\Data\Data;

// json返回值
class EbpSubGroupCreatePostResponseData extends Data
{

    /**
     * @var int $group_id 新建子组织ID，仅创建成功场景下返回
     */
    public int $group_id;

}