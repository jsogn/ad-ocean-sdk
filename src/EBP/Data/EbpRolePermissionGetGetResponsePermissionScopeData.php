<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Data;

use AdOceanSdk\Kernel\Data\Data;

// EBP 用户权限范围列表
class EbpRolePermissionGetGetResponsePermissionScopeData extends Data
{

    /**
     * @var int $ebp_id 升级版巨量引擎工作台组织 ID
     */
    public int $ebp_id;

    /**
     * @var int $role_id 当前用户在该 EBP 下的角色 ID
     */
    public int $role_id;

    /**
     * @var array<\AdOceanSdk\EBP\Data\EbpRolePermissionGetGetResponsePermissionScopePermissionData> $permission 当前角色拥有的权限点列表
     */
    public array $permission;

}