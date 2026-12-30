<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Data;

use AdOceanSdk\Kernel\Data\Data;

// 过滤器
class EbpTaskInfoGetGetParamFilterData extends Data
{

    /**
     * @var int $account_id 通过account_id过滤查询
     */
    public int $account_id;

    /**
     * @var string $sub_task_status 筛选任务中的处理状态 可选值: SUCCESS 执行成功FAILED 执行失败
     */
    public string $sub_task_status;

}