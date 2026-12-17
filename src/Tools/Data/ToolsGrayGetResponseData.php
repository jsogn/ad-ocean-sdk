<?php

declare(strict_types=1);

namespace AdOceanSdk\Tools\Data;

use AdOceanSdk\Kernel\Data\Data;

// json返回值
class ToolsGrayGetResponseData extends Data
{

    /**
     * @var array<\AdOceanSdk\Tools\Data\ToolsGrayGetResponseListData> $list 命中白名单请求
     */
    public array $list;

}