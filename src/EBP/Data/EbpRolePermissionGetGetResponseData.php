<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Data;

use AdOceanSdk\Kernel\Data\Data;

// json返回值
class EbpRolePermissionGetGetResponseData extends Data
{

    /**
     * @var array<\AdOceanSdk\EBP\Data\EbpRolePermissionGetGetResponsePermissionScopeData> $permission_scope EBP 用户权限范围列表
     */
    public array $permission_scope;

}