<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Data;

use AdOceanSdk\Kernel\Data\Data;

// json返回值
class EbpTaskInfoGetGetResponseData extends Data
{

    /**
     * @var string $task_id 任务ID
     */
    public string $task_id;

    /**
     * @var string $task_status 任务状态/进度，枚举值：UNKNOWN 未知状态RUNNING 任务执行中DONE已完成，全部成功FAILED任务执行失败EXPIRED任务执行过长，已过期PARTIAL_SUCCESS任务执行完成，部分执行成功
     */
    public string $task_status;

    /**
     * @var int $total_cnt 任务已执行总行数
     */
    public int $total_cnt;

    /**
     * @var int $success_cnt 任务成功行数量
     */
    public int $success_cnt;

    /**
     * @var int $fail_cnt 任务失败行数量
     */
    public int $fail_cnt;

    /**
     * @var array<\AdOceanSdk\EBP\Data\EbpTaskInfoGetGetResponseAccountRowsData> $account_rows 任务详情，每个账户执行情况
     */
    public array $account_rows;

}