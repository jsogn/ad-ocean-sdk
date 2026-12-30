<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Data;

use AdOceanSdk\Kernel\Data\Data;

// 开户账户归属用户，需当前组织成员或下级子组织成员；解析优先级：userId > email > mobile
class EbpAccountCreatePostParamOwnerUserData extends Data
{

    /**
     * @var int $user_id 已解析出的目标用户uid，优先使用
     */
    public int $user_id;

    /**
     * @var string $email 目标用户邮箱；未传userId时使用，email和mobile同时传时优先使用email
     */
    public string $email;

    /**
     * @var string $mobile 目标用户手机号；仅在未传userId和email时使用
     */
    public string $mobile;

}