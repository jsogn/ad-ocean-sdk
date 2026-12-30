<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Params;

use AdOceanSdk\RequestParams;

class EbpAccountCreatePostParams extends RequestParams
{

    /**
     * @var int $enterprise_organization_id 所需操作的组织节点ID
     */
    public int $enterprise_organization_id;

    /**
     * @var int $company_id 主体公司ID（需组织认证的主体，可通过“获取组织认证及授权主体列表”接口查询）
     */
    public int $company_id;

    /**
     * @var int $customer_id 客户ID
     */
    public int $customer_id;

    /**
     * @var array<string> $new_account_names 账户名称单次请求最多创建10个账户
     */
    public array $new_account_names;

    /**
     * @var \AdOceanSdk\EBP\Data\EbpAccountCreatePostParamOwnerUserData $owner_user 开户账户归属用户，需当前组织成员或下级子组织成员；解析优先级：userId > email > mobile
     */
    public \AdOceanSdk\EBP\Data\EbpAccountCreatePostParamOwnerUserData $owner_user;

}