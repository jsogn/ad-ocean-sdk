<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Data;

use AdOceanSdk\Kernel\Data\Data;

// 项目7日内删除次数
class ProjectToolsMaterialRaiseDeletePostResponseDeleteNumberListData extends Data
{

    /**
     * @var int $project_id 项目ID
     */
    public int $project_id;

    /**
     * @var int $delete_number 该项目近7个自然日计入统计的素材起量任务删除次数
     */
    public int $delete_number;

}