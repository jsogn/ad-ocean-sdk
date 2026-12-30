<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Params;

use AdOceanSdk\RequestParams;

class EbpGroupBindAccountCreatePostParams extends RequestParams
{

    /**
     * @var int $enterprise_organization_id 绑定的目标组织
     */
    public int $enterprise_organization_id;

    /**
     * @var \AdOceanSdk\EBP\Data\EbpGroupBindAccountCreatePostParamBindModelData $bind_model 绑定方式
     */
    public \AdOceanSdk\EBP\Data\EbpGroupBindAccountCreatePostParamBindModelData $bind_model;

    /**
     * @var array<\AdOceanSdk\EBP\Data\EbpGroupBindAccountCreatePostParamAccountsData> $accounts 绑定的账户范围，account_ids、all_company_account、all_customer_account三选一
     */
    public array $accounts;

}