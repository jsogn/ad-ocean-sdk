<?php

declare(strict_types=1);

namespace AdOceanSdk\Tools\Params;

use AdOceanSdk\RequestParams;

class ToolsGrayGetParams extends RequestParams
{

    /**
     * @var int $advertiser_id 投放账户ID
     */
    public int $advertiser_id;

    /**
     * @var array<string> $gray_keys 白名单能力key，目前仅支持单次查询1个白名单能力key，允许值见【附录-枚举值-白名单能力key】
     */
    public array $gray_keys;

    /**
     * @var string $version 白名单能力key所属版本，可选值: OLD_VERSION 巨量营销迁移白名单（默认值）UPDATED_VERSION 巨量营销升级版能力白名单，如需查询UBA、电商多直达链接等白名单能力，请传入此枚举ORG_VERSION 巨量引擎工作台能力白名单
     */
    public string $version;

    /**
     * @var int $bp_id 旧版巨量引擎工作台组织 / 升级版巨量引擎工作台根节点组织ID。如选择version=ORG_VERSION，请传入该字段。
     */
    public int $bp_id;

}