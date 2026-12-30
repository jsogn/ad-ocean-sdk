<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Params;

use AdOceanSdk\RequestParams;

class EbpSubGroupCreatePostParams extends RequestParams
{

    /**
     * @var int $enterprise_organization_id 父节点组织ID
     */
    public int $enterprise_organization_id;

    /**
     * @var string $name 子组织名称
     */
    public string $name;

}