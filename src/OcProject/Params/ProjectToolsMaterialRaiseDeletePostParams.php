<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Params;

use AdOceanSdk\RequestParams;

class ProjectToolsMaterialRaiseDeletePostParams extends RequestParams
{

    /**
     * @var int $advertiser_id 投放账户id
     */
    public int $advertiser_id;

    /**
     * @var array<int> $schedule_ids 调控任务id
     */
    public array $schedule_ids;

}