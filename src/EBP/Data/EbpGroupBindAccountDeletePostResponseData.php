<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Data;

use AdOceanSdk\Kernel\Data\Data;

// json返回值
class EbpGroupBindAccountDeletePostResponseData extends Data
{

    /**
     * @var array<\AdOceanSdk\EBP\Data\EbpGroupBindAccountDeletePostResponseFailedAccountsData> $failed_accounts 执行失败的账户列表
     */
    public array $failed_accounts;

    /**
     * @var bool $is_async 是否异步执行账户数量超出30个账户数量时，异步执行
     */
    public bool $is_async;

    /**
     * @var int $task_id 异步执行时的任务ID，可通过【查看异步任务执行进度/结果】接口查看进度
     */
    public int $task_id;

}