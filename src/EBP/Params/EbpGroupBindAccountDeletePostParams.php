<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Params;

use AdOceanSdk\RequestParams;

class EbpGroupBindAccountDeletePostParams extends RequestParams
{

    /**
     * @var int $enterprise_organization_id 工作台组织ID
     */
    public int $enterprise_organization_id;

    /**
     * @var array<\AdOceanSdk\EBP\Data\EbpGroupBindAccountDeletePostParamAccountsData> $accounts 选择需要解绑的账户范围
     */
    public array $accounts;

}