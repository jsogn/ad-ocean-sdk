<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Data;

use AdOceanSdk\Kernel\Data\Data;

// 
class EbpAdvertiserAllListGetResponseAccountsData extends Data
{

    /**
     * @var int $account_id 
     */
    public int $account_id;

    /**
     * @var string $name 
     */
    public string $name;

}