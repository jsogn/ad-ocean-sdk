<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Data;

use AdOceanSdk\Kernel\Data\Data;

// 每个账户可能对应多个组织
class EbpAdvBindGroupGetGetResponseGroupInfosData extends Data
{

    /**
     * @var int $group_id 所属组织节点ID
     */
    public int $group_id;

    /**
     * @var string $grooup_name 所属组织节点名称
     */
    public string $grooup_name;

}