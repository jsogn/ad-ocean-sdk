<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Data;

use AdOceanSdk\Kernel\Data\Data;

// 操作失败的账户列表
class EbpGroupBindAccountCreatePostResponseFailedAccountsData extends Data
{

    /**
     * @var int $err_code 失败返回码
     */
    public int $err_code;

    /**
     * @var string $err_msg 失败原因
     */
    public string $err_msg;

    /**
     * @var int $account_id 失败账户ID
     */
    public int $account_id;

}