<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Data;

use AdOceanSdk\Kernel\Data\Data;

// 绑定方式
class EbpGroupBindAccountCreatePostParamBindModelData extends Data
{

    /**
     * @var string $apply_bind_type 绑定方式，可选值: COMPANY_BIND 通过主体公司ID方式绑定CUSTOMER_BIND 通过客户ID方式绑定
     */
    public string $apply_bind_type;

    /**
     * @var int $company_id 主体公司ID，apply_bind_type =COMPANY_BIND时有效且必填
     */
    public int $company_id;

    /**
     * @var int $customer_id 客户ID，apply_bind_type =CUSTOMER_BIND时有效且必填
     */
    public int $customer_id;

}