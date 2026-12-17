<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Params;

use AdOceanSdk\RequestParams;

class ProjectToolsCompensateHistoryListGetParams extends RequestParams
{

    /**
     * @var int $advertiser_id 
     */
    public int $advertiser_id;

    /**
     * @var int $project_id 
     */
    public int $project_id;

    /**
     * @var int $schedule_id 
     */
    public int $schedule_id;

}