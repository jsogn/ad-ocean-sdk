<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Data;

use AdOceanSdk\Kernel\Data\Data;

// json返回值
class ProjectToolsCostProtectStatusGetResponseData extends Data
{

    /**
     * @var array<\AdOceanSdk\OcProject\Data\ProjectToolsCostProtectStatusGetResponseListData> $list 调控任务列表
     */
    public array $list;

}