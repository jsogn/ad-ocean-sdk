<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Params;

use AdOceanSdk\RequestParams;

class ProjectStdProjectToolsGetParams extends RequestParams
{

    /**
     * @var int $advertiser_id 投放账户ID
     */
    public int $advertiser_id;

    /**
     * @var array<int> $project_ids 项目ID列表，长度[1,10]
     */
    public array $project_ids;

}