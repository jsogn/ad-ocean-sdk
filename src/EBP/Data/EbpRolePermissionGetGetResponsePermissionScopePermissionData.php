<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Data;

use AdOceanSdk\Kernel\Data\Data;

// 当前角色拥有的权限点列表
class EbpRolePermissionGetGetResponsePermissionScopePermissionData extends Data
{

    /**
     * @var string $permission_name 权限点名称
     */
    public string $permission_name;

    /**
     * @var array<string> $path 权限点对应的开放平台接口 Path 列表
     */
    public array $path;

}