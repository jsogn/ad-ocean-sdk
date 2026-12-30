<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Data;

use AdOceanSdk\Kernel\Data\Data;

// 绑定的账户范围，account_ids、all_company_account、all_customer_account三选一
class EbpGroupBindAccountCreatePostParamAccountsData extends Data
{

    /**
     * @var string $account_type 账户所属业务线，可选值: AD 巨量营销账户DOU_PLUS DOU+账户LOCAL 巨量本地推账户QIANCHUAN 巨量千川账户STAR 巨量星图账户
     */
    public string $account_type;

    /**
     * @var array<int> $account_ids 传入主体公司/客户ID下所需绑定对应业务线业务账户ID，单次请求上限1000个。
     */
    public array $account_ids;

    /**
     * @var bool $all_company_account 通过主体公司ID绑定方式下设定主体公司ID管理的指定业务线下所有账户
     */
    public bool $all_company_account;

    /**
     * @var bool $all_customer_account 通过客户ID绑定方式下设定客户ID管理的指定业务线下所有账户
     */
    public bool $all_customer_account;

    /**
     * @var bool $only_active 是否只绑活跃账户仅account_type=AD 时生效，只能传true或不传（不传默认为false）
     */
    public bool $only_active;

}