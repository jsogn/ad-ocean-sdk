<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Data;

use AdOceanSdk\Kernel\Data\Data;

// 任务详情，每个账户执行情况
class EbpTaskInfoGetGetResponseAccountRowsData extends Data
{

    /**
     * @var int $account_id 账户ID
     */
    public int $account_id;

    /**
     * @var string $fail_msg 失败原因
     */
    public string $fail_msg;

    /**
     * @var string $sub_task_status 任务执行状态，枚举值: SUCCESS 任务成功FAILED 任务失败
     */
    public string $sub_task_status;

}