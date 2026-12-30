<?php

return [
    /**
    * @desc 批量查询账户余额
    * @doc  https://open.oceanengine.com/labels/7/docs/1799006604968971
    **/
    'openAccountFundGetGetApi' => [
        'desc' => '批量查询账户余额',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1799006604968971',
        'call' => AdOceanSdk\Fund\Api\AccountFundGetGetApi::class,
        'params' => AdOceanSdk\Fund\Params\AccountFundGetGetParams::class,
        'response' => AdOceanSdk\Fund\Response\AccountFundGetGetResponse::class,
    ],
    /**
    * @desc 获取素材派生数据（计划维度）
    * @doc  https://open.oceanengine.com/labels/7/docs/1755177028152324
    **/
    'openAdMetricsGetGetApi' => [
        'desc' => '获取素材派生数据（计划维度）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1755177028152324',
        'call' => AdOceanSdk\Advertising\Api\AdMetricsGetGetApi::class,
        'params' => AdOceanSdk\Advertising\Params\AdMetricsGetGetParams::class,
        'response' => AdOceanSdk\Advertising\Response\AdMetricsGetGetResponse::class,
    ],
    /**
    * @desc 引流下单转化信息获取
    * @doc  https://open.oceanengine.com/labels/7/docs/1774836168252548
    **/
    'openAdvConvertOleConvertPostApi' => [
        'desc' => '引流下单转化信息获取',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1774836168252548',
        'call' => AdOceanSdk\Tools\Api\AdvConvertOleConvertPostApi::class,
        'params' => AdOceanSdk\Tools\Params\AdvConvertOleConvertPostParams::class,
        'response' => AdOceanSdk\Tools\Response\AdvConvertOleConvertPostResponse::class,
    ],
    /**
    * @desc 获取广告主账户头像
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710512904192
    **/
    'openAdvertiserAvatarGetApi' => [
        'desc' => '获取广告主账户头像',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710512904192',
        'call' => AdOceanSdk\Advertiser\Api\AdvertiserAvatarGetApi::class,
        'params' => AdOceanSdk\Advertiser\Params\AdvertiserAvatarGetParams::class,
        'response' => AdOceanSdk\Advertiser\Response\AdvertiserAvatarGetResponse::class,
    ],
    /**
    * @desc 更新广告主账户头像
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710512435215
    **/
    'openAdvertiserAvatarSubmitPostApi' => [
        'desc' => '更新广告主账户头像',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710512435215',
        'call' => AdOceanSdk\Advertiser\Api\AdvertiserAvatarSubmitPostApi::class,
        'params' => AdOceanSdk\Advertiser\Params\AdvertiserAvatarSubmitPostParams::class,
        'response' => AdOceanSdk\Advertiser\Response\AdvertiserAvatarSubmitPostResponse::class,
    ],
    /**
    * @desc 获取广告主账户头像ID
    * @doc  https://open.oceanengine.com/labels/7/docs/1794039016601604
    **/
    'openAdvertiserAvatarUploadPostApi' => [
        'desc' => '获取广告主账户头像ID',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1794039016601604',
        'call' => AdOceanSdk\Advertiser\Api\AdvertiserAvatarUploadPostApi::class,
        'params' => AdOceanSdk\Advertiser\Params\AdvertiserAvatarUploadPostParams::class,
        'response' => AdOceanSdk\Advertiser\Response\AdvertiserAvatarUploadPostResponse::class,
    ],
    /**
    * @desc 获取账户日预算
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710531128335
    **/
    'openAdvertiserBudgetGetApi' => [
        'desc' => '获取账户日预算',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710531128335',
        'call' => AdOceanSdk\Advertising\Api\AdvertiserBudgetGetApi::class,
        'params' => AdOceanSdk\Advertising\Params\AdvertiserBudgetGetParams::class,
        'response' => AdOceanSdk\Advertising\Response\AdvertiserBudgetGetResponse::class,
    ],
    /**
    * @desc 更新账户日预算
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710531631116
    **/
    'openAdvertiserBudgetUpdatePostApi' => [
        'desc' => '更新账户日预算',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710531631116',
        'call' => AdOceanSdk\Advertising\Api\AdvertiserBudgetUpdatePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\AdvertiserBudgetUpdatePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\AdvertiserBudgetUpdatePostResponse::class,
    ],
    /**
    * @desc 查询推广产品资质规则配置
    * @doc  https://open.oceanengine.com/labels/7/docs/1776710970860551
    **/
    'openAdvertiserDeliveryPkgConfigGetApi' => [
        'desc' => '查询推广产品资质规则配置',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1776710970860551',
        'call' => AdOceanSdk\Advertiser\Api\AdvertiserDeliveryPkgConfigGetApi::class,
        'params' => AdOceanSdk\Advertiser\Params\AdvertiserDeliveryPkgConfigGetParams::class,
        'response' => AdOceanSdk\Advertiser\Response\AdvertiserDeliveryPkgConfigGetResponse::class,
    ],
    /**
    * @desc 查询推广产品资质
    * @doc  https://open.oceanengine.com/labels/7/docs/1776711148266572
    **/
    'openAdvertiserDeliveryPkgGetApi' => [
        'desc' => '查询推广产品资质',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1776711148266572',
        'call' => AdOceanSdk\Advertiser\Api\AdvertiserDeliveryPkgGetApi::class,
        'params' => AdOceanSdk\Advertiser\Params\AdvertiserDeliveryPkgGetParams::class,
        'response' => AdOceanSdk\Advertiser\Response\AdvertiserDeliveryPkgGetResponse::class,
    ],
    /**
    * @desc 提交/编辑推广产品资质
    * @doc  https://open.oceanengine.com/labels/7/docs/1776711210685572
    **/
    'openAdvertiserDeliveryPkgSubmitPostApi' => [
        'desc' => '提交/编辑推广产品资质',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1776711210685572',
        'call' => AdOceanSdk\Advertiser\Api\AdvertiserDeliveryPkgSubmitPostApi::class,
        'params' => AdOceanSdk\Advertiser\Params\AdvertiserDeliveryPkgSubmitPostParams::class,
        'response' => AdOceanSdk\Advertiser\Response\AdvertiserDeliveryPkgSubmitPostResponse::class,
    ],
    /**
    * @desc 查询投放资质（新版）
    * @doc  https://open.oceanengine.com/labels/7/docs/1761500990156815
    **/
    'openAdvertiserDeliveryQualificationListGetApi' => [
        'desc' => '查询投放资质（新版）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1761500990156815',
        'call' => AdOceanSdk\Advertiser\Api\AdvertiserDeliveryQualificationListGetApi::class,
        'params' => AdOceanSdk\Advertiser\Params\AdvertiserDeliveryQualificationListGetParams::class,
        'response' => AdOceanSdk\Advertiser\Response\AdvertiserDeliveryQualificationListGetResponse::class,
    ],
    /**
    * @desc 提交投放资质（新版）
    * @doc  https://open.oceanengine.com/labels/7/docs/1761501324513352
    **/
    'openAdvertiserDeliveryQualificationSubmitPostApi' => [
        'desc' => '提交投放资质（新版）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1761501324513352',
        'call' => AdOceanSdk\Advertiser\Api\AdvertiserDeliveryQualificationSubmitPostApi::class,
        'params' => AdOceanSdk\Advertiser\Params\AdvertiserDeliveryQualificationSubmitPostParams::class,
        'response' => AdOceanSdk\Advertiser\Response\AdvertiserDeliveryQualificationSubmitPostResponse::class,
    ],
    /**
    * @desc 查询账户日流水
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710526682112
    **/
    'openAdvertiserFundDailyStatGetApi' => [
        'desc' => '查询账户日流水',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710526682112',
        'call' => AdOceanSdk\Advertiser\Api\AdvertiserFundDailyStatGetApi::class,
        'params' => AdOceanSdk\Advertiser\Params\AdvertiserFundDailyStatGetParams::class,
        'response' => AdOceanSdk\Advertiser\Response\AdvertiserFundDailyStatGetResponse::class,
    ],
    /**
    * @desc 查询账号余额
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710526192652
    **/
    'openAdvertiserFundGetApi' => [
        'desc' => '查询账号余额',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710526192652',
        'call' => AdOceanSdk\Advertiser\Api\AdvertiserFundGetApi::class,
        'params' => AdOceanSdk\Advertiser\Params\AdvertiserFundGetParams::class,
        'response' => AdOceanSdk\Advertiser\Response\AdvertiserFundGetResponse::class,
    ],
    /**
    * @desc 查询账号流水明细
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710527205388
    **/
    'openAdvertiserFundTransactionGetApi' => [
        'desc' => '查询账号流水明细',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710527205388',
        'call' => AdOceanSdk\Advertiser\Api\AdvertiserFundTransactionGetApi::class,
        'params' => AdOceanSdk\Advertiser\Params\AdvertiserFundTransactionGetParams::class,
        'response' => AdOceanSdk\Advertiser\Response\AdvertiserFundTransactionGetResponse::class,
    ],
    /**
    * @desc 获取广告主信息
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710508983311
    **/
    'openAdvertiserInfoGetApi' => [
        'desc' => '获取广告主信息',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710508983311',
        'call' => AdOceanSdk\Advertiser\Api\AdvertiserInfoGetApi::class,
        'params' => AdOceanSdk\Advertiser\Params\AdvertiserInfoGetParams::class,
        'response' => AdOceanSdk\Advertiser\Response\AdvertiserInfoGetResponse::class,
    ],
    /**
    * @desc 获取广告主公开信息
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710511950860
    **/
    'openAdvertiserPublicInfoGetApi' => [
        'desc' => '获取广告主公开信息',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710511950860',
        'call' => AdOceanSdk\Advertiser\Api\AdvertiserPublicInfoGetApi::class,
        'params' => AdOceanSdk\Advertiser\Params\AdvertiserPublicInfoGetParams::class,
        'response' => AdOceanSdk\Advertiser\Response\AdvertiserPublicInfoGetResponse::class,
    ],
    /**
    * @desc 获取主体资质（新版）
    * @doc  https://open.oceanengine.com/labels/7/docs/1743294338713611
    **/
    'openAdvertiserQualificationGetApi' => [
        'desc' => '获取主体资质（新版）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1743294338713611',
        'call' => AdOceanSdk\Advertiser\Api\AdvertiserQualificationGetApi::class,
        'params' => AdOceanSdk\Advertiser\Params\AdvertiserQualificationGetParams::class,
        'response' => AdOceanSdk\Advertiser\Response\AdvertiserQualificationGetResponse::class,
    ],
    /**
    * @desc 提交主体资质（新版）
    * @doc  https://open.oceanengine.com/labels/7/docs/1743294661429259
    **/
    'openAdvertiserQualificationSubmitPostApi' => [
        'desc' => '提交主体资质（新版）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1743294661429259',
        'call' => AdOceanSdk\Advertiser\Api\AdvertiserQualificationSubmitPostApi::class,
        'params' => AdOceanSdk\Advertiser\Params\AdvertiserQualificationSubmitPostParams::class,
        'response' => AdOceanSdk\Advertiser\Response\AdvertiserQualificationSubmitPostResponse::class,
    ],
    /**
    * @desc 查询账户可转余额
    * @doc  https://open.oceanengine.com/labels/7/docs/1725634464247879
    **/
    'openAdvertiserTransferableFundGetApi' => [
        'desc' => '查询账户可转余额',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1725634464247879',
        'call' => AdOceanSdk\Advertiser\Api\AdvertiserTransferableFundGetApi::class,
        'params' => AdOceanSdk\Advertiser\Params\AdvertiserTransferableFundGetParams::class,
        'response' => AdOceanSdk\Advertiser\Response\AdvertiserTransferableFundGetResponse::class,
    ],
    /**
    * @desc 修改广告主信息
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710517205007
    **/
    'openAdvertiserUpdatePostApi' => [
        'desc' => '修改广告主信息',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710517205007',
        'call' => AdOceanSdk\Advertiser\Api\AdvertiserUpdatePostApi::class,
        'params' => AdOceanSdk\Advertiser\Params\AdvertiserUpdatePostParams::class,
        'response' => AdOceanSdk\Advertiser\Response\AdvertiserUpdatePostResponse::class,
    ],
    /**
    * @desc 广告主账户复制
    * @doc  https://open.oceanengine.com/labels/7/docs/1775097300794371
    **/
    'openAgentAdvertiserCopyPostApi' => [
        'desc' => '广告主账户复制',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1775097300794371',
        'call' => AdOceanSdk\Agent\Api\AgentAdvertiserCopyPostApi::class,
        'params' => AdOceanSdk\Agent\Params\AgentAdvertiserCopyPostParams::class,
        'response' => AdOceanSdk\Agent\Response\AgentAdvertiserCopyPostResponse::class,
    ],
    /**
    * @desc 代理商管理账户列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710516003852
    **/
    'openAgentAdvertiserSelectGetApi' => [
        'desc' => '代理商管理账户列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710516003852',
        'call' => AdOceanSdk\Agent\Api\AgentAdvertiserSelectGetApi::class,
        'params' => AdOceanSdk\Agent\Params\AgentAdvertiserSelectGetParams::class,
        'response' => AdOceanSdk\Agent\Response\AgentAdvertiserSelectGetResponse::class,
    ],
    /**
    * @desc 二级代理商列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710517693452
    **/
    'openAgentChildAgentSelectGetApi' => [
        'desc' => '二级代理商列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710517693452',
        'call' => AdOceanSdk\Agent\Api\AgentChildAgentSelectGetApi::class,
        'params' => AdOceanSdk\Agent\Params\AgentChildAgentSelectGetParams::class,
        'response' => AdOceanSdk\Agent\Response\AgentChildAgentSelectGetResponse::class,
    ],
    /**
    * @desc 获取代理商信息
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710518158351
    **/
    'openAgentInfoGetApi' => [
        'desc' => '获取代理商信息',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710518158351',
        'call' => AdOceanSdk\Agent\Api\AgentInfoGetApi::class,
        'params' => AdOceanSdk\Agent\Params\AgentInfoGetParams::class,
        'response' => AdOceanSdk\Agent\Response\AgentInfoGetResponse::class,
    ],
    /**
    * @desc 提交退款交易号（方舟）
    * @doc  https://open.oceanengine.com/labels/7/docs/1766755445237824
    **/
    'openAgentRefundTransferSeqCommitPostApi' => [
        'desc' => '提交退款交易号（方舟）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1766755445237824',
        'call' => AdOceanSdk\Fund\Api\AgentRefundTransferSeqCommitPostApi::class,
        'params' => AdOceanSdk\Fund\Params\AgentRefundTransferSeqCommitPostParams::class,
        'response' => AdOceanSdk\Fund\Response\AgentRefundTransferSeqCommitPostResponse::class,
    ],
    /**
    * @desc 创建退款交易号（方舟）
    * @doc  https://open.oceanengine.com/labels/7/docs/1766755414170636
    **/
    'openAgentRefundTransferSeqCreatePostApi' => [
        'desc' => '创建退款交易号（方舟）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1766755414170636',
        'call' => AdOceanSdk\Fund\Api\AgentRefundTransferSeqCreatePostApi::class,
        'params' => AdOceanSdk\Fund\Params\AgentRefundTransferSeqCreatePostParams::class,
        'response' => AdOceanSdk\Fund\Response\AgentRefundTransferSeqCreatePostResponse::class,
    ],
    /**
    * @desc 提交转账交易号（方舟）
    * @doc  https://open.oceanengine.com/labels/7/docs/1766755371753487
    **/
    'openAgentTransferSeqCommitPostApi' => [
        'desc' => '提交转账交易号（方舟）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1766755371753487',
        'call' => AdOceanSdk\Fund\Api\AgentTransferSeqCommitPostApi::class,
        'params' => AdOceanSdk\Fund\Params\AgentTransferSeqCommitPostParams::class,
        'response' => AdOceanSdk\Fund\Response\AgentTransferSeqCommitPostResponse::class,
    ],
    /**
    * @desc 创建转账交易号（方舟）
    * @doc  https://open.oceanengine.com/labels/7/docs/1766755293435980
    **/
    'openAgentTransferSeqCreatePostApi' => [
        'desc' => '创建转账交易号（方舟）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1766755293435980',
        'call' => AdOceanSdk\Fund\Api\AgentTransferSeqCreatePostApi::class,
        'params' => AdOceanSdk\Fund\Params\AgentTransferSeqCreatePostParams::class,
        'response' => AdOceanSdk\Fund\Response\AgentTransferSeqCreatePostResponse::class,
    ],
    /**
    * @desc 查询代理商转账记录
    * @doc  https://open.oceanengine.com/labels/7/docs/1795124749017235
    **/
    'openAgentTransferTransactionRecordGetApi' => [
        'desc' => '查询代理商转账记录',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1795124749017235',
        'call' => AdOceanSdk\Fund\Api\AgentTransferTransactionRecordGetApi::class,
        'params' => AdOceanSdk\Fund\Params\AgentTransferTransactionRecordGetParams::class,
        'response' => AdOceanSdk\Fund\Response\AgentTransferTransactionRecordGetResponse::class,
    ],
    /**
    * @desc 创建异步任务
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710562799616
    **/
    'openAsyncTaskCreatePostApi' => [
        'desc' => '创建异步任务',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710562799616',
        'call' => AdOceanSdk\Report\Api\AsyncTaskCreatePostApi::class,
        'params' => AdOceanSdk\Report\Params\AsyncTaskCreatePostParams::class,
        'response' => AdOceanSdk\Report\Response\AsyncTaskCreatePostResponse::class,
    ],
    /**
    * @desc 下载任务结果
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710563878927
    **/
    'openAsyncTaskDownloadGetApi' => [
        'desc' => '下载任务结果',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710563878927',
        'call' => AdOceanSdk\Report\Api\AsyncTaskDownloadGetApi::class,
        'params' => AdOceanSdk\Report\Params\AsyncTaskDownloadGetParams::class,
        'response' => AdOceanSdk\Report\Response\AsyncTaskDownloadGetResponse::class,
    ],
    /**
    * @desc 获取任务列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710563323916
    **/
    'openAsyncTaskGetApi' => [
        'desc' => '获取任务列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710563323916',
        'call' => AdOceanSdk\Report\Api\AsyncTaskGetApi::class,
        'params' => AdOceanSdk\Report\Params\AsyncTaskGetParams::class,
        'response' => AdOceanSdk\Report\Response\AsyncTaskGetResponse::class,
    ],
    /**
    * @desc 创建定向包
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710735901711
    **/
    'openAudiencePackageCreatePostApi' => [
        'desc' => '创建定向包',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710735901711',
        'call' => AdOceanSdk\Tools\Api\AudiencePackageCreatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\AudiencePackageCreatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\AudiencePackageCreatePostResponse::class,
    ],
    /**
    * @desc 删除定向包
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710732991488
    **/
    'openAudiencePackageDeletePostApi' => [
        'desc' => '删除定向包',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710732991488',
        'call' => AdOceanSdk\Tools\Api\AudiencePackageDeletePostApi::class,
        'params' => AdOceanSdk\Tools\Params\AudiencePackageDeletePostParams::class,
        'response' => AdOceanSdk\Tools\Response\AudiencePackageDeletePostResponse::class,
    ],
    /**
    * @desc 获取定向包
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710731761676
    **/
    'openAudiencePackageGetApi' => [
        'desc' => '获取定向包',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710731761676',
        'call' => AdOceanSdk\Tools\Api\AudiencePackageGetApi::class,
        'params' => AdOceanSdk\Tools\Params\AudiencePackageGetParams::class,
        'response' => AdOceanSdk\Tools\Response\AudiencePackageGetResponse::class,
    ],
    /**
    * @desc 更新定向包
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710732349455
    **/
    'openAudiencePackageUpdatePostApi' => [
        'desc' => '更新定向包',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710732349455',
        'call' => AdOceanSdk\Tools\Api\AudiencePackageUpdatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\AudiencePackageUpdatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\AudiencePackageUpdatePostResponse::class,
    ],
    /**
    * @desc 创建预算组
    * @doc  https://open.oceanengine.com/labels/7/docs/1780159359081540
    **/
    'openBudgetGroupCreatePostApi' => [
        'desc' => '创建预算组',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1780159359081540',
        'call' => AdOceanSdk\Advertising\Api\BudgetGroupCreatePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\BudgetGroupCreatePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\BudgetGroupCreatePostResponse::class,
    ],
    /**
    * @desc 批量删除预算组
    * @doc  https://open.oceanengine.com/labels/7/docs/1780643886635008
    **/
    'openBudgetGroupDeletePostApi' => [
        'desc' => '批量删除预算组',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1780643886635008',
        'call' => AdOceanSdk\Advertising\Api\BudgetGroupDeletePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\BudgetGroupDeletePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\BudgetGroupDeletePostResponse::class,
    ],
    /**
    * @desc 获取预算组列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1780644067911818
    **/
    'openBudgetGroupListGetApi' => [
        'desc' => '获取预算组列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1780644067911818',
        'call' => AdOceanSdk\Advertising\Api\BudgetGroupListGetApi::class,
        'params' => AdOceanSdk\Advertising\Params\BudgetGroupListGetParams::class,
        'response' => AdOceanSdk\Advertising\Response\BudgetGroupListGetResponse::class,
    ],
    /**
    * @desc 获取主体下的账户列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1741479196149775
    **/
    'openBusinessPlatformCompanyAccountGetApi' => [
        'desc' => '获取主体下的账户列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1741479196149775',
        'call' => AdOceanSdk\Majordomo\Api\BusinessPlatformCompanyAccountGetApi::class,
        'params' => AdOceanSdk\Majordomo\Params\BusinessPlatformCompanyAccountGetParams::class,
        'response' => AdOceanSdk\Majordomo\Response\BusinessPlatformCompanyAccountGetResponse::class,
    ],
    /**
    * @desc 获取纵横组织下所有主体信息
    * @doc  https://open.oceanengine.com/labels/7/docs/1741478619724813
    **/
    'openBusinessPlatformCompanyInfoGetApi' => [
        'desc' => '获取纵横组织下所有主体信息',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1741478619724813',
        'call' => AdOceanSdk\Majordomo\Api\BusinessPlatformCompanyInfoGetApi::class,
        'params' => AdOceanSdk\Majordomo\Params\BusinessPlatformCompanyInfoGetParams::class,
        'response' => AdOceanSdk\Majordomo\Response\BusinessPlatformCompanyInfoGetResponse::class,
    ],
    /**
    * @desc 查询合作组织
    * @doc  https://open.oceanengine.com/labels/7/docs/1710414874245133
    **/
    'openBusinessPlatformPartnerOrganizationListGetApi' => [
        'desc' => '查询合作组织',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1710414874245133',
        'call' => AdOceanSdk\Majordomo\Api\BusinessPlatformPartnerOrganizationListGetApi::class,
        'params' => AdOceanSdk\Majordomo\Params\BusinessPlatformPartnerOrganizationListGetParams::class,
        'response' => AdOceanSdk\Majordomo\Response\BusinessPlatformPartnerOrganizationListGetResponse::class,
    ],
    /**
    * @desc 获取关联云图的广告主账户信息
    * @doc  https://open.oceanengine.com/labels/7/docs/1768100113310735
    **/
    'openCDPBrandGetApi' => [
        'desc' => '获取关联云图的广告主账户信息',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1768100113310735',
        'call' => AdOceanSdk\Advertising\Api\CDPBrandGetApi::class,
        'params' => AdOceanSdk\Advertising\Params\CDPBrandGetParams::class,
        'response' => AdOceanSdk\Advertising\Response\CDPBrandGetResponse::class,
    ],
    /**
    * @desc 获取广告组
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710532657164
    **/
    'openCampaignGetApi' => [
        'desc' => '获取广告组',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710532657164',
        'call' => AdOceanSdk\Advertising\Api\CampaignGetApi::class,
        'params' => AdOceanSdk\Advertising\Params\CampaignGetParams::class,
        'response' => AdOceanSdk\Advertising\Response\CampaignGetResponse::class,
    ],
    /**
    * @desc 获取同主体下广告主图文素材
    * @doc  https://open.oceanengine.com/labels/7/docs/1773560989475840
    **/
    'openCarouselAdGetApi' => [
        'desc' => '获取同主体下广告主图文素材',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1773560989475840',
        'call' => AdOceanSdk\File\Api\CarouselAdGetApi::class,
        'params' => AdOceanSdk\File\Params\CarouselAdGetParams::class,
        'response' => AdOceanSdk\File\Response\CarouselAdGetResponse::class,
    ],
    /**
    * @desc 上传图文
    * @doc  https://open.oceanengine.com/labels/7/docs/1773552433235140
    **/
    'openCarouselCreatePostApi' => [
        'desc' => '上传图文',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1773552433235140',
        'call' => AdOceanSdk\File\Api\CarouselCreatePostApi::class,
        'params' => AdOceanSdk\File\Params\CarouselCreatePostParams::class,
        'response' => AdOceanSdk\File\Response\CarouselCreatePostResponse::class,
    ],
    /**
    * @desc 批量删除图文
    * @doc  https://open.oceanengine.com/labels/7/docs/1773561744826380
    **/
    'openCarouselDeletePostApi' => [
        'desc' => '批量删除图文',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1773561744826380',
        'call' => AdOceanSdk\File\Api\CarouselDeletePostApi::class,
        'params' => AdOceanSdk\File\Params\CarouselDeletePostParams::class,
        'response' => AdOceanSdk\File\Response\CarouselDeletePostResponse::class,
    ],
    /**
    * @desc 获取图文素材
    * @doc  https://open.oceanengine.com/labels/7/docs/1773554026740736
    **/
    'openCarouselListGetApi' => [
        'desc' => '获取图文素材',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1773554026740736',
        'call' => AdOceanSdk\File\Api\CarouselListGetApi::class,
        'params' => AdOceanSdk\File\Params\CarouselListGetParams::class,
        'response' => AdOceanSdk\File\Response\CarouselListGetResponse::class,
    ],
    /**
    * @desc 更新图文信息
    * @doc  https://open.oceanengine.com/labels/7/docs/1773554529716228
    **/
    'openCarouselUpdatePostApi' => [
        'desc' => '更新图文信息',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1773554529716228',
        'call' => AdOceanSdk\File\Api\CarouselUpdatePostApi::class,
        'params' => AdOceanSdk\File\Params\CarouselUpdatePostParams::class,
        'response' => AdOceanSdk\File\Response\CarouselUpdatePostResponse::class,
    ],
    /**
    * @desc 工作台转账-获取最大可转余额
    * @doc  https://open.oceanengine.com/labels/7/docs/1816052561374300
    **/
    'openCgTransferCanTransferBalanceGetApi' => [
        'desc' => '工作台转账-获取最大可转余额',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1816052561374300',
        'call' => AdOceanSdk\Fund\Api\CgTransferCanTransferBalanceGetApi::class,
        'params' => AdOceanSdk\Fund\Params\CgTransferCanTransferBalanceGetParams::class,
        'response' => AdOceanSdk\Fund\Response\CgTransferCanTransferBalanceGetResponse::class,
    ],
    /**
    * @desc 工作台转账-获取可转列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1816052658391124
    **/
    'openCgTransferCanTransferTargetListGetApi' => [
        'desc' => '工作台转账-获取可转列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1816052658391124',
        'call' => AdOceanSdk\Fund\Api\CgTransferCanTransferTargetListGetApi::class,
        'params' => AdOceanSdk\Fund\Params\CgTransferCanTransferTargetListGetParams::class,
        'response' => AdOceanSdk\Fund\Response\CgTransferCanTransferTargetListGetResponse::class,
    ],
    /**
    * @desc 工作台转账-查询账户转账余额
    * @doc  https://open.oceanengine.com/labels/7/docs/1816052431206464
    **/
    'openCgTransferTransferBalanceGetApi' => [
        'desc' => '工作台转账-查询账户转账余额',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1816052431206464',
        'call' => AdOceanSdk\Fund\Api\CgTransferTransferBalanceGetApi::class,
        'params' => AdOceanSdk\Fund\Params\CgTransferTransferBalanceGetParams::class,
        'response' => AdOceanSdk\Fund\Response\CgTransferTransferBalanceGetResponse::class,
    ],
    /**
    * @desc 工作台转账-发起转账
    * @doc  https://open.oceanengine.com/labels/7/docs/1816052723776516
    **/
    'openCgTransferTransferCreatePostApi' => [
        'desc' => '工作台转账-发起转账',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1816052723776516',
        'call' => AdOceanSdk\Fund\Api\CgTransferTransferCreatePostApi::class,
        'params' => AdOceanSdk\Fund\Params\CgTransferTransferCreatePostParams::class,
        'response' => AdOceanSdk\Fund\Response\CgTransferTransferCreatePostResponse::class,
    ],
    /**
    * @desc 工作台转账-查询转账单信息
    * @doc  https://open.oceanengine.com/labels/7/docs/1816052335753539
    **/
    'openCgTransferTransferDetailGetApi' => [
        'desc' => '工作台转账-查询转账单信息',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1816052335753539',
        'call' => AdOceanSdk\Fund\Api\CgTransferTransferDetailGetApi::class,
        'params' => AdOceanSdk\Fund\Params\CgTransferTransferDetailGetParams::class,
        'response' => AdOceanSdk\Fund\Response\CgTransferTransferDetailGetResponse::class,
    ],
    /**
    * @desc 新建或修改配置，并保存到计划
    * @doc  https://open.oceanengine.com/labels/7/docs/1736244450483215
    **/
    'openCreativeAutoGenerateConfigCreatePostApi' => [
        'desc' => '新建或修改配置，并保存到计划',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1736244450483215',
        'call' => AdOceanSdk\Advertising\Api\CreativeAutoGenerateConfigCreatePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\CreativeAutoGenerateConfigCreatePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\CreativeAutoGenerateConfigCreatePostResponse::class,
    ],
    /**
    * @desc 创意详细信息（新）
    * @doc  https://open.oceanengine.com/labels/7/docs/1742668551117827
    **/
    'openCreativeDetailGetApi' => [
        'desc' => '创意详细信息（新）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1742668551117827',
        'call' => AdOceanSdk\Advertising\Api\CreativeDetailGetApi::class,
        'params' => AdOceanSdk\Advertising\Params\CreativeDetailGetParams::class,
        'response' => AdOceanSdk\Advertising\Response\CreativeDetailGetResponse::class,
    ],
    /**
    * @desc 获取创意列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710540735500
    **/
    'openCreativeGetApi' => [
        'desc' => '获取创意列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710540735500',
        'call' => AdOceanSdk\Advertising\Api\CreativeGetApi::class,
        'params' => AdOceanSdk\Advertising\Params\CreativeGetParams::class,
        'response' => AdOceanSdk\Advertising\Response\CreativeGetResponse::class,
    ],
    /**
    * @desc 获取素材派生数据（素材维度）
    * @doc  https://open.oceanengine.com/labels/7/docs/1755177023094787
    **/
    'openCreativeMaterialMetricsGetApi' => [
        'desc' => '获取素材派生数据（素材维度）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1755177023094787',
        'call' => AdOceanSdk\Advertising\Api\CreativeMaterialMetricsGetApi::class,
        'params' => AdOceanSdk\Advertising\Params\CreativeMaterialMetricsGetParams::class,
        'response' => AdOceanSdk\Advertising\Response\CreativeMaterialMetricsGetResponse::class,
    ],
    /**
    * @desc 获取创意审核建议
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710544068620
    **/
    'openCreativeRejectReasonGetApi' => [
        'desc' => '获取创意审核建议',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710544068620',
        'call' => AdOceanSdk\Advertising\Api\CreativeRejectReasonGetApi::class,
        'params' => AdOceanSdk\Advertising\Params\CreativeRejectReasonGetParams::class,
        'response' => AdOceanSdk\Advertising\Response\CreativeRejectReasonGetResponse::class,
    ],
    /**
    * @desc 获取模板（白盒策略）列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1758356001909828
    **/
    'openCreativeStrategyListGetApi' => [
        'desc' => '获取模板（白盒策略）列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1758356001909828',
        'call' => AdOceanSdk\Advertising\Api\CreativeStrategyListGetApi::class,
        'params' => AdOceanSdk\Advertising\Params\CreativeStrategyListGetParams::class,
        'response' => AdOceanSdk\Advertising\Response\CreativeStrategyListGetResponse::class,
    ],
    /**
    * @desc 获取模板详情
    * @doc  https://open.oceanengine.com/labels/7/docs/1736243716320256
    **/
    'openCreativeTemplateDetailGetGetApi' => [
        'desc' => '获取模板详情',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1736243716320256',
        'call' => AdOceanSdk\Advertising\Api\CreativeTemplateDetailGetGetApi::class,
        'params' => AdOceanSdk\Advertising\Params\CreativeTemplateDetailGetGetParams::class,
        'response' => AdOceanSdk\Advertising\Response\CreativeTemplateDetailGetGetResponse::class,
    ],
    /**
    * @desc 获取模板列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1736241054353421
    **/
    'openCreativeTemplateListGetApi' => [
        'desc' => '获取模板列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1736241054353421',
        'call' => AdOceanSdk\Advertising\Api\CreativeTemplateListGetApi::class,
        'params' => AdOceanSdk\Advertising\Params\CreativeTemplateListGetParams::class,
        'response' => AdOceanSdk\Advertising\Response\CreativeTemplateListGetResponse::class,
    ],
    /**
    * @desc 获取模板标签列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1736241004382219
    **/
    'openCreativeTemplateTagsGetApi' => [
        'desc' => '获取模板标签列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1736241004382219',
        'call' => AdOceanSdk\Advertising\Api\CreativeTemplateTagsGetApi::class,
        'params' => AdOceanSdk\Advertising\Params\CreativeTemplateTagsGetParams::class,
        'response' => AdOceanSdk\Advertising\Response\CreativeTemplateTagsGetResponse::class,
    ],
    /**
    * @desc 更改创意状态
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710543049740
    **/
    'openCreativeUpdateStatusPostApi' => [
        'desc' => '更改创意状态',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710543049740',
        'call' => AdOceanSdk\Advertising\Api\CreativeUpdateStatusPostApi::class,
        'params' => AdOceanSdk\Advertising\Params\CreativeUpdateStatusPostParams::class,
        'response' => AdOceanSdk\Advertising\Response\CreativeUpdateStatusPostResponse::class,
    ],
    /**
    * @desc 人群包列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710570721295
    **/
    'openCustomAudienceSelectGetApi' => [
        'desc' => '人群包列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710570721295',
        'call' => AdOceanSdk\DMP\Api\CustomAudienceSelectGetApi::class,
        'params' => AdOceanSdk\DMP\Params\CustomAudienceSelectGetParams::class,
        'response' => AdOceanSdk\DMP\Response\CustomAudienceSelectGetResponse::class,
    ],
    /**
    * @desc 获取纵横组织下资产账户列表（分页）
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710520884224
    **/
    'openCustomerCenterAdvertiserListGetApi' => [
        'desc' => '获取纵横组织下资产账户列表（分页）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710520884224',
        'call' => AdOceanSdk\Majordomo\Api\CustomerCenterAdvertiserListGetApi::class,
        'params' => AdOceanSdk\Majordomo\Params\CustomerCenterAdvertiserListGetParams::class,
        'response' => AdOceanSdk\Majordomo\Response\CustomerCenterAdvertiserListGetResponse::class,
    ],
    /**
    * @desc 获取可转账户列表（客户中心&广告主）
    * @doc  https://open.oceanengine.com/labels/7/docs/1758605359659008
    **/
    'openCustomerCenterAdvertiserTransferableListGetApi' => [
        'desc' => '获取可转账户列表（客户中心&广告主）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1758605359659008',
        'call' => AdOceanSdk\Fund\Api\CustomerCenterAdvertiserTransferableListGetApi::class,
        'params' => AdOceanSdk\Fund\Params\CustomerCenterAdvertiserTransferableListGetParams::class,
        'response' => AdOceanSdk\Fund\Response\CustomerCenterAdvertiserTransferableListGetResponse::class,
    ],
    /**
    * @desc 提交转账交易号
    * @doc  https://open.oceanengine.com/labels/7/docs/1758606542833678
    **/
    'openCustomerCenterFundTransferSeqCommitPostApi' => [
        'desc' => '提交转账交易号',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1758606542833678',
        'call' => AdOceanSdk\Fund\Api\CustomerCenterFundTransferSeqCommitPostApi::class,
        'params' => AdOceanSdk\Fund\Params\CustomerCenterFundTransferSeqCommitPostParams::class,
        'response' => AdOceanSdk\Fund\Response\CustomerCenterFundTransferSeqCommitPostResponse::class,
    ],
    /**
    * @desc 创建转账交易号
    * @doc  https://open.oceanengine.com/labels/7/docs/1758606134468620
    **/
    'openCustomerCenterFundTransferSeqCreatePostApi' => [
        'desc' => '创建转账交易号',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1758606134468620',
        'call' => AdOceanSdk\Fund\Api\CustomerCenterFundTransferSeqCreatePostApi::class,
        'params' => AdOceanSdk\Fund\Params\CustomerCenterFundTransferSeqCreatePostParams::class,
        'response' => AdOceanSdk\Fund\Response\CustomerCenterFundTransferSeqCreatePostResponse::class,
    ],
    /**
    * @desc 删除人群包
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710572836879
    **/
    'openDMPCustomAudienceDeletePostApi' => [
        'desc' => '删除人群包',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710572836879',
        'call' => AdOceanSdk\DMP\Api\DMPCustomAudienceDeletePostApi::class,
        'params' => AdOceanSdk\DMP\Params\DMPCustomAudienceDeletePostParams::class,
        'response' => AdOceanSdk\DMP\Response\DMPCustomAudienceDeletePostResponse::class,
    ],
    /**
    * @desc 发布人群包
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710571768844
    **/
    'openDMPCustomAudiencePublishPostApi' => [
        'desc' => '发布人群包',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710571768844',
        'call' => AdOceanSdk\DMP\Api\DMPCustomAudiencePublishPostApi::class,
        'params' => AdOceanSdk\DMP\Params\DMPCustomAudiencePublishPostParams::class,
        'response' => AdOceanSdk\DMP\Response\DMPCustomAudiencePublishPostResponse::class,
    ],
    /**
    * @desc 推送人群包
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710572311552
    **/
    'openDMPCustomAudiencePushV2PostApi' => [
        'desc' => '推送人群包',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710572311552',
        'call' => AdOceanSdk\DMP\Api\DMPCustomAudiencePushV2PostApi::class,
        'params' => AdOceanSdk\DMP\Params\DMPCustomAudiencePushV2PostParams::class,
        'response' => AdOceanSdk\DMP\Response\DMPCustomAudiencePushV2PostResponse::class,
    ],
    /**
    * @desc 人群包详细信息
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710571259916
    **/
    'openDMPCustomAudienceReadGetApi' => [
        'desc' => '人群包详细信息',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710571259916',
        'call' => AdOceanSdk\DMP\Api\DMPCustomAudienceReadGetApi::class,
        'params' => AdOceanSdk\DMP\Params\DMPCustomAudienceReadGetParams::class,
        'response' => AdOceanSdk\DMP\Response\DMPCustomAudienceReadGetResponse::class,
    ],
    /**
    * @desc 数据源文件上传
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710568556544
    **/
    'openDMPDataSourceFileUploadPostApi' => [
        'desc' => '数据源文件上传',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710568556544',
        'call' => AdOceanSdk\DMP\Api\DMPDataSourceFileUploadPostApi::class,
        'params' => AdOceanSdk\DMP\Params\DMPDataSourceFileUploadPostParams::class,
        'response' => AdOceanSdk\DMP\Response\DMPDataSourceFileUploadPostResponse::class,
    ],
    /**
    * @desc 获取DPA分类
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710580168716
    **/
    'openDPACategoryGetGetApi' => [
        'desc' => '获取DPA分类',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710580168716',
        'call' => AdOceanSdk\DPA\Api\DPACategoryGetGetApi::class,
        'params' => AdOceanSdk\DPA\Params\DPACategoryGetGetParams::class,
        'response' => AdOceanSdk\DPA\Response\DPACategoryGetGetResponse::class,
    ],
    /**
    * @desc 获取线索商品详情
    * @doc  https://open.oceanengine.com/labels/7/docs/1779436000953415
    **/
    'openDPAClueProductDetailGetApi' => [
        'desc' => '获取线索商品详情',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1779436000953415',
        'call' => AdOceanSdk\DPA\Api\DPAClueProductDetailGetApi::class,
        'params' => AdOceanSdk\DPA\Params\DPAClueProductDetailGetParams::class,
        'response' => AdOceanSdk\DPA\Response\DPAClueProductDetailGetResponse::class,
    ],
    /**
    * @desc 获取线索商品列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1779430442685440
    **/
    'openDPAClueProductListGetApi' => [
        'desc' => '获取线索商品列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1779430442685440',
        'call' => AdOceanSdk\DPA\Api\DPAClueProductListGetApi::class,
        'params' => AdOceanSdk\DPA\Params\DPAClueProductListGetParams::class,
        'response' => AdOceanSdk\DPA\Response\DPAClueProductListGetResponse::class,
    ],
    /**
    * @desc 获取商品列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710578078732
    **/
    'openDPADetailGetGetApi' => [
        'desc' => '获取商品列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710578078732',
        'call' => AdOceanSdk\DPA\Api\DPADetailGetGetApi::class,
        'params' => AdOceanSdk\DPA\Params\DPADetailGetGetParams::class,
        'response' => AdOceanSdk\DPA\Response\DPADetailGetGetResponse::class,
    ],
    /**
    * @desc 获取商品库元信息
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710577566735
    **/
    'openDPAMetaGetGetApi' => [
        'desc' => '获取商品库元信息',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710577566735',
        'call' => AdOceanSdk\DPA\Api\DPAMetaGetGetApi::class,
        'params' => AdOceanSdk\DPA\Params\DPAMetaGetGetParams::class,
        'response' => AdOceanSdk\DPA\Response\DPAMetaGetGetResponse::class,
    ],
    /**
    * @desc 获取商品库信息
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710577036288
    **/
    'openDPAProductAvailablesGetApi' => [
        'desc' => '获取商品库信息',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710577036288',
        'call' => AdOceanSdk\DPA\Api\DPAProductAvailablesGetApi::class,
        'params' => AdOceanSdk\DPA\Params\DPAProductAvailablesGetParams::class,
        'response' => AdOceanSdk\DPA\Response\DPAProductAvailablesGetResponse::class,
    ],
    /**
    * @desc 创建DPA商品（无商品id）
    * @doc  https://open.oceanengine.com/labels/7/docs/1726081113859075
    **/
    'openDPAProductCreatePostApi' => [
        'desc' => '创建DPA商品（无商品id）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1726081113859075',
        'call' => AdOceanSdk\DPA\Api\DPAProductCreatePostApi::class,
        'params' => AdOceanSdk\DPA\Params\DPAProductCreatePostParams::class,
        'response' => AdOceanSdk\DPA\Response\DPAProductCreatePostResponse::class,
    ],
    /**
    * @desc 删除DPA商品
    * @doc  https://open.oceanengine.com/labels/7/docs/1726629070419968
    **/
    'openDPAProductDeletePostApi' => [
        'desc' => '删除DPA商品',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1726629070419968',
        'call' => AdOceanSdk\DPA\Api\DPAProductDeletePostApi::class,
        'params' => AdOceanSdk\DPA\Params\DPAProductDeletePostParams::class,
        'response' => AdOceanSdk\DPA\Response\DPAProductDeletePostResponse::class,
    ],
    /**
    * @desc 获取商品详情
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710578614272
    **/
    'openDPAProductDetailGetGetApi' => [
        'desc' => '获取商品详情',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710578614272',
        'call' => AdOceanSdk\DPA\Api\DPAProductDetailGetGetApi::class,
        'params' => AdOceanSdk\DPA\Params\DPAProductDetailGetGetParams::class,
        'response' => AdOceanSdk\DPA\Response\DPAProductDetailGetGetResponse::class,
    ],
    /**
    * @desc 批量修改DPA商品状态
    * @doc  https://open.oceanengine.com/labels/7/docs/1726637930114048
    **/
    'openDPAProductStatusBatchUpdatePostApi' => [
        'desc' => '批量修改DPA商品状态',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1726637930114048',
        'call' => AdOceanSdk\DPA\Api\DPAProductStatusBatchUpdatePostApi::class,
        'params' => AdOceanSdk\DPA\Params\DPAProductStatusBatchUpdatePostParams::class,
        'response' => AdOceanSdk\DPA\Response\DPAProductStatusBatchUpdatePostResponse::class,
    ],
    /**
    * @desc 创建DPA商品（已有商品id）/修改DPA商品
    * @doc  https://open.oceanengine.com/labels/7/docs/1726081566816271
    **/
    'openDPAProductUpdatePostApi' => [
        'desc' => '创建DPA商品（已有商品id）/修改DPA商品',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1726081566816271',
        'call' => AdOceanSdk\DPA\Api\DPAProductUpdatePostApi::class,
        'params' => AdOceanSdk\DPA\Params\DPAProductUpdatePostParams::class,
        'response' => AdOceanSdk\DPA\Response\DPAProductUpdatePostResponse::class,
    ],
    /**
    * @desc 获取 DPA 商品库视频模板
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710582303744
    **/
    'openDPAVideoGetGetApi' => [
        'desc' => '获取 DPA 商品库视频模板',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710582303744',
        'call' => AdOceanSdk\DPA\Api\DPAVideoGetGetApi::class,
        'params' => AdOceanSdk\DPA\Params\DPAVideoGetGetParams::class,
        'response' => AdOceanSdk\DPA\Response\DPAVideoGetGetResponse::class,
    ],
    /**
    * @desc 获取商品库DPA分类
    * @doc  https://open.oceanengine.com/labels/7/docs/1846200236566720?origin=left_nav
    **/
    'openDpaEbpCategoryGetGetApi' => [
        'desc' => '获取商品库DPA分类',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1846200236566720?origin=left_nav',
        'call' => AdOceanSdk\DPA\Api\DpaEbpCategoryGetGetApi::class,
        'params' => AdOceanSdk\DPA\Params\DpaEbpCategoryGetGetParams::class,
        'response' => AdOceanSdk\DPA\Response\DpaEbpCategoryGetGetResponse::class,
    ],
    /**
    * @desc 删除升级版商品
    * @doc  https://open.oceanengine.com/labels/7/docs/1846200682152971?origin=left_nav
    **/
    'openDpaEbpClueProductDeletePostApi' => [
        'desc' => '删除升级版商品',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1846200682152971?origin=left_nav',
        'call' => AdOceanSdk\DPA\Api\DpaEbpClueProductDeletePostApi::class,
        'params' => AdOceanSdk\DPA\Params\DpaEbpClueProductDeletePostParams::class,
        'response' => AdOceanSdk\DPA\Response\DpaEbpClueProductDeletePostResponse::class,
    ],
    /**
    * @desc 获取升级版商品详情
    * @doc  https://open.oceanengine.com/labels/7/docs/1846200329551114?origin=left_nav
    **/
    'openDpaEbpClueProductGetGetApi' => [
        'desc' => '获取升级版商品详情',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1846200329551114?origin=left_nav',
        'call' => AdOceanSdk\DPA\Api\DpaEbpClueProductGetGetApi::class,
        'params' => AdOceanSdk\DPA\Params\DpaEbpClueProductGetGetParams::class,
        'response' => AdOceanSdk\DPA\Response\DpaEbpClueProductGetGetResponse::class,
    ],
    /**
    * @desc 获取升级版商品列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1846200582278283?origin=left_nav
    **/
    'openDpaEbpClueProductListGetApi' => [
        'desc' => '获取升级版商品列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1846200582278283?origin=left_nav',
        'call' => AdOceanSdk\DPA\Api\DpaEbpClueProductListGetApi::class,
        'params' => AdOceanSdk\DPA\Params\DpaEbpClueProductListGetParams::class,
        'response' => AdOceanSdk\DPA\Response\DpaEbpClueProductListGetResponse::class,
    ],
    /**
    * @desc 升级版组织-创建/编辑升级版商品
    * @doc  https://open.oceanengine.com/labels/7/docs/1846200828633995?origin=left_nav
    **/
    'openDpaEbpClueProductSavePostApi' => [
        'desc' => '升级版组织-创建/编辑升级版商品',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1846200828633995?origin=left_nav',
        'call' => AdOceanSdk\DPA\Api\DpaEbpClueProductSavePostApi::class,
        'params' => AdOceanSdk\DPA\Params\DpaEbpClueProductSavePostParams::class,
        'response' => AdOceanSdk\DPA\Response\DpaEbpClueProductSavePostResponse::class,
    ],
    /**
    * @desc 获取商品库DPA词包
    * @doc  https://open.oceanengine.com/labels/7/docs/1846199586366875?origin=left_nav
    **/
    'openDpaEbpDictGetGetApi' => [
        'desc' => '获取商品库DPA词包',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1846199586366875?origin=left_nav',
        'call' => AdOceanSdk\DPA\Api\DpaEbpDictGetGetApi::class,
        'params' => AdOceanSdk\DPA\Params\DpaEbpDictGetGetParams::class,
        'response' => AdOceanSdk\DPA\Response\DpaEbpDictGetGetResponse::class,
    ],
    /**
    * @desc 获取商品库列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1846200555058186?origin=left_nav
    **/
    'openDpaEbpLibraryListGetApi' => [
        'desc' => '获取商品库列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1846200555058186?origin=left_nav',
        'call' => AdOceanSdk\DPA\Api\DpaEbpLibraryListGetApi::class,
        'params' => AdOceanSdk\DPA\Params\DpaEbpLibraryListGetParams::class,
        'response' => AdOceanSdk\DPA\Response\DpaEbpLibraryListGetResponse::class,
    ],
    /**
    * @desc 查询短剧商品原片授权申请状态
    * @doc  https://open.oceanengine.com/labels/7/docs/1846199438930378?origin=left_nav
    **/
    'openDpaEbpPlayletAuthGetGetApi' => [
        'desc' => '查询短剧商品原片授权申请状态',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1846199438930378?origin=left_nav',
        'call' => AdOceanSdk\DPA\Api\DpaEbpPlayletAuthGetGetApi::class,
        'params' => AdOceanSdk\DPA\Params\DpaEbpPlayletAuthGetGetParams::class,
        'response' => AdOceanSdk\DPA\Response\DpaEbpPlayletAuthGetGetResponse::class,
    ],
    /**
    * @desc 升级版组织-新建通用版商品
    * @doc  https://open.oceanengine.com/labels/7/docs/1846200859217482?origin=left_nav
    **/
    'openDpaEbpProductCreatePostApi' => [
        'desc' => '升级版组织-新建通用版商品',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1846200859217482?origin=left_nav',
        'call' => AdOceanSdk\DPA\Api\DpaEbpProductCreatePostApi::class,
        'params' => AdOceanSdk\DPA\Params\DpaEbpProductCreatePostParams::class,
        'response' => AdOceanSdk\DPA\Response\DpaEbpProductCreatePostResponse::class,
    ],
    /**
    * @desc 删除通用版商品
    * @doc  https://open.oceanengine.com/labels/7/docs/1846200772027529?origin=left_nav
    **/
    'openDpaEbpProductDeletePostApi' => [
        'desc' => '删除通用版商品',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1846200772027529?origin=left_nav',
        'call' => AdOceanSdk\DPA\Api\DpaEbpProductDeletePostApi::class,
        'params' => AdOceanSdk\DPA\Params\DpaEbpProductDeletePostParams::class,
        'response' => AdOceanSdk\DPA\Response\DpaEbpProductDeletePostResponse::class,
    ],
    /**
    * @desc 获取通用版商品详情
    * @doc  https://open.oceanengine.com/labels/7/docs/1846200441152906?origin=left_nav
    **/
    'openDpaEbpProductDetailGetGetApi' => [
        'desc' => '获取通用版商品详情',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1846200441152906?origin=left_nav',
        'call' => AdOceanSdk\DPA\Api\DpaEbpProductDetailGetGetApi::class,
        'params' => AdOceanSdk\DPA\Params\DpaEbpProductDetailGetGetParams::class,
        'response' => AdOceanSdk\DPA\Response\DpaEbpProductDetailGetGetResponse::class,
    ],
    /**
    * @desc 获取通用版商品列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1846200485909513?origin=left_nav
    **/
    'openDpaEbpProductListGetApi' => [
        'desc' => '获取通用版商品列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1846200485909513?origin=left_nav',
        'call' => AdOceanSdk\DPA\Api\DpaEbpProductListGetApi::class,
        'params' => AdOceanSdk\DPA\Params\DpaEbpProductListGetParams::class,
        'response' => AdOceanSdk\DPA\Response\DpaEbpProductListGetResponse::class,
    ],
    /**
    * @desc 批量修改DPA商品状态
    * @doc  https://open.oceanengine.com/labels/7/docs/1846200705851659?origin=left_nav
    **/
    'openDpaEbpProductStatusBatchUpdatePostApi' => [
        'desc' => '批量修改DPA商品状态',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1846200705851659?origin=left_nav',
        'call' => AdOceanSdk\DPA\Api\DpaEbpProductStatusBatchUpdatePostApi::class,
        'params' => AdOceanSdk\DPA\Params\DpaEbpProductStatusBatchUpdatePostParams::class,
        'response' => AdOceanSdk\DPA\Response\DpaEbpProductStatusBatchUpdatePostResponse::class,
    ],
    /**
    * @desc 升级版组织-编辑通用版商品
    * @doc  https://open.oceanengine.com/labels/7/docs/1846200800780617?origin=left_nav
    **/
    'openDpaEbpProductUpdatePostApi' => [
        'desc' => '升级版组织-编辑通用版商品',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1846200800780617?origin=left_nav',
        'call' => AdOceanSdk\DPA\Api\DpaEbpProductUpdatePostApi::class,
        'params' => AdOceanSdk\DPA\Params\DpaEbpProductUpdatePostParams::class,
        'response' => AdOceanSdk\DPA\Response\DpaEbpProductUpdatePostResponse::class,
    ],
    /**
    * @desc 工作台组织下创建账户
    * @doc  https://open.oceanengine.com/labels/7/docs/1873739173952896
    **/
    'openEbpAccountCreatePostApi' => [
        'desc' => '工作台组织下创建账户',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1873739173952896',
        'call' => AdOceanSdk\EBP\Api\EbpAccountCreatePostApi::class,
        'params' => AdOceanSdk\EBP\Params\EbpAccountCreatePostParams::class,
        'response' => AdOceanSdk\EBP\Response\EbpAccountCreatePostResponse::class,
    ],
    /**
    * @desc 工作台组织管理——查看账户绑定组织
    * @doc  https://open.oceanengine.com/labels/7/docs/1873740163136728
    **/
    'openEbpAdvBindGroupGetGetApi' => [
        'desc' => '工作台组织管理——查看账户绑定组织',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1873740163136728',
        'call' => AdOceanSdk\EBP\Api\EbpAdvBindGroupGetGetApi::class,
        'params' => AdOceanSdk\EBP\Params\EbpAdvBindGroupGetGetParams::class,
        'response' => AdOceanSdk\EBP\Response\EbpAdvBindGroupGetGetResponse::class,
    ],
    /**
    * @desc 获取升级版巨量引擎工作台下全量账户
    * @doc  https://open.oceanengine.com/labels/7/docs/1877181848465418
    **/
    'openEbpAdvertiserAllListGetApi' => [
        'desc' => '获取升级版巨量引擎工作台下全量账户',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1877181848465418',
        'call' => AdOceanSdk\EBP\Api\EbpAdvertiserAllListGetApi::class,
        'params' => AdOceanSdk\EBP\Params\EbpAdvertiserAllListGetParams::class,
        'response' => AdOceanSdk\EBP\Response\EbpAdvertiserAllListGetResponse::class,
    ],
    /**
    * @desc 获取升级版巨量引擎工作台下账户列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1829550825614739?origin=left_nav
    **/
    'openEbpAdvertiserListGetApi' => [
        'desc' => '获取升级版巨量引擎工作台下账户列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1829550825614739?origin=left_nav',
        'call' => AdOceanSdk\EBP\Api\EbpAdvertiserListGetApi::class,
        'params' => AdOceanSdk\EBP\Params\EbpAdvertiserListGetParams::class,
        'response' => AdOceanSdk\EBP\Response\EbpAdvertiserListGetResponse::class,
    ],
    /**
    * @desc 创建获取升级版巨量引擎工作台账户任务
    * @doc  https://open.oceanengine.com/labels/7/docs/1829552494525707?origin=left_nav
    **/
    'openEbpAdvertiserTaskCreatePostApi' => [
        'desc' => '创建获取升级版巨量引擎工作台账户任务',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1829552494525707?origin=left_nav',
        'call' => AdOceanSdk\EBP\Api\EbpAdvertiserTaskCreatePostApi::class,
        'params' => AdOceanSdk\EBP\Params\EbpAdvertiserTaskCreatePostParams::class,
        'response' => AdOceanSdk\EBP\Response\EbpAdvertiserTaskCreatePostResponse::class,
    ],
    /**
    * @desc 下载获取升级版巨量引擎工作台账户任务结果
    * @doc  https://open.oceanengine.com/labels/7/docs/1829552986209882?origin=left_nav
    **/
    'openEbpAdvertiserTaskDownloadGetApi' => [
        'desc' => '下载获取升级版巨量引擎工作台账户任务结果',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1829552986209882?origin=left_nav',
        'call' => AdOceanSdk\EBP\Api\EbpAdvertiserTaskDownloadGetApi::class,
        'params' => AdOceanSdk\EBP\Params\EbpAdvertiserTaskDownloadGetParams::class,
        'response' => AdOceanSdk\EBP\Response\EbpAdvertiserTaskDownloadGetResponse::class,
    ],
    /**
    * @desc 查询获取工作台组织账户任务状态
    * @doc  https://open.oceanengine.com/labels/7/docs/1829552777525449?origin=left_nav
    **/
    'openEbpAdvertiserTaskListGetApi' => [
        'desc' => '查询获取工作台组织账户任务状态',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1829552777525449?origin=left_nav',
        'call' => AdOceanSdk\EBP\Api\EbpAdvertiserTaskListGetApi::class,
        'params' => AdOceanSdk\EBP\Params\EbpAdvertiserTaskListGetParams::class,
        'response' => AdOceanSdk\EBP\Response\EbpAdvertiserTaskListGetResponse::class,
    ],
    /**
    * @desc 工作台组织管理——绑定账户
    * @doc  https://open.oceanengine.com/labels/7/docs/1873739341685916
    **/
    'openEbpGroupBindAccountCreatePostApi' => [
        'desc' => '工作台组织管理——绑定账户',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1873739341685916',
        'call' => AdOceanSdk\EBP\Api\EbpGroupBindAccountCreatePostApi::class,
        'params' => AdOceanSdk\EBP\Params\EbpGroupBindAccountCreatePostParams::class,
        'response' => AdOceanSdk\EBP\Response\EbpGroupBindAccountCreatePostResponse::class,
    ],
    /**
    * @desc 工作台组织管理——解绑账户
    * @doc  https://open.oceanengine.com/labels/7/docs/1873738023776650
    **/
    'openEbpGroupBindAccountDeletePostApi' => [
        'desc' => '工作台组织管理——解绑账户',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1873738023776650',
        'call' => AdOceanSdk\EBP\Api\EbpGroupBindAccountDeletePostApi::class,
        'params' => AdOceanSdk\EBP\Params\EbpGroupBindAccountDeletePostParams::class,
        'response' => AdOceanSdk\EBP\Response\EbpGroupBindAccountDeletePostResponse::class,
    ],
    /**
    * @desc 工作台组织管理——组织内账户转移
    * @doc  https://open.oceanengine.com/labels/7/docs/1873738841264328
    **/
    'openEbpGroupBindAccountUpdatePostApi' => [
        'desc' => '工作台组织管理——组织内账户转移',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1873738841264328',
        'call' => AdOceanSdk\EBP\Api\EbpGroupBindAccountUpdatePostApi::class,
        'params' => AdOceanSdk\EBP\Params\EbpGroupBindAccountUpdatePostParams::class,
        'response' => AdOceanSdk\EBP\Response\EbpGroupBindAccountUpdatePostResponse::class,
    ],
    /**
    * @desc 获取工作台组织关系（升级版）
    * @doc  https://open.oceanengine.com/labels/7/docs/1829551362400384?origin=left_nav
    **/
    'openEbpLevelGetGetApi' => [
        'desc' => '获取工作台组织关系（升级版）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1829551362400384?origin=left_nav',
        'call' => AdOceanSdk\EBP\Api\EbpLevelGetGetApi::class,
        'params' => AdOceanSdk\EBP\Params\EbpLevelGetGetParams::class,
        'response' => AdOceanSdk\EBP\Response\EbpLevelGetGetResponse::class,
    ],
    /**
    * @desc 获取组织维度视频列表（ebp）NEW
    * @doc  https://open.oceanengine.com/labels/7/docs/1871578054932524?origin=left_nav
    **/
    'openEbpMaterialListGetApi' => [
        'desc' => '获取组织维度视频列表（ebp）NEW',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1871578054932524?origin=left_nav',
        'call' => AdOceanSdk\Tools\Api\EbpMaterialListGetApi::class,
        'params' => AdOceanSdk\Tools\Params\EbpMaterialListGetParams::class,
        'response' => AdOceanSdk\Tools\Response\EbpMaterialListGetResponse::class,
    ],
    /**
    * @desc EBP用户角色接口权限查询
    * @doc  https://open.oceanengine.com/labels/7/docs/1872666215168064
    **/
    'openEbpRolePermissionGetGetApi' => [
        'desc' => 'EBP用户角色接口权限查询',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1872666215168064',
        'call' => AdOceanSdk\EBP\Api\EbpRolePermissionGetGetApi::class,
        'params' => AdOceanSdk\EBP\Params\EbpRolePermissionGetGetParams::class,
        'response' => AdOceanSdk\EBP\Response\EbpRolePermissionGetGetResponse::class,
    ],
    /**
    * @desc 工作台组织管理——创建子组织
    * @doc  https://open.oceanengine.com/labels/7/docs/1873739066289152
    **/
    'openEbpSubGroupCreatePostApi' => [
        'desc' => '工作台组织管理——创建子组织',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1873739066289152',
        'call' => AdOceanSdk\EBP\Api\EbpSubGroupCreatePostApi::class,
        'params' => AdOceanSdk\EBP\Params\EbpSubGroupCreatePostParams::class,
        'response' => AdOceanSdk\EBP\Response\EbpSubGroupCreatePostResponse::class,
    ],
    /**
    * @desc 查看异步任务执行进度/结果
    * @doc  https://open.oceanengine.com/labels/7/docs/1873739525036032
    **/
    'openEbpTaskInfoGetGetApi' => [
        'desc' => '查看异步任务执行进度/结果',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1873739525036032',
        'call' => AdOceanSdk\EBP\Api\EbpTaskInfoGetGetApi::class,
        'params' => AdOceanSdk\EBP\Params\EbpTaskInfoGetGetParams::class,
        'response' => AdOceanSdk\EBP\Response\EbpTaskInfoGetGetResponse::class,
    ],
    /**
    * @desc 创建事件资产
    * @doc  https://open.oceanengine.com/labels/7/docs/1709792943937547
    **/
    'openEventManagerAssetsCreatePostApi' => [
        'desc' => '创建事件资产',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1709792943937547',
        'call' => AdOceanSdk\Tools\Api\EventManagerAssetsCreatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\EventManagerAssetsCreatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\EventManagerAssetsCreatePostResponse::class,
    ],
    /**
    * @desc 获取可创建事件列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1709793059412996
    **/
    'openEventManagerAvailableEventsGetApi' => [
        'desc' => '获取可创建事件列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1709793059412996',
        'call' => AdOceanSdk\Tools\Api\EventManagerAvailableEventsGetApi::class,
        'params' => AdOceanSdk\Tools\Params\EventManagerAvailableEventsGetParams::class,
        'response' => AdOceanSdk\Tools\Response\EventManagerAvailableEventsGetResponse::class,
    ],
    /**
    * @desc 获取可用深度优化方式（广告投放升级版）
    * @doc  https://open.oceanengine.com/labels/7/docs/1754875889727563
    **/
    'openEventManagerDeepBidTypeGetApi' => [
        'desc' => '获取可用深度优化方式（广告投放升级版）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1754875889727563',
        'call' => AdOceanSdk\Tools\Api\EventManagerDeepBidTypeGetApi::class,
        'params' => AdOceanSdk\Tools\Params\EventManagerDeepBidTypeGetParams::class,
        'response' => AdOceanSdk\Tools\Response\EventManagerDeepBidTypeGetResponse::class,
    ],
    /**
    * @desc 获取资产下已创建事件列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1709793086075972
    **/
    'openEventManagerEventConfigsGetApi' => [
        'desc' => '获取资产下已创建事件列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1709793086075972',
        'call' => AdOceanSdk\Tools\Api\EventManagerEventConfigsGetApi::class,
        'params' => AdOceanSdk\Tools\Params\EventManagerEventConfigsGetParams::class,
        'response' => AdOceanSdk\Tools\Response\EventManagerEventConfigsGetResponse::class,
    ],
    /**
    * @desc 资产下创建事件
    * @doc  https://open.oceanengine.com/labels/7/docs/1709792900524035
    **/
    'openEventManagerEventsCreatePostApi' => [
        'desc' => '资产下创建事件',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1709792900524035',
        'call' => AdOceanSdk\Tools\Api\EventManagerEventsCreatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\EventManagerEventsCreatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\EventManagerEventsCreatePostResponse::class,
    ],
    /**
    * @desc 获取可用优化目标（巨量广告升级版）
    * @doc  https://open.oceanengine.com/labels/7/docs/1740944984250381
    **/
    'openEventManagerOptimizedGoalV2GetApi' => [
        'desc' => '获取可用优化目标（巨量广告升级版）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1740944984250381',
        'call' => AdOceanSdk\Tools\Api\EventManagerOptimizedGoalV2GetApi::class,
        'params' => AdOceanSdk\Tools\Params\EventManagerOptimizedGoalV2GetParams::class,
        'response' => AdOceanSdk\Tools\Response\EventManagerOptimizedGoalV2GetResponse::class,
    ],
    /**
    * @desc 事件管理资产取消共享
    * @doc  https://open.oceanengine.com/labels/7/docs/1738862469146628
    **/
    'openEventManagerShareCancelPostApi' => [
        'desc' => '事件管理资产取消共享',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1738862469146628',
        'call' => AdOceanSdk\Tools\Api\EventManagerShareCancelPostApi::class,
        'params' => AdOceanSdk\Tools\Params\EventManagerShareCancelPostParams::class,
        'response' => AdOceanSdk\Tools\Response\EventManagerShareCancelPostResponse::class,
    ],
    /**
    * @desc 事件管理资产查看共享范围
    * @doc  https://open.oceanengine.com/labels/7/docs/1738862504734731
    **/
    'openEventManagerShareGetApi' => [
        'desc' => '事件管理资产查看共享范围',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1738862504734731',
        'call' => AdOceanSdk\Tools\Api\EventManagerShareGetApi::class,
        'params' => AdOceanSdk\Tools\Params\EventManagerShareGetParams::class,
        'response' => AdOceanSdk\Tools\Response\EventManagerShareGetResponse::class,
    ],
    /**
    * @desc 事件管理资产共享
    * @doc  https://open.oceanengine.com/labels/7/docs/1738862409262084
    **/
    'openEventManagerSharePostApi' => [
        'desc' => '事件管理资产共享',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1738862409262084',
        'call' => AdOceanSdk\Tools\Api\EventManagerSharePostApi::class,
        'params' => AdOceanSdk\Tools\Params\EventManagerSharePostParams::class,
        'response' => AdOceanSdk\Tools\Response\EventManagerSharePostResponse::class,
    ],
    /**
    * @desc 事件资产下创建监测链接组
    * @doc  https://open.oceanengine.com/labels/7/docs/1727898582816775
    **/
    'openEventManagerTrackUrlCreatePostApi' => [
        'desc' => '事件资产下创建监测链接组',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1727898582816775',
        'call' => AdOceanSdk\Tools\Api\EventManagerTrackUrlCreatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\EventManagerTrackUrlCreatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\EventManagerTrackUrlCreatePostResponse::class,
    ],
    /**
    * @desc 获取事件资产下的监测链接组
    * @doc  https://open.oceanengine.com/labels/7/docs/1727901957092365
    **/
    'openEventManagerTrackUrlGetApi' => [
        'desc' => '获取事件资产下的监测链接组',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1727901957092365',
        'call' => AdOceanSdk\Tools\Api\EventManagerTrackUrlGetApi::class,
        'params' => AdOceanSdk\Tools\Params\EventManagerTrackUrlGetParams::class,
        'response' => AdOceanSdk\Tools\Response\EventManagerTrackUrlGetResponse::class,
    ],
    /**
    * @desc 事件资产下更新监测链接组
    * @doc  https://open.oceanengine.com/labels/7/docs/1727899035395079
    **/
    'openEventManagerTrackUrlUpdatePostApi' => [
        'desc' => '事件资产下更新监测链接组',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1727899035395079',
        'call' => AdOceanSdk\Tools\Api\EventManagerTrackUrlUpdatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\EventManagerTrackUrlUpdatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\EventManagerTrackUrlUpdatePostResponse::class,
    ],
    /**
    * @desc 上传资质图片
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710599659532
    **/
    'openFIleImageAdvertiserPostApi' => [
        'desc' => '上传资质图片',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710599659532',
        'call' => AdOceanSdk\File\Api\FIleImageAdvertiserPostApi::class,
        'params' => AdOceanSdk\File\Params\FIleImageAdvertiserPostParams::class,
        'response' => AdOceanSdk\File\Response\FIleImageAdvertiserPostResponse::class,
    ],
    /**
    * @desc 上传图文内的音频素材
    * @doc  https://open.oceanengine.com/labels/7/docs/1780005237921792
    **/
    'openFileAudioAdPostApi' => [
        'desc' => '上传图文内的音频素材',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1780005237921792',
        'call' => AdOceanSdk\File\Api\FileAudioAdPostApi::class,
        'params' => AdOceanSdk\File\Params\FileAudioAdPostParams::class,
        'response' => AdOceanSdk\File\Response\FileAudioAdPostResponse::class,
    ],
    /**
    * @desc 获取同主体下广告主图片素材
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710602952719
    **/
    'openFileImageAdGetApi' => [
        'desc' => '获取同主体下广告主图片素材',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710602952719',
        'call' => AdOceanSdk\File\Api\FileImageAdGetApi::class,
        'params' => AdOceanSdk\File\Params\FileImageAdGetParams::class,
        'response' => AdOceanSdk\File\Response\FileImageAdGetResponse::class,
    ],
    /**
    * @desc 上传广告图片
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710600176640
    **/
    'openFileImageAdPostApi' => [
        'desc' => '上传广告图片',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710600176640',
        'call' => AdOceanSdk\File\Api\FileImageAdPostApi::class,
        'params' => AdOceanSdk\File\Params\FileImageAdPostParams::class,
        'response' => AdOceanSdk\File\Response\FileImageAdPostResponse::class,
    ],
    /**
    * @desc 批量删除图片素材
    * @doc  https://open.oceanengine.com/labels/7/docs/1761577471849479
    **/
    'openFileImageDeletePostApi' => [
        'desc' => '批量删除图片素材',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1761577471849479',
        'call' => AdOceanSdk\File\Api\FileImageDeletePostApi::class,
        'params' => AdOceanSdk\File\Params\FileImageDeletePostParams::class,
        'response' => AdOceanSdk\File\Response\FileImageDeletePostResponse::class,
    ],
    /**
    * @desc 获取图片素材
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710601254912
    **/
    'openFileImageGetApi' => [
        'desc' => '获取图片素材',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710601254912',
        'call' => AdOceanSdk\File\Api\FileImageGetApi::class,
        'params' => AdOceanSdk\File\Params\FileImageGetParams::class,
        'response' => AdOceanSdk\File\Response\FileImageGetResponse::class,
    ],
    /**
    * @desc 获取视频素材评估标签（新版）
    * @doc  https://open.oceanengine.com/labels/7/docs/1789500809829388
    **/
    'openFileMaterialAttributesListGetApi' => [
        'desc' => '获取视频素材评估标签（新版）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1789500809829388',
        'call' => AdOceanSdk\File\Api\FileMaterialAttributesListGetApi::class,
        'params' => AdOceanSdk\File\Params\FileMaterialAttributesListGetParams::class,
        'response' => AdOceanSdk\File\Response\FileMaterialAttributesListGetResponse::class,
    ],
    /**
    * @desc 素材推送
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710604852236
    **/
    'openFileMaterialBindPostApi' => [
        'desc' => '素材推送',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710604852236',
        'call' => AdOceanSdk\File\Api\FileMaterialBindPostApi::class,
        'params' => AdOceanSdk\File\Params\FileMaterialBindPostParams::class,
        'response' => AdOceanSdk\File\Response\FileMaterialBindPostResponse::class,
    ],
    /**
    * @desc 查询素材标签信息
    * @doc  https://open.oceanengine.com/labels/7/docs/1763768835703812
    **/
    'openFileMaterialDetailGetApi' => [
        'desc' => '查询素材标签信息',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1763768835703812',
        'call' => AdOceanSdk\File\Api\FileMaterialDetailGetApi::class,
        'params' => AdOceanSdk\File\Params\FileMaterialDetailGetParams::class,
        'response' => AdOceanSdk\File\Response\FileMaterialDetailGetResponse::class,
    ],
    /**
    * @desc 获取素材标签列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1761499216182279
    **/
    'openFileMaterialListGetApi' => [
        'desc' => '获取素材标签列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1761499216182279',
        'call' => AdOceanSdk\File\Api\FileMaterialListGetApi::class,
        'params' => AdOceanSdk\File\Params\FileMaterialListGetParams::class,
        'response' => AdOceanSdk\File\Response\FileMaterialListGetResponse::class,
    ],
    /**
    * @desc 【代理商】明点无效素材查询
    * @doc  https://open.oceanengine.com/labels/7/docs/1779971491239040
    **/
    'openFileRebateMaterialSearchGetApi' => [
        'desc' => '【代理商】明点无效素材查询',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1779971491239040',
        'call' => AdOceanSdk\File\Api\FileRebateMaterialSearchGetApi::class,
        'params' => AdOceanSdk\File\Params\FileRebateMaterialSearchGetParams::class,
        'response' => AdOceanSdk\File\Response\FileRebateMaterialSearchGetResponse::class,
    ],
    /**
    * @desc 异步上传视频文件
    * @doc  https://open.oceanengine.com/labels/7/docs/1801533703648324?origin=left_nav
    **/
    'openFileUploadTaskCreatePostApi' => [
        'desc' => '异步上传视频文件',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1801533703648324?origin=left_nav',
        'call' => AdOceanSdk\File\Api\FileUploadTaskCreatePostApi::class,
        'params' => AdOceanSdk\File\Params\FileUploadTaskCreatePostParams::class,
        'response' => AdOceanSdk\File\Response\FileUploadTaskCreatePostResponse::class,
    ],
    /**
    * @desc 获取同主体下广告主视频素材
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710603509772
    **/
    'openFileVideoAdGetApi' => [
        'desc' => '获取同主体下广告主视频素材',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710603509772',
        'call' => AdOceanSdk\File\Api\FileVideoAdGetApi::class,
        'params' => AdOceanSdk\File\Params\FileVideoAdGetParams::class,
        'response' => AdOceanSdk\File\Response\FileVideoAdGetResponse::class,
    ],
    /**
    * @desc 上传视频
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710600730639
    **/
    'openFileVideoAdPostApi' => [
        'desc' => '上传视频',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710600730639',
        'call' => AdOceanSdk\File\Api\FileVideoAdPostApi::class,
        'params' => AdOceanSdk\File\Params\FileVideoAdPostParams::class,
        'response' => AdOceanSdk\File\Response\FileVideoAdPostResponse::class,
    ],
    /**
    * @desc 获取抖音主页视频
    * @doc  https://open.oceanengine.com/labels/7/docs/1729982871844879
    **/
    'openFileVideoAwemeGetApi' => [
        'desc' => '获取抖音主页视频',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1729982871844879',
        'call' => AdOceanSdk\File\Api\FileVideoAwemeGetApi::class,
        'params' => AdOceanSdk\File\Params\FileVideoAwemeGetParams::class,
        'response' => AdOceanSdk\File\Response\FileVideoAwemeGetResponse::class,
    ],
    /**
    * @desc 批量删除视频素材
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710605373455
    **/
    'openFileVideoDeletePostApi' => [
        'desc' => '批量删除视频素材',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710605373455',
        'call' => AdOceanSdk\File\Api\FileVideoDeletePostApi::class,
        'params' => AdOceanSdk\File\Params\FileVideoDeletePostParams::class,
        'response' => AdOceanSdk\File\Response\FileVideoDeletePostResponse::class,
    ],
    /**
    * @desc 获取低效素材
    * @doc  https://open.oceanengine.com/labels/7/docs/1733880964883467
    **/
    'openFileVideoEfficiencyGetApi' => [
        'desc' => '获取低效素材',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1733880964883467',
        'call' => AdOceanSdk\File\Api\FileVideoEfficiencyGetApi::class,
        'params' => AdOceanSdk\File\Params\FileVideoEfficiencyGetParams::class,
        'response' => AdOceanSdk\File\Response\FileVideoEfficiencyGetResponse::class,
    ],
    /**
    * @desc 获取视频素材
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710601820172
    **/
    'openFileVideoGetApi' => [
        'desc' => '获取视频素材',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710601820172',
        'call' => AdOceanSdk\File\Api\FileVideoGetApi::class,
        'params' => AdOceanSdk\File\Params\FileVideoGetParams::class,
        'response' => AdOceanSdk\File\Response\FileVideoGetResponse::class,
    ],
    /**
    * @desc 创建素材清理任务
    * @doc  https://open.oceanengine.com/labels/7/docs/1764209655140366
    **/
    'openFileVideoMaterialClearTaskCreatePostApi' => [
        'desc' => '创建素材清理任务',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1764209655140366',
        'call' => AdOceanSdk\File\Api\FileVideoMaterialClearTaskCreatePostApi::class,
        'params' => AdOceanSdk\File\Params\FileVideoMaterialClearTaskCreatePostParams::class,
        'response' => AdOceanSdk\File\Response\FileVideoMaterialClearTaskCreatePostResponse::class,
    ],
    /**
    * @desc 获取清理任务列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1764210394714119
    **/
    'openFileVideoMaterialClearTaskGetApi' => [
        'desc' => '获取清理任务列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1764210394714119',
        'call' => AdOceanSdk\File\Api\FileVideoMaterialClearTaskGetApi::class,
        'params' => AdOceanSdk\File\Params\FileVideoMaterialClearTaskGetParams::class,
        'response' => AdOceanSdk\File\Response\FileVideoMaterialClearTaskGetResponse::class,
    ],
    /**
    * @desc 下载清理任务结果
    * @doc  https://open.oceanengine.com/labels/7/docs/1764216974179400
    **/
    'openFileVideoMaterialClearTaskResultGetApi' => [
        'desc' => '下载清理任务结果',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1764216974179400',
        'call' => AdOceanSdk\File\Api\FileVideoMaterialClearTaskResultGetApi::class,
        'params' => AdOceanSdk\File\Params\FileVideoMaterialClearTaskResultGetParams::class,
        'response' => AdOceanSdk\File\Response\FileVideoMaterialClearTaskResultGetResponse::class,
    ],
    /**
    * @desc 批量暂停素材
    * @doc  https://open.oceanengine.com/labels/7/docs/1779985717273613
    **/
    'openFileVideoPausePostApi' => [
        'desc' => '批量暂停素材',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1779985717273613',
        'call' => AdOceanSdk\File\Api\FileVideoPausePostApi::class,
        'params' => AdOceanSdk\File\Params\FileVideoPausePostParams::class,
        'response' => AdOceanSdk\File\Response\FileVideoPausePostResponse::class,
    ],
    /**
    * @desc 更新视频
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710605909004
    **/
    'openFileVideoUpdatePostApi' => [
        'desc' => '更新视频',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710605909004',
        'call' => AdOceanSdk\File\Api\FileVideoUpdatePostApi::class,
        'params' => AdOceanSdk\File\Params\FileVideoUpdatePostParams::class,
        'response' => AdOceanSdk\File\Response\FileVideoUpdatePostResponse::class,
    ],
    /**
    * @desc 获取异步上传视频文件结果
    * @doc  https://open.oceanengine.com/labels/7/docs/1801544428603604?origin=left_nav
    **/
    'openFileVideoUploadTaskListGetApi' => [
        'desc' => '获取异步上传视频文件结果',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1801544428603604?origin=left_nav',
        'call' => AdOceanSdk\File\Api\FileVideoUploadTaskListGetApi::class,
        'params' => AdOceanSdk\File\Params\FileVideoUploadTaskListGetParams::class,
        'response' => AdOceanSdk\File\Response\FileVideoUploadTaskListGetResponse::class,
    ],
    /**
    * @desc 获取返货共享钱包余额
    * @doc  https://open.oceanengine.com/labels/7/docs/1703323812831239
    **/
    'openFundSharedWalletBalanceGetApi' => [
        'desc' => '获取返货共享钱包余额',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1703323812831239',
        'call' => AdOceanSdk\Fund\Api\FundSharedWalletBalanceGetApi::class,
        'params' => AdOceanSdk\Fund\Params\FundSharedWalletBalanceGetParams::class,
        'response' => AdOceanSdk\Fund\Response\FundSharedWalletBalanceGetResponse::class,
    ],
    /**
    * @desc 获取纵横组织下资产账户列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710519607296
    **/
    'openMajordomoAdvertiserSelectGetApi' => [
        'desc' => '获取纵横组织下资产账户列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710519607296',
        'call' => AdOceanSdk\Majordomo\Api\MajordomoAdvertiserSelectGetApi::class,
        'params' => AdOceanSdk\Majordomo\Params\MajordomoAdvertiserSelectGetParams::class,
        'response' => AdOceanSdk\Majordomo\Response\MajordomoAdvertiserSelectGetResponse::class,
    ],
    /**
    * @desc 批量更新广告素材启用状态
    * @doc  https://open.oceanengine.com/labels/7/docs/1755355780973568
    **/
    'openMaterialStatusUpdatePostApi' => [
        'desc' => '批量更新广告素材启用状态',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1755355780973568',
        'call' => AdOceanSdk\Advertising\Api\MaterialStatusUpdatePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\MaterialStatusUpdatePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\MaterialStatusUpdatePostResponse::class,
    ],
    /**
    * @desc 创建原生锚点
    * @doc  https://open.oceanengine.com/labels/7/docs/1757798123491403
    **/
    'openNativeAnchorCreatePostApi' => [
        'desc' => '创建原生锚点',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1757798123491403',
        'call' => AdOceanSdk\Tools\Api\NativeAnchorCreatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\NativeAnchorCreatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\NativeAnchorCreatePostResponse::class,
    ],
    /**
    * @desc 删除原生锚点
    * @doc  https://open.oceanengine.com/labels/7/docs/1780079261760524
    **/
    'openNativeAnchorDeletePostApi' => [
        'desc' => '删除原生锚点',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1780079261760524',
        'call' => AdOceanSdk\Tools\Api\NativeAnchorDeletePostApi::class,
        'params' => AdOceanSdk\Tools\Params\NativeAnchorDeletePostParams::class,
        'response' => AdOceanSdk\Tools\Response\NativeAnchorDeletePostResponse::class,
    ],
    /**
    * @desc 获取原生锚点详情
    * @doc  https://open.oceanengine.com/labels/7/docs/1786407342576640
    **/
    'openNativeAnchorDetailGetApi' => [
        'desc' => '获取原生锚点详情',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1786407342576640',
        'call' => AdOceanSdk\Tools\Api\NativeAnchorDetailGetApi::class,
        'params' => AdOceanSdk\Tools\Params\NativeAnchorDetailGetParams::class,
        'response' => AdOceanSdk\Tools\Response\NativeAnchorDetailGetResponse::class,
    ],
    /**
    * @desc 获取账户下原生锚点
    * @doc  https://open.oceanengine.com/labels/7/docs/1757715831323652
    **/
    'openNativeAnchorGetApi' => [
        'desc' => '获取账户下原生锚点',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1757715831323652',
        'call' => AdOceanSdk\Tools\Api\NativeAnchorGetApi::class,
        'params' => AdOceanSdk\Tools\Params\NativeAnchorGetParams::class,
        'response' => AdOceanSdk\Tools\Response\NativeAnchorGetResponse::class,
    ],
    /**
    * @desc 更新原生锚点
    * @doc  https://open.oceanengine.com/labels/7/docs/1780079786680328
    **/
    'openNativeAnchorUpdatePostApi' => [
        'desc' => '更新原生锚点',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1780079786680328',
        'call' => AdOceanSdk\Tools\Api\NativeAnchorUpdatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\NativeAnchorUpdatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\NativeAnchorUpdatePostResponse::class,
    ],
    /**
    * @desc 获取Access Token
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710505596940
    **/
    'openOauthAccessTokenGetApi' => [
        'desc' => '获取Access Token',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710505596940',
        'call' => AdOceanSdk\Oauth\Api\OauthAccessTokenGetApi::class,
        'params' => AdOceanSdk\Oauth\Params\OauthAccessTokenGetParams::class,
        'response' => AdOceanSdk\Oauth\Response\OauthAccessTokenGetResponse::class,
    ],
    /**
    * @desc 获取已授权账户
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710506574848
    **/
    'openOauthAdvertiserGetApi' => [
        'desc' => '获取已授权账户',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710506574848',
        'call' => AdOceanSdk\Oauth\Api\OauthAdvertiserGetApi::class,
        'params' => AdOceanSdk\Oauth\Params\OauthAdvertiserGetParams::class,
        'response' => AdOceanSdk\Oauth\Response\OauthAdvertiserGetResponse::class,
    ],
    /**
    * @desc 获取APP Access Token
    * @doc  https://open.oceanengine.com/labels/7/docs/1713655428885516
    **/
    'openOauthAppAccessTokenPostApi' => [
        'desc' => '获取APP Access Token',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1713655428885516',
        'call' => AdOceanSdk\Oauth\Api\OauthAppAccessTokenPostApi::class,
        'params' => AdOceanSdk\Oauth\Params\OauthAppAccessTokenPostParams::class,
        'response' => AdOceanSdk\Oauth\Response\OauthAppAccessTokenPostResponse::class,
    ],
    /**
    * @desc 刷新Refresh Token
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710506097679
    **/
    'openOauthRefreshTokenPostApi' => [
        'desc' => '刷新Refresh Token',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710506097679',
        'call' => AdOceanSdk\Oauth\Api\OauthRefreshTokenPostApi::class,
        'params' => AdOceanSdk\Oauth\Params\OauthRefreshTokenPostParams::class,
        'response' => AdOceanSdk\Oauth\Response\OauthRefreshTokenPostResponse::class,
    ],
    /**
    * @desc 获取授权User信息
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710507039756
    **/
    'openOauthUserInfoGetApi' => [
        'desc' => '获取授权User信息',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710507039756',
        'call' => AdOceanSdk\Oauth\Api\OauthUserInfoGetApi::class,
        'params' => AdOceanSdk\Oauth\Params\OauthUserInfoGetParams::class,
        'response' => AdOceanSdk\Oauth\Response\OauthUserInfoGetResponse::class,
    ],
    /**
    * @desc 批量添加投放项目下素材
    * @doc  https://open.oceanengine.com/labels/7/docs/1854929666566346
    **/
    'openOcProjectMaterialCreatePostApi' => [
        'desc' => '批量添加投放项目下素材',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1854929666566346',
        'call' => AdOceanSdk\UNI\Api\OcProjectMaterialCreatePostApi::class,
        'params' => AdOceanSdk\UNI\Params\OcProjectMaterialCreatePostParams::class,
        'response' => AdOceanSdk\UNI\Response\OcProjectMaterialCreatePostResponse::class,
    ],
    /**
    * @desc 获取投放项目下素材
    * @doc  https://open.oceanengine.com/labels/7/docs/1854927239666825
    **/
    'openOcProjectMaterialGetApi' => [
        'desc' => '获取投放项目下素材',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1854927239666825',
        'call' => AdOceanSdk\UNI\Api\OcProjectMaterialGetApi::class,
        'params' => AdOceanSdk\UNI\Params\OcProjectMaterialGetParams::class,
        'response' => AdOceanSdk\UNI\Response\OcProjectMaterialGetResponse::class,
    ],
    /**
    * @desc 批量修改投放项目下素材状态
    * @doc  https://open.oceanengine.com/labels/7/docs/1854930119140363
    **/
    'openOcProjectMaterialStatusUpdatePostApi' => [
        'desc' => '批量修改投放项目下素材状态',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1854930119140363',
        'call' => AdOceanSdk\UNI\Api\OcProjectMaterialStatusUpdatePostApi::class,
        'params' => AdOceanSdk\UNI\Params\OcProjectMaterialStatusUpdatePostParams::class,
        'response' => AdOceanSdk\UNI\Response\OcProjectMaterialStatusUpdatePostResponse::class,
    ],
    /**
    * @desc 批量更新项目预算
    * @doc  https://open.oceanengine.com/labels/7/docs/1755353873798155
    **/
    'openProjectBudgetUpdatePostApi' => [
        'desc' => '批量更新项目预算',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1755353873798155',
        'call' => AdOceanSdk\Advertising\Api\ProjectBudgetUpdatePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\ProjectBudgetUpdatePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\ProjectBudgetUpdatePostResponse::class,
    ],
    /**
    * @desc 批量更新项目出价NEW
    * @doc  https://open.oceanengine.com/labels/34/docs/1858174581876745?origin=left_nav
    **/
    'openProjectCpaBidUpdatePostApi' => [
        'desc' => '批量更新项目出价NEW',
        'doc' => 'https://open.oceanengine.com/labels/34/docs/1858174581876745?origin=left_nav',
        'call' => AdOceanSdk\Advertising\Api\ProjectCpaBidUpdatePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\ProjectCpaBidUpdatePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\ProjectCpaBidUpdatePostResponse::class,
    ],
    /**
    * @desc 创建项目
    * @doc  https://open.oceanengine.com/labels/7/docs/1740868093375503
    **/
    'openProjectCreatePostApi' => [
        'desc' => '创建项目',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1740868093375503',
        'call' => AdOceanSdk\Advertising\Api\ProjectCreatePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\ProjectCreatePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\ProjectCreatePostResponse::class,
    ],
    /**
    * @desc 批量更新深层项目出价NEW
    * @doc  https://open.oceanengine.com/labels/34/docs/1858175093068809?origin=left_nav
    **/
    'openProjectDeepCpaBidUpdatePostApi' => [
        'desc' => '批量更新深层项目出价NEW',
        'doc' => 'https://open.oceanengine.com/labels/34/docs/1858175093068809?origin=left_nav',
        'call' => AdOceanSdk\Advertising\Api\ProjectDeepCpaBidUpdatePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\ProjectDeepCpaBidUpdatePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\ProjectDeepCpaBidUpdatePostResponse::class,
    ],
    /**
    * @desc 批量删除项目
    * @doc  https://open.oceanengine.com/labels/7/docs/1740944781036608
    **/
    'openProjectDeletePostApi' => [
        'desc' => '批量删除项目',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1740944781036608',
        'call' => AdOceanSdk\Advertising\Api\ProjectDeletePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\ProjectDeletePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\ProjectDeletePostResponse::class,
    ],
    /**
    * @desc 获取项目列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1740937147595776
    **/
    'openProjectListGetApi' => [
        'desc' => '获取项目列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1740937147595776',
        'call' => AdOceanSdk\Advertising\Api\ProjectListGetApi::class,
        'params' => AdOceanSdk\Advertising\Params\ProjectListGetParams::class,
        'response' => AdOceanSdk\Advertising\Response\ProjectListGetResponse::class,
    ],
    /**
    * @desc 获取投放项目审核建议
    * @doc  https://open.oceanengine.com/labels/7/docs/1854930234989579
    **/
    'openProjectRejectReasonGetApi' => [
        'desc' => '获取投放项目审核建议',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1854930234989579',
        'call' => AdOceanSdk\OcProject\Api\ProjectRejectReasonGetApi::class,
        'params' => AdOceanSdk\OcProject\Params\ProjectRejectReasonGetParams::class,
        'response' => AdOceanSdk\OcProject\Response\ProjectRejectReasonGetResponse::class,
    ],
    /**
    * @desc 批量修改项目ROI系数
    * @doc  https://open.oceanengine.com/labels/34/docs/1794208148473859?origin=left_nav
    **/
    'openProjectRoigoalUpdatePostApi' => [
        'desc' => '批量修改项目ROI系数',
        'doc' => 'https://open.oceanengine.com/labels/34/docs/1794208148473859?origin=left_nav',
        'call' => AdOceanSdk\Advertising\Api\ProjectRoigoalUpdatePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\ProjectRoigoalUpdatePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\ProjectRoigoalUpdatePostResponse::class,
    ],
    /**
    * @desc 批量更新项目投放时间
    * @doc  https://open.oceanengine.com/labels/7/docs/1779258970970184
    **/
    'openProjectScheduleTimeUpdatePostApi' => [
        'desc' => '批量更新项目投放时间',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1779258970970184',
        'call' => AdOceanSdk\Advertising\Api\ProjectScheduleTimeUpdatePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\ProjectScheduleTimeUpdatePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\ProjectScheduleTimeUpdatePostResponse::class,
    ],
    /**
    * @desc 批量更新项目状态
    * @doc  https://open.oceanengine.com/labels/7/docs/1740941413906432
    **/
    'openProjectStatusUpdatePostApi' => [
        'desc' => '批量更新项目状态',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1740941413906432',
        'call' => AdOceanSdk\Advertising\Api\ProjectStatusUpdatePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\ProjectStatusUpdatePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\ProjectStatusUpdatePostResponse::class,
    ],
    /**
    * @desc 获取项目下剩余可建调控任务数量
    * @doc  https://open.oceanengine.com/labels/7/docs/1872130175108228
    **/
    'openProjectStdProjectToolsGetApi' => [
        'desc' => '获取项目下剩余可建调控任务数量',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1872130175108228',
        'call' => AdOceanSdk\OcProject\Api\ProjectStdProjectToolsGetApi::class,
        'params' => AdOceanSdk\OcProject\Params\ProjectStdProjectToolsGetParams::class,
        'response' => AdOceanSdk\OcProject\Response\ProjectStdProjectToolsGetResponse::class,
    ],
    /**
    * @desc 获取项目/调控任务保障历史列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1872131888860160
    **/
    'openProjectToolsCompensateHistoryListGetApi' => [
        'desc' => '获取项目/调控任务保障历史列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1872131888860160',
        'call' => AdOceanSdk\OcProject\Api\ProjectToolsCompensateHistoryListGetApi::class,
        'params' => AdOceanSdk\OcProject\Params\ProjectToolsCompensateHistoryListGetParams::class,
        'response' => AdOceanSdk\OcProject\Response\ProjectToolsCompensateHistoryListGetResponse::class,
    ],
    /**
    * @desc 获取任务成本保障状态
    * @doc  https://open.oceanengine.com/labels/7/docs/1872133236794380
    **/
    'openProjectToolsCostProtectStatusGetApi' => [
        'desc' => '获取任务成本保障状态',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1872133236794380',
        'call' => AdOceanSdk\OcProject\Api\ProjectToolsCostProtectStatusGetApi::class,
        'params' => AdOceanSdk\OcProject\Params\ProjectToolsCostProtectStatusGetParams::class,
        'response' => AdOceanSdk\OcProject\Response\ProjectToolsCostProtectStatusGetResponse::class,
    ],
    /**
    * @desc 创建素材起量调控任务
    * @doc  https://open.oceanengine.com/labels/7/docs/1872041259727386
    **/
    'openProjectToolsMaterialRaiseCreatePostApi' => [
        'desc' => '创建素材起量调控任务',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1872041259727386',
        'call' => AdOceanSdk\OcProject\Api\ProjectToolsMaterialRaiseCreatePostApi::class,
        'params' => AdOceanSdk\OcProject\Params\ProjectToolsMaterialRaiseCreatePostParams::class,
        'response' => AdOceanSdk\OcProject\Response\ProjectToolsMaterialRaiseCreatePostResponse::class,
    ],
    /**
    * @desc 删除素材起量调控任务
    * @doc  https://open.oceanengine.com/labels/7/docs/1872038932102156
    **/
    'openProjectToolsMaterialRaiseDeletePostApi' => [
        'desc' => '删除素材起量调控任务',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1872038932102156',
        'call' => AdOceanSdk\OcProject\Api\ProjectToolsMaterialRaiseDeletePostApi::class,
        'params' => AdOceanSdk\OcProject\Params\ProjectToolsMaterialRaiseDeletePostParams::class,
        'response' => AdOceanSdk\OcProject\Response\ProjectToolsMaterialRaiseDeletePostResponse::class,
    ],
    /**
    * @desc 获取素材起量调控任务列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1872033559772938
    **/
    'openProjectToolsMaterialRaiseGetApi' => [
        'desc' => '获取素材起量调控任务列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1872033559772938',
        'call' => AdOceanSdk\OcProject\Api\ProjectToolsMaterialRaiseGetApi::class,
        'params' => AdOceanSdk\OcProject\Params\ProjectToolsMaterialRaiseGetParams::class,
        'response' => AdOceanSdk\OcProject\Response\ProjectToolsMaterialRaiseGetResponse::class,
    ],
    /**
    * @desc 编辑素材起量调控任务NEW
    * @doc  https://open.oceanengine.com/labels/7/docs/1883614245400586
    **/
    'openProjectToolsMaterialRaiseUpdatePostApi' => [
        'desc' => '编辑素材起量调控任务NEW',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1883614245400586',
        'call' => AdOceanSdk\OcProject\Api\ProjectToolsMaterialRaiseUpdatePostApi::class,
        'params' => AdOceanSdk\OcProject\Params\ProjectToolsMaterialRaiseUpdatePostParams::class,
        'response' => AdOceanSdk\OcProject\Response\ProjectToolsMaterialRaiseUpdatePostResponse::class,
    ],
    /**
    * @desc 更新项目
    * @doc  https://open.oceanengine.com/labels/7/docs/1740936504522831
    **/
    'openProjectUpdatePostApi' => [
        'desc' => '更新项目',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1740936504522831',
        'call' => AdOceanSdk\Advertising\Api\ProjectUpdatePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\ProjectUpdatePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\ProjectUpdatePostResponse::class,
    ],
    /**
    * @desc 批量更新项目投放时段
    * @doc  https://open.oceanengine.com/labels/7/docs/1779260654537728
    **/
    'openProjectWeekScheduleUpdatePostApi' => [
        'desc' => '批量更新项目投放时段',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1779260654537728',
        'call' => AdOceanSdk\Advertising\Api\ProjectWeekScheduleUpdatePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\ProjectWeekScheduleUpdatePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\ProjectWeekScheduleUpdatePostResponse::class,
    ],
    /**
    * @desc 新建/修改白盒配置（广告升级版）
    * @doc  https://open.oceanengine.com/labels/7/docs/1760943644787716
    **/
    'openPromotionAutoGenerateConfigCreatePostApi' => [
        'desc' => '新建/修改白盒配置（广告升级版）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1760943644787716',
        'call' => AdOceanSdk\Advertising\Api\PromotionAutoGenerateConfigCreatePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\PromotionAutoGenerateConfigCreatePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\PromotionAutoGenerateConfigCreatePostResponse::class,
    ],
    /**
    * @desc 查询配置详情（广告升级版）
    * @doc  https://open.oceanengine.com/labels/7/docs/1760943993851915
    **/
    'openPromotionAutoGenerateConfigGetApi' => [
        'desc' => '查询配置详情（广告升级版）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1760943993851915',
        'call' => AdOceanSdk\Advertising\Api\PromotionAutoGenerateConfigGetApi::class,
        'params' => AdOceanSdk\Advertising\Params\PromotionAutoGenerateConfigGetParams::class,
        'response' => AdOceanSdk\Advertising\Response\PromotionAutoGenerateConfigGetResponse::class,
    ],
    /**
    * @desc 批量更新广告出价
    * @doc  https://open.oceanengine.com/labels/7/docs/1741031138305028
    **/
    'openPromotionBidUpdatePostApi' => [
        'desc' => '批量更新广告出价',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1741031138305028',
        'call' => AdOceanSdk\Advertising\Api\PromotionBidUpdatePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\PromotionBidUpdatePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\PromotionBidUpdatePostResponse::class,
    ],
    /**
    * @desc 批量更新广告预算
    * @doc  https://open.oceanengine.com/labels/7/docs/1741030872454148
    **/
    'openPromotionBudgetUpdatePostApi' => [
        'desc' => '批量更新广告预算',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1741030872454148',
        'call' => AdOceanSdk\Advertising\Api\PromotionBudgetUpdatePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\PromotionBudgetUpdatePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\PromotionBudgetUpdatePostResponse::class,
    ],
    /**
    * @desc 批量获取广告成本保障状态
    * @doc  https://open.oceanengine.com/labels/7/docs/1755355980850191
    **/
    'openPromotionCostProtectStatusGetApi' => [
        'desc' => '批量获取广告成本保障状态',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1755355980850191',
        'call' => AdOceanSdk\Advertising\Api\PromotionCostProtectStatusGetApi::class,
        'params' => AdOceanSdk\Advertising\Params\PromotionCostProtectStatusGetParams::class,
        'response' => AdOceanSdk\Advertising\Response\PromotionCostProtectStatusGetResponse::class,
    ],
    /**
    * @desc 创建广告
    * @doc  https://open.oceanengine.com/labels/7/docs/1740946299496459
    **/
    'openPromotionCreatePostApi' => [
        'desc' => '创建广告',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1740946299496459',
        'call' => AdOceanSdk\Advertising\Api\PromotionCreatePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\PromotionCreatePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\PromotionCreatePostResponse::class,
    ],
    /**
    * @desc 批量修改深度出价
    * @doc  https://open.oceanengine.com/labels/7/docs/1755355890182159
    **/
    'openPromotionDeepBidUpdatePostApi' => [
        'desc' => '批量修改深度出价',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1755355890182159',
        'call' => AdOceanSdk\Advertising\Api\PromotionDeepBidUpdatePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\PromotionDeepBidUpdatePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\PromotionDeepBidUpdatePostResponse::class,
    ],
    /**
    * @desc 批量删除广告
    * @doc  https://open.oceanengine.com/labels/7/docs/1741031376580675
    **/
    'openPromotionDeletePostApi' => [
        'desc' => '批量删除广告',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1741031376580675',
        'call' => AdOceanSdk\Advertising\Api\PromotionDeletePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\PromotionDeletePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\PromotionDeletePostResponse::class,
    ],
    /**
    * @desc 获取广告列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1741028841006095
    **/
    'openPromotionListGetApi' => [
        'desc' => '获取广告列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1741028841006095',
        'call' => AdOceanSdk\Advertising\Api\PromotionListGetApi::class,
        'params' => AdOceanSdk\Advertising\Params\PromotionListGetParams::class,
        'response' => AdOceanSdk\Advertising\Response\PromotionListGetResponse::class,
    ],
    /**
    * @desc 批量获取广告审核建议
    * @doc  https://open.oceanengine.com/labels/7/docs/1741031528693771
    **/
    'openPromotionRejectReasonGetApi' => [
        'desc' => '批量获取广告审核建议',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1741031528693771',
        'call' => AdOceanSdk\Advertising\Api\PromotionRejectReasonGetApi::class,
        'params' => AdOceanSdk\Advertising\Params\PromotionRejectReasonGetParams::class,
        'response' => AdOceanSdk\Advertising\Response\PromotionRejectReasonGetResponse::class,
    ],
    /**
    * @desc 批量更新广告投放时段
    * @doc  https://open.oceanengine.com/labels/7/docs/1769912402184199
    **/
    'openPromotionScheduleTimeUpdatePostApi' => [
        'desc' => '批量更新广告投放时段',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1769912402184199',
        'call' => AdOceanSdk\Advertising\Api\PromotionScheduleTimeUpdatePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\PromotionScheduleTimeUpdatePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\PromotionScheduleTimeUpdatePostResponse::class,
    ],
    /**
    * @desc 批量更新广告启用状态
    * @doc  https://open.oceanengine.com/labels/7/docs/1741031308559364
    **/
    'openPromotionStatusUpdatePostApi' => [
        'desc' => '批量更新广告启用状态',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1741031308559364',
        'call' => AdOceanSdk\Advertising\Api\PromotionStatusUpdatePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\PromotionStatusUpdatePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\PromotionStatusUpdatePostResponse::class,
    ],
    /**
    * @desc 修改广告
    * @doc  https://open.oceanengine.com/labels/7/docs/1740952287987719
    **/
    'openPromotionUpdatePostApi' => [
        'desc' => '修改广告',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1740952287987719',
        'call' => AdOceanSdk\Advertising\Api\PromotionUpdatePostApi::class,
        'params' => AdOceanSdk\Advertising\Params\PromotionUpdatePostParams::class,
        'response' => AdOceanSdk\Advertising\Response\PromotionUpdatePostResponse::class,
    ],
    /**
    * @desc 广告主数据
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710550620160
    **/
    'openReportAdvertiserGetApi' => [
        'desc' => '广告主数据',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710550620160',
        'call' => AdOceanSdk\Report\Api\ReportAdvertiserGetApi::class,
        'params' => AdOceanSdk\Report\Params\ReportAdvertiserGetParams::class,
        'response' => AdOceanSdk\Report\Response\ReportAdvertiserGetResponse::class,
    ],
    /**
    * @desc 广告组数据
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710551161856
    **/
    'openReportCampaignGetApi' => [
        'desc' => '广告组数据',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710551161856',
        'call' => AdOceanSdk\Report\Api\ReportCampaignGetApi::class,
        'params' => AdOceanSdk\Report\Params\ReportCampaignGetParams::class,
        'response' => AdOceanSdk\Report\Response\ReportCampaignGetResponse::class,
    ],
    /**
    * @desc 广告创意数据
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710552261644
    **/
    'openReportCreativeGetApi' => [
        'desc' => '广告创意数据',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710552261644',
        'call' => AdOceanSdk\Report\Api\ReportCreativeGetApi::class,
        'params' => AdOceanSdk\Report\Params\ReportCreativeGetParams::class,
        'response' => AdOceanSdk\Report\Response\ReportCreativeGetResponse::class,
    ],
    /**
    * @desc 获取自定义报表可用指标和维度
    * @doc  https://open.oceanengine.com/labels/7/docs/1755261744248832
    **/
    'openReportCustomConfigGetApi' => [
        'desc' => '获取自定义报表可用指标和维度',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1755261744248832',
        'call' => AdOceanSdk\Report\Api\ReportCustomConfigGetApi::class,
        'params' => AdOceanSdk\Report\Params\ReportCustomConfigGetParams::class,
        'response' => AdOceanSdk\Report\Response\ReportCustomConfigGetResponse::class,
    ],
    /**
    * @desc 自定义报表
    * @doc  https://open.oceanengine.com/labels/7/docs/1741387668314126
    **/
    'openReportCustomGetApi' => [
        'desc' => '自定义报表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1741387668314126',
        'call' => AdOceanSdk\Report\Api\ReportCustomGetApi::class,
        'params' => AdOceanSdk\Report\Params\ReportCustomGetParams::class,
        'response' => AdOceanSdk\Report\Response\ReportCustomGetResponse::class,
    ],
    /**
    * @desc 多合一数据报表接口
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710554400780
    **/
    'openReportIntergratedGetApi' => [
        'desc' => '多合一数据报表接口',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710554400780',
        'call' => AdOceanSdk\Report\Api\ReportIntergratedGetApi::class,
        'params' => AdOceanSdk\Report\Params\ReportIntergratedGetParams::class,
        'response' => AdOceanSdk\Report\Response\ReportIntergratedGetResponse::class,
    ],
    /**
    * @desc 橙子建站落地页数据
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710565390348
    **/
    'openReportSitePageGetApi' => [
        'desc' => '橙子建站落地页数据',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710565390348',
        'call' => AdOceanSdk\Report\Api\ReportSitePageGetApi::class,
        'params' => AdOceanSdk\Report\Params\ReportSitePageGetParams::class,
        'response' => AdOceanSdk\Report\Response\ReportSitePageGetResponse::class,
    ],
    /**
    * @desc 资金共享-共享钱包信息查询
    * @doc  https://open.oceanengine.com/labels/7/docs/1798465885126668
    **/
    'openSharedWalletMainWalletGetApi' => [
        'desc' => '资金共享-共享钱包信息查询',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1798465885126668',
        'call' => AdOceanSdk\Fund\Api\SharedWalletMainWalletGetApi::class,
        'params' => AdOceanSdk\Fund\Params\SharedWalletMainWalletGetParams::class,
        'response' => AdOceanSdk\Fund\Response\SharedWalletMainWalletGetResponse::class,
    ],
    /**
    * @desc 基于站点创建模板
    * @doc  https://open.oceanengine.com/labels/7/docs/1722273160450059
    **/
    'openSiteTemplateCreatePostApi' => [
        'desc' => '基于站点创建模板',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1722273160450059',
        'call' => AdOceanSdk\Tools\Api\SiteTemplateCreatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\SiteTemplateCreatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\SiteTemplateCreatePostResponse::class,
    ],
    /**
    * @desc 获取站点模版列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1722273219292292
    **/
    'openSiteTemplateGetApi' => [
        'desc' => '获取站点模版列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1722273219292292',
        'call' => AdOceanSdk\Tools\Api\SiteTemplateGetApi::class,
        'params' => AdOceanSdk\Tools\Params\SiteTemplateGetParams::class,
        'response' => AdOceanSdk\Tools\Response\SiteTemplateGetResponse::class,
    ],
    /**
    * @desc 获取模板/站点URL
    * @doc  https://open.oceanengine.com/labels/7/docs/1772995231995911
    **/
    'openSiteTemplatePicUrlGetApi' => [
        'desc' => '获取模板/站点URL',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1772995231995911',
        'call' => AdOceanSdk\Tools\Api\SiteTemplatePicUrlGetApi::class,
        'params' => AdOceanSdk\Tools\Params\SiteTemplatePicUrlGetParams::class,
        'response' => AdOceanSdk\Tools\Response\SiteTemplatePicUrlGetResponse::class,
    ],
    /**
    * @desc 获取模版预览链接
    * @doc  https://open.oceanengine.com/labels/7/docs/1722273233146891
    **/
    'openSiteTemplatePreviewGetApi' => [
        'desc' => '获取模版预览链接',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1722273233146891',
        'call' => AdOceanSdk\Tools\Api\SiteTemplatePreviewGetApi::class,
        'params' => AdOceanSdk\Tools\Params\SiteTemplatePreviewGetParams::class,
        'response' => AdOceanSdk\Tools\Response\SiteTemplatePreviewGetResponse::class,
    ],
    /**
    * @desc 基于模板创建站点
    * @doc  https://open.oceanengine.com/labels/7/docs/1722273197263875
    **/
    'openSiteTemplateSiteCreatePostApi' => [
        'desc' => '基于模板创建站点',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1722273197263875',
        'call' => AdOceanSdk\Tools\Api\SiteTemplateSiteCreatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\SiteTemplateSiteCreatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\SiteTemplateSiteCreatePostResponse::class,
    ],
    /**
    * @desc 新增 Adv 订阅
    * @doc  https://open.oceanengine.com/labels/7/docs/1818567687958707
    **/
    'openSubscribeAccountsAddPostApi' => [
        'desc' => '新增 Adv 订阅',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1818567687958707',
        'call' => AdOceanSdk\Subscribe\Api\SubscribeAccountsAddPostApi::class,
        'params' => AdOceanSdk\Subscribe\Params\SubscribeAccountsAddPostParams::class,
        'response' => AdOceanSdk\Subscribe\Response\SubscribeAccountsAddPostResponse::class,
    ],
    /**
    * @desc 查询订阅 Adv
    * @doc  https://open.oceanengine.com/labels/7/docs/1818567348129040
    **/
    'openSubscribeAccountsListGetApi' => [
        'desc' => '查询订阅 Adv',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1818567348129040',
        'call' => AdOceanSdk\Subscribe\Api\SubscribeAccountsListGetApi::class,
        'params' => AdOceanSdk\Subscribe\Params\SubscribeAccountsListGetParams::class,
        'response' => AdOceanSdk\Subscribe\Response\SubscribeAccountsListGetResponse::class,
    ],
    /**
    * @desc 取消 Adv 订阅
    * @doc  https://open.oceanengine.com/labels/7/docs/1818566670161920
    **/
    'openSubscribeAccountsRemovePostApi' => [
        'desc' => '取消 Adv 订阅',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1818566670161920',
        'call' => AdOceanSdk\Subscribe\Api\SubscribeAccountsRemovePostApi::class,
        'params' => AdOceanSdk\Subscribe\Params\SubscribeAccountsRemovePostParams::class,
        'response' => AdOceanSdk\Subscribe\Response\SubscribeAccountsRemovePostResponse::class,
    ],
    /**
    * @desc 行动号召字段内容获取
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710684229644
    **/
    'openToolsActionTextGetApi' => [
        'desc' => '行动号召字段内容获取',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710684229644',
        'call' => AdOceanSdk\Tools\Api\ToolsActionTextGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsActionTextGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsActionTextGetResponse::class,
    ],
    /**
    * @desc 获取广告预览二维码（升级版）
    * @doc  https://open.oceanengine.com/labels/7/docs/1763117461145604
    **/
    'openToolsAdPreviewQrcodeGetApi' => [
        'desc' => '获取广告预览二维码（升级版）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1763117461145604',
        'call' => AdOceanSdk\Tools\Api\ToolsAdPreviewQrcodeGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsAdPreviewQrcodeGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsAdPreviewQrcodeGetResponse::class,
    ],
    /**
    * @desc 查询广告质量度
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710677262351
    **/
    'openToolsAdQualityGetApi' => [
        'desc' => '查询广告质量度',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710677262351',
        'call' => AdOceanSdk\Tools\Api\ToolsAdQualityGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsAdQualityGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsAdQualityGetResponse::class,
    ],
    /**
    * @desc 查询广告计划学习期状态
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710684841984
    **/
    'openToolsAdStatExtraInfoGetApi' => [
        'desc' => '查询广告计划学习期状态',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710684841984',
        'call' => AdOceanSdk\Tools\Api\ToolsAdStatExtraInfoGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsAdStatExtraInfoGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsAdStatExtraInfoGetResponse::class,
    ],
    /**
    * @desc 获取行政信息
    * @doc  https://open.oceanengine.com/labels/7/docs/1709606596424718
    **/
    'openToolsAdminInfoGetApi' => [
        'desc' => '获取行政信息',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1709606596424718',
        'call' => AdOceanSdk\Tools\Api\ToolsAdminInfoGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsAdminInfoGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsAdminInfoGetResponse::class,
    ],
    /**
    * @desc 获取字节小程序/小游戏详情内容
    * @doc  https://open.oceanengine.com/labels/7/docs/1778265753535620
    **/
    'openToolsAssetLinkListGetApi' => [
        'desc' => '获取字节小程序/小游戏详情内容',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1778265753535620',
        'call' => AdOceanSdk\Tools\Api\ToolsAssetLinkListGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsAssetLinkListGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsAssetLinkListGetResponse::class,
    ],
    /**
    * @desc 获取抖音授权关系
    * @doc  https://open.oceanengine.com/labels/7/docs/1729983667746823
    **/
    'openToolsAwemeAuthListGetApi' => [
        'desc' => '获取抖音授权关系',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1729983667746823',
        'call' => AdOceanSdk\Tools\Api\ToolsAwemeAuthListGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsAwemeAuthListGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsAwemeAuthListGetResponse::class,
    ],
    /**
    * @desc 建议日预算及预期成本
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710676657164
    **/
    'openToolsBidSuggestGetApi' => [
        'desc' => '建议日预算及预期成本',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710676657164',
        'call' => AdOceanSdk\Tools\Api\ToolsBidSuggestGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsBidSuggestGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsBidSuggestGetResponse::class,
    ],
    /**
    * @desc 查询建议出价（巨量广告升级版）
    * @doc  https://open.oceanengine.com/labels/7/docs/1771363823169544
    **/
    'openToolsBidsSuggestGetApi' => [
        'desc' => '查询建议出价（巨量广告升级版）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1771363823169544',
        'call' => AdOceanSdk\Tools\Api\ToolsBidsSuggestGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsBidsSuggestGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsBidsSuggestGetResponse::class,
    ],
    /**
    * @desc 取消微信小游戏/小程序共享关系
    * @doc  https://open.oceanengine.com/labels/7/docs/1773102677218368
    **/
    'openToolsBpAssetManagementShareCancelPostApi' => [
        'desc' => '取消微信小游戏/小程序共享关系',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1773102677218368',
        'call' => AdOceanSdk\Tools\Api\ToolsBpAssetManagementShareCancelPostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsBpAssetManagementShareCancelPostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsBpAssetManagementShareCancelPostResponse::class,
    ],
    /**
    * @desc 查看微信小游戏/小程序共享范围
    * @doc  https://open.oceanengine.com/labels/7/docs/1773105971421187
    **/
    'openToolsBpAssetManagementShareGetApi' => [
        'desc' => '查看微信小游戏/小程序共享范围',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1773105971421187',
        'call' => AdOceanSdk\Tools\Api\ToolsBpAssetManagementShareGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsBpAssetManagementShareGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsBpAssetManagementShareGetResponse::class,
    ],
    /**
    * @desc 设置微信小游戏/小程序共享
    * @doc  https://open.oceanengine.com/labels/7/docs/1773089427219584
    **/
    'openToolsBpAssetManagementSharePostApi' => [
        'desc' => '设置微信小游戏/小程序共享',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1773089427219584',
        'call' => AdOceanSdk\Tools\Api\ToolsBpAssetManagementSharePostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsBpAssetManagementSharePostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsBpAssetManagementSharePostResponse::class,
    ],
    /**
    * @desc 回传有效线索
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710631812096
    **/
    'openToolsClueCallbackPostApi' => [
        'desc' => '回传有效线索',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710631812096',
        'call' => AdOceanSdk\Tools\Api\ToolsClueCallbackPostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsClueCallbackPostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsClueCallbackPostResponse::class,
    ],
    /**
    * @desc 获取线索列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710631271436
    **/
    'openToolsClueGetApi' => [
        'desc' => '获取线索列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710631271436',
        'call' => AdOceanSdk\Tools\Api\ToolsClueGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsClueGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsClueGetResponse::class,
    ],
    /**
    * @desc 获取评论列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1754803808580608
    **/
    'openToolsCommentGetApi' => [
        'desc' => '获取评论列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1754803808580608',
        'call' => AdOceanSdk\Tools\Api\ToolsCommentGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsCommentGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsCommentGetResponse::class,
    ],
    /**
    * @desc 隐藏评论
    * @doc  https://open.oceanengine.com/labels/7/docs/1754804147204108
    **/
    'openToolsCommentHidePostApi' => [
        'desc' => '隐藏评论',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1754804147204108',
        'call' => AdOceanSdk\Tools\Api\ToolsCommentHidePostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsCommentHidePostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsCommentHidePostResponse::class,
    ],
    /**
    * @desc 获取评论统计指标
    * @doc  https://open.oceanengine.com/labels/7/docs/1779551814119427
    **/
    'openToolsCommentMetricsGetApi' => [
        'desc' => '获取评论统计指标',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1779551814119427',
        'call' => AdOceanSdk\Tools\Api\ToolsCommentMetricsGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsCommentMetricsGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsCommentMetricsGetResponse::class,
    ],
    /**
    * @desc 获取评论视频ID列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1773084580896776
    **/
    'openToolsCommentMid2itemIdGetApi' => [
        'desc' => '获取评论视频ID列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1773084580896776',
        'call' => AdOceanSdk\Tools\Api\ToolsCommentMid2itemIdGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsCommentMid2itemIdGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsCommentMid2itemIdGetResponse::class,
    ],
    /**
    * @desc 回复评论
    * @doc  https://open.oceanengine.com/labels/7/docs/1754803971592192
    **/
    'openToolsCommentReplyPostApi' => [
        'desc' => '回复评论',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1754803971592192',
        'call' => AdOceanSdk\Tools\Api\ToolsCommentReplyPostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsCommentReplyPostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsCommentReplyPostResponse::class,
    ],
    /**
    * @desc 查询国家/区域信息
    * @doc  https://open.oceanengine.com/labels/7/docs/1709606374050823
    **/
    'openToolsCountryInfoGetApi' => [
        'desc' => '查询国家/区域信息',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1709606374050823',
        'call' => AdOceanSdk\Tools\Api\ToolsCountryInfoGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsCountryInfoGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsCountryInfoGetResponse::class,
    ],
    /**
    * @desc 创建动态创意词包
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710717478927
    **/
    'openToolsCreativeWordCreatePostApi' => [
        'desc' => '创建动态创意词包',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710717478927',
        'call' => AdOceanSdk\Tools\Api\ToolsCreativeWordCreatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsCreativeWordCreatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsCreativeWordCreatePostResponse::class,
    ],
    /**
    * @desc 删除动态创意词包
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710719368207
    **/
    'openToolsCreativeWordDeletePostApi' => [
        'desc' => '删除动态创意词包',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710719368207',
        'call' => AdOceanSdk\Tools\Api\ToolsCreativeWordDeletePostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsCreativeWordDeletePostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsCreativeWordDeletePostResponse::class,
    ],
    /**
    * @desc 查询动态创意词包
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710718137356
    **/
    'openToolsCreativeWordSelectGetApi' => [
        'desc' => '查询动态创意词包',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710718137356',
        'call' => AdOceanSdk\Tools\Api\ToolsCreativeWordSelectGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsCreativeWordSelectGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsCreativeWordSelectGetResponse::class,
    ],
    /**
    * @desc 更新动态创意词包
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710718730240
    **/
    'openToolsCreativeWordUpdatePostApi' => [
        'desc' => '更新动态创意词包',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710718730240',
        'call' => AdOceanSdk\Tools\Api\ToolsCreativeWordUpdatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsCreativeWordUpdatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsCreativeWordUpdatePostResponse::class,
    ],
    /**
    * @desc 取消资产共享
    * @doc  https://open.oceanengine.com/labels/7/docs/1848328204842138?origin=left_nav
    **/
    'openToolsEbpAssetAuthCancelPostApi' => [
        'desc' => '取消资产共享',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1848328204842138?origin=left_nav',
        'call' => AdOceanSdk\Tools\Api\ToolsEbpAssetAuthCancelPostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEbpAssetAuthCancelPostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEbpAssetAuthCancelPostResponse::class,
    ],
    /**
    * @desc 查询资产共享范围
    * @doc  https://open.oceanengine.com/labels/7/docs/1848326390305163?origin=left_nav
    **/
    'openToolsEbpAssetAuthListGetApi' => [
        'desc' => '查询资产共享范围',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1848326390305163?origin=left_nav',
        'call' => AdOceanSdk\Tools\Api\ToolsEbpAssetAuthListGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEbpAssetAuthListGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEbpAssetAuthListGetResponse::class,
    ],
    /**
    * @desc 添加资产共享
    * @doc  https://open.oceanengine.com/labels/7/docs/1848327327721671?origin=left_nav
    **/
    'openToolsEbpAssetAuthPostApi' => [
        'desc' => '添加资产共享',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1848327327721671?origin=left_nav',
        'call' => AdOceanSdk\Tools\Api\ToolsEbpAssetAuthPostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEbpAssetAuthPostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEbpAssetAuthPostResponse::class,
    ],
    /**
    * @desc 升级版工作台素材共享
    * @doc  https://open.oceanengine.com/labels/7/docs/1854120947746880?origin=left_nav
    **/
    'openToolsEbpMaterialAuthCreatePostApi' => [
        'desc' => '升级版工作台素材共享',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1854120947746880?origin=left_nav',
        'call' => AdOceanSdk\Tools\Api\ToolsEbpMaterialAuthCreatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEbpMaterialAuthCreatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEbpMaterialAuthCreatePostResponse::class,
    ],
    /**
    * @desc 升级版工作台取消素材共享
    * @doc  https://open.oceanengine.com/labels/7/docs/1855452458903624?origin=left_nav
    **/
    'openToolsEbpMaterialAuthDeletePostApi' => [
        'desc' => '升级版工作台取消素材共享',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1855452458903624?origin=left_nav',
        'call' => AdOceanSdk\Tools\Api\ToolsEbpMaterialAuthDeletePostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEbpMaterialAuthDeletePostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEbpMaterialAuthDeletePostResponse::class,
    ],
    /**
    * @desc 升级版工作台查询素材共享范围
    * @doc  https://open.oceanengine.com/labels/7/docs/1855451294366919?origin=left_nav
    **/
    'openToolsEbpMaterialAuthListGetApi' => [
        'desc' => '升级版工作台查询素材共享范围',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1855451294366919?origin=left_nav',
        'call' => AdOceanSdk\Tools\Api\ToolsEbpMaterialAuthListGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEbpMaterialAuthListGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEbpMaterialAuthListGetResponse::class,
    ],
    /**
    * @desc 新建字节小程序
    * @doc  https://open.oceanengine.com/labels/7/docs/1847487532455299?origin=left_nav
    **/
    'openToolsEbpMicroAppletCreatePostApi' => [
        'desc' => '新建字节小程序',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1847487532455299?origin=left_nav',
        'call' => AdOceanSdk\Tools\Api\ToolsEbpMicroAppletCreatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEbpMicroAppletCreatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEbpMicroAppletCreatePostResponse::class,
    ],
    /**
    * @desc 获取字节小程序link详情
    * @doc  https://open.oceanengine.com/labels/7/docs/1847487745198092?origin=left_nav
    **/
    'openToolsEbpMicroAppletLinkListGetApi' => [
        'desc' => '获取字节小程序link详情',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1847487745198092?origin=left_nav',
        'call' => AdOceanSdk\Tools\Api\ToolsEbpMicroAppletLinkListGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEbpMicroAppletLinkListGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEbpMicroAppletLinkListGetResponse::class,
    ],
    /**
    * @desc 获取字节小程序列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1847487562418308?origin=left_nav
    **/
    'openToolsEbpMicroAppletListGetApi' => [
        'desc' => '获取字节小程序列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1847487562418308?origin=left_nav',
        'call' => AdOceanSdk\Tools\Api\ToolsEbpMicroAppletListGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEbpMicroAppletListGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEbpMicroAppletListGetResponse::class,
    ],
    /**
    * @desc 更新字节小程序
    * @doc  https://open.oceanengine.com/labels/7/docs/1847487541689347?origin=left_nav
    **/
    'openToolsEbpMicroAppletUpdatePostApi' => [
        'desc' => '更新字节小程序',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1847487541689347?origin=left_nav',
        'call' => AdOceanSdk\Tools\Api\ToolsEbpMicroAppletUpdatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEbpMicroAppletUpdatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEbpMicroAppletUpdatePostResponse::class,
    ],
    /**
    * @desc 获取字节小游戏链接详情
    * @doc  https://open.oceanengine.com/labels/7/docs/1847487751501836?origin=left_nav
    **/
    'openToolsEbpMicroGameLinkListGetApi' => [
        'desc' => '获取字节小游戏链接详情',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1847487751501836?origin=left_nav',
        'call' => AdOceanSdk\Tools\Api\ToolsEbpMicroGameLinkListGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEbpMicroGameLinkListGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEbpMicroGameLinkListGetResponse::class,
    ],
    /**
    * @desc 获取组织认证及授权主体列表NEW
    * @doc  https://open.oceanengine.com/labels/7/docs/1855089467521035?origin=left_nav
    **/
    'openToolsEbpSubjectListGetApi' => [
        'desc' => '获取组织认证及授权主体列表NEW',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1855089467521035?origin=left_nav',
        'call' => AdOceanSdk\Tools\Api\ToolsEbpSubjectListGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEbpSubjectListGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEbpSubjectListGetResponse::class,
    ],
    /**
    * @desc 升级版工作台获取视频素材评估标签
    * @doc  https://open.oceanengine.com/labels/7/docs/1855453250877440?origin=left_nav
    **/
    'openToolsEbpVideoAttributesListGetApi' => [
        'desc' => '升级版工作台获取视频素材评估标签',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1855453250877440?origin=left_nav',
        'call' => AdOceanSdk\Tools\Api\ToolsEbpVideoAttributesListGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEbpVideoAttributesListGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEbpVideoAttributesListGetResponse::class,
    ],
    /**
    * @desc 升级版工作台批量删除视频
    * @doc  https://open.oceanengine.com/labels/7/docs/1855450454372428?origin=left_nav
    **/
    'openToolsEbpVideoDeletePostApi' => [
        'desc' => '升级版工作台批量删除视频',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1855450454372428?origin=left_nav',
        'call' => AdOceanSdk\Tools\Api\ToolsEbpVideoDeletePostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEbpVideoDeletePostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEbpVideoDeletePostResponse::class,
    ],
    /**
    * @desc 升级版工作台更新视频
    * @doc  https://open.oceanengine.com/labels/7/docs/1855449500037184?origin=left_nav
    **/
    'openToolsEbpVideoUpdatePostApi' => [
        'desc' => '升级版工作台更新视频',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1855449500037184?origin=left_nav',
        'call' => AdOceanSdk\Tools\Api\ToolsEbpVideoUpdatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEbpVideoUpdatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEbpVideoUpdatePostResponse::class,
    ],
    /**
    * @desc 升级版工作台上传视频
    * @doc  https://open.oceanengine.com/labels/7/docs/1855448450527623?origin=left_nav
    **/
    'openToolsEbpVideoUploadPostApi' => [
        'desc' => '升级版工作台上传视频',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1855448450527623?origin=left_nav',
        'call' => AdOceanSdk\Tools\Api\ToolsEbpVideoUploadPostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEbpVideoUploadPostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEbpVideoUploadPostResponse::class,
    ],
    /**
    * @desc 新建微信小程序
    * @doc  https://open.oceanengine.com/labels/7/docs/1847487724040192?origin=left_nav
    **/
    'openToolsEbpWechatAppletCreatePostApi' => [
        'desc' => '新建微信小程序',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1847487724040192?origin=left_nav',
        'call' => AdOceanSdk\Tools\Api\ToolsEbpWechatAppletCreatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEbpWechatAppletCreatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEbpWechatAppletCreatePostResponse::class,
    ],
    /**
    * @desc 获取微信小程序列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1847487716271104?origin=left_nav
    **/
    'openToolsEbpWechatAppletListGetApi' => [
        'desc' => '获取微信小程序列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1847487716271104?origin=left_nav',
        'call' => AdOceanSdk\Tools\Api\ToolsEbpWechatAppletListGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEbpWechatAppletListGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEbpWechatAppletListGetResponse::class,
    ],
    /**
    * @desc 更新微信小程序
    * @doc  https://open.oceanengine.com/labels/7/docs/1847487757321420?origin=left_nav
    **/
    'openToolsEbpWechatAppletUpdatePostApi' => [
        'desc' => '更新微信小程序',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1847487757321420?origin=left_nav',
        'call' => AdOceanSdk\Tools\Api\ToolsEbpWechatAppletUpdatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEbpWechatAppletUpdatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEbpWechatAppletUpdatePostResponse::class,
    ],
    /**
    * @desc 查询受众预估结果
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710675422208
    **/
    'openToolsEstimateAudienceGetApi' => [
        'desc' => '查询受众预估结果',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710675422208',
        'call' => AdOceanSdk\Tools\Api\ToolsEstimateAudienceGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEstimateAudienceGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEstimateAudienceGetResponse::class,
    ],
    /**
    * @desc 获取预估点击成本
    * @doc  https://open.oceanengine.com/labels/7/docs/1717213696709710
    **/
    'openToolsEstimatedPriceGetApi' => [
        'desc' => '获取预估点击成本',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1717213696709710',
        'call' => AdOceanSdk\Tools\Api\ToolsEstimatedPriceGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEstimatedPriceGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEstimatedPriceGetResponse::class,
    ],
    /**
    * @desc 获取已创建资产详情（新）
    * @doc  https://open.oceanengine.com/labels/7/docs/1800988620664954
    **/
    'openToolsEventAllAssetsDetailGetApi' => [
        'desc' => '获取已创建资产详情（新）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1800988620664954',
        'call' => AdOceanSdk\Tools\Api\ToolsEventAllAssetsDetailGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEventAllAssetsDetailGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEventAllAssetsDetailGetResponse::class,
    ],
    /**
    * @desc 获取账户下资产列表（新）
    * @doc  https://open.oceanengine.com/labels/7/docs/1800985709803914
    **/
    'openToolsEventAllAssetsListGetApi' => [
        'desc' => '获取账户下资产列表（新）',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1800985709803914',
        'call' => AdOceanSdk\Tools\Api\ToolsEventAllAssetsListGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEventAllAssetsListGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEventAllAssetsListGetResponse::class,
    ],
    /**
    * @desc 获取已创建资产列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1705976384784395
    **/
    'openToolsEventAssetsGetApi' => [
        'desc' => '获取已创建资产列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1705976384784395',
        'call' => AdOceanSdk\Tools\Api\ToolsEventAssetsGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsEventAssetsGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsEventAssetsGetResponse::class,
    ],
    /**
    * @desc 查询白名单能力
    * @doc  https://open.oceanengine.com/labels/7/docs/1763407285579840
    **/
    'openToolsGrayGetApi' => [
        'desc' => '查询白名单能力',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1763407285579840',
        'call' => AdOceanSdk\Tools\Api\ToolsGrayGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsGrayGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsGrayGetResponse::class,
    ],
    /**
    * @desc 获取活动记录
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710632392704
    **/
    'openToolsKeyActionGetApi' => [
        'desc' => '获取活动记录',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710632392704',
        'call' => AdOceanSdk\Tools\Api\ToolsKeyActionGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsKeyActionGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsKeyActionGetResponse::class,
    ],
    /**
    * @desc 创建落地页组
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710628472844
    **/
    'openToolsLandingGroupCreatePostApi' => [
        'desc' => '创建落地页组',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710628472844',
        'call' => AdOceanSdk\Tools\Api\ToolsLandingGroupCreatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsLandingGroupCreatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsLandingGroupCreatePostResponse::class,
    ],
    /**
    * @desc 获取落地页组
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710629043212
    **/
    'openToolsLandingGroupGetApi' => [
        'desc' => '获取落地页组',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710629043212',
        'call' => AdOceanSdk\Tools\Api\ToolsLandingGroupGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsLandingGroupGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsLandingGroupGetResponse::class,
    ],
    /**
    * @desc 更新落地页组站点状态
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710629600256
    **/
    'openToolsLandingGroupSiteOptStatusUpdatePostApi' => [
        'desc' => '更新落地页组站点状态',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710629600256',
        'call' => AdOceanSdk\Tools\Api\ToolsLandingGroupSiteOptStatusUpdatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsLandingGroupSiteOptStatusUpdatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsLandingGroupSiteOptStatusUpdatePostResponse::class,
    ],
    /**
    * @desc 更新落地页组信息
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710630182912
    **/
    'openToolsLandingGroupUpdatePostApi' => [
        'desc' => '更新落地页组信息',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710630182912',
        'call' => AdOceanSdk\Tools\Api\ToolsLandingGroupUpdatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsLandingGroupUpdatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsLandingGroupUpdatePostResponse::class,
    ],
    /**
    * @desc 日志查询
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710682956815
    **/
    'openToolsLogSearchGetApi' => [
        'desc' => '日志查询',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710682956815',
        'call' => AdOceanSdk\Tools\Api\ToolsLogSearchGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsLogSearchGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsLogSearchGetResponse::class,
    ],
    /**
    * @desc 创建字节小程序
    * @doc  https://open.oceanengine.com/labels/7/docs/1780613896121344
    **/
    'openToolsMicroAppCreatePostApi' => [
        'desc' => '创建字节小程序',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1780613896121344',
        'call' => AdOceanSdk\Tools\Api\ToolsMicroAppCreatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsMicroAppCreatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsMicroAppCreatePostResponse::class,
    ],
    /**
    * @desc 获取字节小程序
    * @doc  https://open.oceanengine.com/labels/7/docs/1778249831680135
    **/
    'openToolsMicroAppListGetApi' => [
        'desc' => '获取字节小程序',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1778249831680135',
        'call' => AdOceanSdk\Tools\Api\ToolsMicroAppListGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsMicroAppListGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsMicroAppListGetResponse::class,
    ],
    /**
    * @desc 更新字节小程序
    * @doc  https://open.oceanengine.com/labels/7/docs/1780614097935372
    **/
    'openToolsMicroAppUpdatePostApi' => [
        'desc' => '更新字节小程序',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1780614097935372',
        'call' => AdOceanSdk\Tools\Api\ToolsMicroAppUpdatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsMicroAppUpdatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsMicroAppUpdatePostResponse::class,
    ],
    /**
    * @desc 通过优化目标获取橙子落地页站点信息
    * @doc  https://open.oceanengine.com/labels/7/docs/1755162848410635
    **/
    'openToolsOrangeSiteGetApi' => [
        'desc' => '通过优化目标获取橙子落地页站点信息',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1755162848410635',
        'call' => AdOceanSdk\Tools\Api\ToolsOrangeSiteGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsOrangeSiteGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsOrangeSiteGetResponse::class,
    ],
    /**
    * @desc 素材前置预审结果获取
    * @doc  https://open.oceanengine.com/labels/7/docs/1722273278471172
    **/
    'openToolsPreAuditGetApi' => [
        'desc' => '素材前置预审结果获取',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1722273278471172',
        'call' => AdOceanSdk\Tools\Api\ToolsPreAuditGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsPreAuditGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsPreAuditGetResponse::class,
    ],
    /**
    * @desc 素材前置预审送审
    * @doc  https://open.oceanengine.com/labels/7/docs/1722273263150083
    **/
    'openToolsPreAuditSendPostApi' => [
        'desc' => '素材前置预审送审',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1722273263150083',
        'call' => AdOceanSdk\Tools\Api\ToolsPreAuditSendPostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsPreAuditSendPostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsPreAuditSendPostResponse::class,
    ],
    /**
    * @desc 采纳广告诊断建议
    * @doc  https://open.oceanengine.com/labels/7/docs/1754716131916803
    **/
    'openToolsPromotionDiagnosisSuggestionAcceptPostApi' => [
        'desc' => '采纳广告诊断建议',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1754716131916803',
        'call' => AdOceanSdk\Tools\Api\ToolsPromotionDiagnosisSuggestionAcceptPostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsPromotionDiagnosisSuggestionAcceptPostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsPromotionDiagnosisSuggestionAcceptPostResponse::class,
    ],
    /**
    * @desc 获取广告诊断建议
    * @doc  https://open.oceanengine.com/labels/7/docs/1754715780584459
    **/
    'openToolsPromotionDiagnosisSuggestionGetApi' => [
        'desc' => '获取广告诊断建议',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1754715780584459',
        'call' => AdOceanSdk\Tools\Api\ToolsPromotionDiagnosisSuggestionGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsPromotionDiagnosisSuggestionGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsPromotionDiagnosisSuggestionGetResponse::class,
    ],
    /**
    * @desc 开启/更新一键起量
    * @doc  https://open.oceanengine.com/labels/7/docs/1761603589597259
    **/
    'openToolsPromotionRaiseSetPostApi' => [
        'desc' => '开启/更新一键起量',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1761603589597259',
        'call' => AdOceanSdk\Tools\Api\ToolsPromotionRaiseSetPostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsPromotionRaiseSetPostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsPromotionRaiseSetPostResponse::class,
    ],
    /**
    * @desc 获取广告起量状态
    * @doc  https://open.oceanengine.com/labels/7/docs/1765406483367948
    **/
    'openToolsPromotionRaiseStatusCurrentIdsGetApi' => [
        'desc' => '获取广告起量状态',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1765406483367948',
        'call' => AdOceanSdk\Tools\Api\ToolsPromotionRaiseStatusCurrentIdsGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsPromotionRaiseStatusCurrentIdsGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsPromotionRaiseStatusCurrentIdsGetResponse::class,
    ],
    /**
    * @desc 获取一键起量方案列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1761603513577476
    **/
    'openToolsPromotionRaiseStatusGetApi' => [
        'desc' => '获取一键起量方案列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1761603513577476',
        'call' => AdOceanSdk\Tools\Api\ToolsPromotionRaiseStatusGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsPromotionRaiseStatusGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsPromotionRaiseStatusGetResponse::class,
    ],
    /**
    * @desc 关停正在起量的广告
    * @doc  https://open.oceanengine.com/labels/7/docs/1761603666011139
    **/
    'openToolsPromotionRaiseStopPostApi' => [
        'desc' => '关停正在起量的广告',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1761603666011139',
        'call' => AdOceanSdk\Tools\Api\ToolsPromotionRaiseStopPostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsPromotionRaiseStopPostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsPromotionRaiseStopPostResponse::class,
    ],
    /**
    * @desc 获取起量版本信息
    * @doc  https://open.oceanengine.com/labels/7/docs/1761603462670403
    **/
    'openToolsPromotionRaiseVersionGetApi' => [
        'desc' => '获取起量版本信息',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1761603462670403',
        'call' => AdOceanSdk\Tools\Api\ToolsPromotionRaiseVersionGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsPromotionRaiseVersionGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsPromotionRaiseVersionGetResponse::class,
    ],
    /**
    * @desc 查询在投计划配额
    * @doc  https://open.oceanengine.com/labels/7/docs/1731070251873293
    **/
    'openToolsQuotaGetApi' => [
        'desc' => '查询在投计划配额',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1731070251873293',
        'call' => AdOceanSdk\Tools\Api\ToolsQuotaGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsQuotaGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsQuotaGetResponse::class,
    ],
    /**
    * @desc 获取地域列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710678458380
    **/
    'openToolsRegionGetApi' => [
        'desc' => '获取地域列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710678458380',
        'call' => AdOceanSdk\Tools\Api\ToolsRegionGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsRegionGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsRegionGetResponse::class,
    ],
    /**
    * @desc 获取快投推荐出价系数
    * @doc  https://open.oceanengine.com/labels/7/docs/1740289237468175
    **/
    'openToolsSearchBidRatioGetApi' => [
        'desc' => '获取快投推荐出价系数',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1740289237468175',
        'call' => AdOceanSdk\Tools\Api\ToolsSearchBidRatioGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsSearchBidRatioGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsSearchBidRatioGetResponse::class,
    ],
    /**
    * @desc 建站工具-建站复制
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710623908864
    **/
    'openToolsSiteCopyPostApi' => [
        'desc' => '建站工具-建站复制',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710623908864',
        'call' => AdOceanSdk\Tools\Api\ToolsSiteCopyPostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsSiteCopyPostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsSiteCopyPostResponse::class,
    ],
    /**
    * @desc 创建橙子建站站点
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710617712640
    **/
    'openToolsSiteCreatePostApi' => [
        'desc' => '创建橙子建站站点',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710617712640',
        'call' => AdOceanSdk\Tools\Api\ToolsSiteCreatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsSiteCreatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsSiteCreatePostResponse::class,
    ],
    /**
    * @desc 获取橙子建站站点列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710620579852
    **/
    'openToolsSiteGetApi' => [
        'desc' => '获取橙子建站站点列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710620579852',
        'call' => AdOceanSdk\Tools\Api\ToolsSiteGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsSiteGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsSiteGetResponse::class,
    ],
    /**
    * @desc 建站工具-建站转赠
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710623352844
    **/
    'openToolsSiteHandselPostApi' => [
        'desc' => '建站工具-建站转赠',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710623352844',
        'call' => AdOceanSdk\Tools\Api\ToolsSiteHandselPostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsSiteHandselPostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsSiteHandselPostResponse::class,
    ],
    /**
    * @desc 获取橙子建站站点预览地址
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710619437056
    **/
    'openToolsSitePreviewGetApi' => [
        'desc' => '获取橙子建站站点预览地址',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710619437056',
        'call' => AdOceanSdk\Tools\Api\ToolsSitePreviewGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsSitePreviewGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsSitePreviewGetResponse::class,
    ],
    /**
    * @desc 获取橙子建站站点详细信息
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710620022799
    **/
    'openToolsSiteReadGetApi' => [
        'desc' => '获取橙子建站站点详细信息',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710620022799',
        'call' => AdOceanSdk\Tools\Api\ToolsSiteReadGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsSiteReadGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsSiteReadGetResponse::class,
    ],
    /**
    * @desc 修改橙子建站站点
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710618300431
    **/
    'openToolsSiteUpdatePostApi' => [
        'desc' => '修改橙子建站站点',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710618300431',
        'call' => AdOceanSdk\Tools\Api\ToolsSiteUpdatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsSiteUpdatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsSiteUpdatePostResponse::class,
    ],
    /**
    * @desc 更改橙子建站站点状态
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710618884096
    **/
    'openToolsSiteUpdateStatusPostApi' => [
        'desc' => '更改橙子建站站点状态',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710618884096',
        'call' => AdOceanSdk\Tools\Api\ToolsSiteUpdateStatusPostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsSiteUpdateStatusPostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsSiteUpdateStatusPostResponse::class,
    ],
    /**
    * @desc 获取广告建议起量预算
    * @doc  https://open.oceanengine.com/labels/7/docs/1761603631358979
    **/
    'openToolsSuggestBudgetGetApi' => [
        'desc' => '获取广告建议起量预算',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1761603631358979',
        'call' => AdOceanSdk\Tools\Api\ToolsSuggestBudgetGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsSuggestBudgetGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsSuggestBudgetGetResponse::class,
    ],
    /**
    * @desc 获取视频智能封面
    * @doc  https://open.oceanengine.com/labels/7/docs/1696710602404864
    **/
    'openToolsVideoCoverSuggestGetApi' => [
        'desc' => '获取视频智能封面',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1696710602404864',
        'call' => AdOceanSdk\Tools\Api\ToolsVideoCoverSuggestGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsVideoCoverSuggestGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsVideoCoverSuggestGetResponse::class,
    ],
    /**
    * @desc 创建微信小程序
    * @doc  https://open.oceanengine.com/labels/7/docs/1771744149686286
    **/
    'openToolsWechatAppletCreatePostApi' => [
        'desc' => '创建微信小程序',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1771744149686286',
        'call' => AdOceanSdk\Tools\Api\ToolsWechatAppletCreatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsWechatAppletCreatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsWechatAppletCreatePostResponse::class,
    ],
    /**
    * @desc 获取微信小程序列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1771203622020111
    **/
    'openToolsWechatAppletListGetApi' => [
        'desc' => '获取微信小程序列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1771203622020111',
        'call' => AdOceanSdk\Tools\Api\ToolsWechatAppletListGetApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsWechatAppletListGetParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsWechatAppletListGetResponse::class,
    ],
    /**
    * @desc 更新微信小程序
    * @doc  https://open.oceanengine.com/labels/7/docs/1771744756803659
    **/
    'openToolsWechatAppletUpdatePostApi' => [
        'desc' => '更新微信小程序',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1771744756803659',
        'call' => AdOceanSdk\Tools\Api\ToolsWechatAppletUpdatePostApi::class,
        'params' => AdOceanSdk\Tools\Params\ToolsWechatAppletUpdatePostParams::class,
        'response' => AdOceanSdk\Tools\Response\ToolsWechatAppletUpdatePostResponse::class,
    ],
    /**
    * @desc 获取全域创编可用抖音号
    * @doc  https://open.oceanengine.com/labels/7/docs/1854930373174281
    **/
    'openUniProjectAwemeAuthorizedGetApi' => [
        'desc' => '获取全域创编可用抖音号',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1854930373174281',
        'call' => AdOceanSdk\UNI\Api\UniProjectAwemeAuthorizedGetApi::class,
        'params' => AdOceanSdk\UNI\Params\UniProjectAwemeAuthorizedGetParams::class,
        'response' => AdOceanSdk\UNI\Response\UniProjectAwemeAuthorizedGetResponse::class,
    ],
    /**
    * @desc 新建全域投放项目
    * @doc  https://open.oceanengine.com/labels/7/docs/1854206019149016
    **/
    'openUniProjectCreatePostApi' => [
        'desc' => '新建全域投放项目',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1854206019149016',
        'call' => AdOceanSdk\UNI\Api\UniProjectCreatePostApi::class,
        'params' => AdOceanSdk\UNI\Params\UniProjectCreatePostParams::class,
        'response' => AdOceanSdk\UNI\Response\UniProjectCreatePostResponse::class,
    ],
    /**
    * @desc 获取全域投放项目列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1854926110406984
    **/
    'openUniProjectListGetApi' => [
        'desc' => '获取全域投放项目列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1854926110406984',
        'call' => AdOceanSdk\UNI\Api\UniProjectListGetApi::class,
        'params' => AdOceanSdk\UNI\Params\UniProjectListGetParams::class,
        'response' => AdOceanSdk\UNI\Response\UniProjectListGetResponse::class,
    ],
    /**
    * @desc 获取全域投放项目列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1854926110406984
    **/
    'openUniProjectListGetGetApi' => [
        'desc' => '获取全域投放项目列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1854926110406984',
        'call' => AdOceanSdk\UNI\Api\UniProjectListGetGetApi::class,
        'params' => AdOceanSdk\UNI\Params\UniProjectListGetGetParams::class,
        'response' => AdOceanSdk\UNI\Response\UniProjectListGetGetResponse::class,
    ],
    /**
    * @desc 删除投放项目下素材
    * @doc  https://open.oceanengine.com/labels/7/docs/1854929995241483
    **/
    'openUniProjectMaterialDeletePostApi' => [
        'desc' => '删除投放项目下素材',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1854929995241483',
        'call' => AdOceanSdk\UNI\Api\UniProjectMaterialDeletePostApi::class,
        'params' => AdOceanSdk\UNI\Params\UniProjectMaterialDeletePostParams::class,
        'response' => AdOceanSdk\UNI\Response\UniProjectMaterialDeletePostResponse::class,
    ],
    /**
    * @desc 批量更新项目变现模式
    * @doc  https://open.oceanengine.com/labels/7/docs/1858725855069700
    **/
    'openUniProjectMonetizationModePostApi' => [
        'desc' => '批量更新项目变现模式',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1858725855069700',
        'call' => AdOceanSdk\UNI\Api\UniProjectMonetizationModePostApi::class,
        'params' => AdOceanSdk\UNI\Params\UniProjectMonetizationModePostParams::class,
        'response' => AdOceanSdk\UNI\Response\UniProjectMonetizationModePostResponse::class,
    ],
    /**
    * @desc 编辑全域投放项目
    * @doc  https://open.oceanengine.com/labels/7/docs/1854910852321354
    **/
    'openUniProjectUpdatePostApi' => [
        'desc' => '编辑全域投放项目',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1854910852321354',
        'call' => AdOceanSdk\UNI\Api\UniProjectUpdatePostApi::class,
        'params' => AdOceanSdk\UNI\Params\UniProjectUpdatePostParams::class,
        'response' => AdOceanSdk\UNI\Response\UniProjectUpdatePostResponse::class,
    ],
    /**
    * @desc 获取微信小程序列表
    * @doc  https://open.oceanengine.com/labels/7/docs/1771203622020111
    **/
    'openWechatAppletListGetApi' => [
        'desc' => '获取微信小程序列表',
        'doc' => 'https://open.oceanengine.com/labels/7/docs/1771203622020111',
        'call' => AdOceanSdk\Tools\Api\WechatAppletListGetApi::class,
        'params' => AdOceanSdk\Tools\Params\WechatAppletListGetParams::class,
        'response' => AdOceanSdk\Tools\Response\WechatAppletListGetResponse::class,
    ],
];
