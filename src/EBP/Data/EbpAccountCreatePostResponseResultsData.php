<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Data;

use AdOceanSdk\Kernel\Data\Data;

// 处理结果
class EbpAccountCreatePostResponseResultsData extends Data
{

    /**
     * @var string $account_name 账户名称
     */
    public string $account_name;

    /**
     * @var int $account_id 账户ID，仅开通成功时返回
     */
    public int $account_id;

    /**
     * @var int $code 0:成功，其它失败
     */
    public int $code;

    /**
     * @var string $message 失败原因
     */
    public string $message;

}