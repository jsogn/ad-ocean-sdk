<?php

declare(strict_types=1);

namespace AdOceanSdk\Tools\Data;

use AdOceanSdk\Kernel\Data\Data;

// 命中白名单请求
class ToolsGrayGetResponseListData extends Data
{

    /**
     * @var string $gray_key 白名单能力的唯一key
     */
    public string $gray_key;

    /**
     * @var int $in_whitelist 是否命中白名单。1代表命中，0代表未命中
     */
    public int $in_whitelist;

}