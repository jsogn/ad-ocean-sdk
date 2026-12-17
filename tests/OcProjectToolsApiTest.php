<?php

declare(strict_types=1);

use AdOceanSdk\Application;
use AdOceanSdk\Kernel\Interface\OpenApiInterface;
use AdOceanSdk\OcProject\Api\ProjectStdProjectToolsGetApi;
use AdOceanSdk\OcProject\Api\ProjectToolsCompensateHistoryListGetApi;
use AdOceanSdk\OcProject\Api\ProjectToolsCostProtectStatusGetApi;
use AdOceanSdk\OcProject\Api\ProjectToolsMaterialRaiseCreatePostApi;
use AdOceanSdk\OcProject\Api\ProjectToolsMaterialRaiseDeletePostApi;
use AdOceanSdk\OcProject\Api\ProjectToolsMaterialRaiseGetApi;
use AdOceanSdk\OcProject\Api\ProjectToolsMaterialRaiseUpdatePostApi;
use AdOceanSdk\OcProject\Data\ProjectStdProjectToolsGetResponseData;
use AdOceanSdk\OcProject\Data\ProjectStdProjectToolsGetResponseProjectAdjustInfoAudienceAdjustInfoData;
use AdOceanSdk\OcProject\Data\ProjectStdProjectToolsGetResponseProjectAdjustInfoData;
use AdOceanSdk\OcProject\Data\ProjectStdProjectToolsGetResponseProjectAdjustInfoKeywordsAdjustInfoData;
use AdOceanSdk\OcProject\Data\ProjectStdProjectToolsGetResponseProjectAdjustInfoMaterialAdjustInfoData;
use AdOceanSdk\OcProject\Data\ProjectToolsCompensateHistoryListGetResponseCompensateHistoryListData;
use AdOceanSdk\OcProject\Data\ProjectToolsCompensateHistoryListGetResponseData;
use AdOceanSdk\OcProject\Data\ProjectToolsCostProtectStatusGetResponseData;
use AdOceanSdk\OcProject\Data\ProjectToolsCostProtectStatusGetResponseListData;
use AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseCreatePostParamRaiseInfoData;
use AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseCreatePostResponseData;
use AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseCreatePostResponseErrorData;
use AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseCreatePostResponseErrorMaterialErrorMessageListData;
use AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseDeletePostResponseData;
use AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseDeletePostResponseDeleteNumberListData;
use AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseDeletePostResponseErrorListData;
use AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseGetParamFilteringData;
use AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseGetResponseData;
use AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseGetResponseListData;
use AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseGetResponseListRaiseInfoData;
use AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseUpdatePostParamRaiseInfoData;
use AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseUpdatePostResponseData;
use AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseUpdatePostResponseMaterialErrorMessageListData;
use AdOceanSdk\OcProject\Params\ProjectStdProjectToolsGetParams;
use AdOceanSdk\OcProject\Params\ProjectToolsCompensateHistoryListGetParams;
use AdOceanSdk\OcProject\Params\ProjectToolsCostProtectStatusGetParams;
use AdOceanSdk\OcProject\Params\ProjectToolsMaterialRaiseCreatePostParams;
use AdOceanSdk\OcProject\Params\ProjectToolsMaterialRaiseDeletePostParams;
use AdOceanSdk\OcProject\Params\ProjectToolsMaterialRaiseGetParams;
use AdOceanSdk\OcProject\Params\ProjectToolsMaterialRaiseUpdatePostParams;
use AdOceanSdk\OcProject\Response\ProjectStdProjectToolsGetResponse;
use AdOceanSdk\OcProject\Response\ProjectToolsCompensateHistoryListGetResponse;
use AdOceanSdk\OcProject\Response\ProjectToolsCostProtectStatusGetResponse;
use AdOceanSdk\OcProject\Response\ProjectToolsMaterialRaiseCreatePostResponse;
use AdOceanSdk\OcProject\Response\ProjectToolsMaterialRaiseDeletePostResponse;
use AdOceanSdk\OcProject\Response\ProjectToolsMaterialRaiseGetResponse;
use AdOceanSdk\OcProject\Response\ProjectToolsMaterialRaiseUpdatePostResponse;
use AdOceanSdk\OpenApi;
use AdOceanSdk\RequestClient;
use AdOceanSdk\RequestMethodEnum;
use AdOceanSdk\ResponsePageInfoData;
use AdOceanSdk\Tools\Api\ToolsGrayGetApi;
use AdOceanSdk\Tools\Data\ToolsGrayGetResponseData;
use AdOceanSdk\Tools\Data\ToolsGrayGetResponseListData;
use AdOceanSdk\Tools\Params\ToolsGrayGetParams;
use AdOceanSdk\Tools\Response\ToolsGrayGetResponse;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

final class OcProjectToolsApiTest extends TestCase
{
    public function testNewApisAreRegisteredWithExpectedMetadataAndHttpDefinitions(): void
    {
        $apiConfig = include __DIR__ . '/../src/api_config.php';
        $openApiInterface = new ReflectionClass(OpenApiInterface::class);

        foreach ($this->apiCases() as $name => $case) {
            self::assertTrue(method_exists(OpenApi::class, $case['method']), $name);
            self::assertTrue($openApiInterface->hasMethod($case['method']), $name);
            self::assertArrayHasKey($case['method'], $apiConfig, $name);

            $config = $apiConfig[$case['method']];
            self::assertSame($case['desc'], $config['desc'], $name);
            self::assertSame($case['doc'], $config['doc'], $name);
            self::assertSame($case['api'], $config['call'], $name);
            self::assertSame($case['params_class'], $config['params'], $name);
            self::assertSame($case['response_class'], $config['response'], $name);

            $api = $case['api']::make();
            self::assertSame($case['address'], $api->getAddress(), $name);
            self::assertSame(RequestMethodEnum::fromString($case['http_method']), $api->getMethod(), $name);
        }
    }

    public function testNewApisPassParamsAndHydrateResponsesThroughOpenApi(): void
    {
        foreach ($this->apiCases() as $name => $case) {
            $history = [];
            $client = $this->makeClient($history, $case['response_data']);
            $application = Application::init($client);
            $paramsClass = $case['params_class'];
            $params = $paramsClass::from($case['params']);

            $response = $application->apis()->{$case['method']}($params);

            self::assertInstanceOf($case['response_class'], $response, $name);
            self::assertSame(0, $response->getCode(), $name);
            self::assertSame('test-request', $response->getRequestId(), $name);
            self::assertInstanceOf($case['data_class'], $response->getData(), $name);

            self::assertCount(1, $history, $name);
            $request = $history[0]['request'];
            self::assertSame($case['http_method'], $request->getMethod(), $name);
            self::assertSame('api.oceanengine.com', $request->getUri()->getHost(), $name);
            self::assertSame('/' . $case['address'], $request->getUri()->getPath(), $name);

            if ($case['http_method'] === 'GET') {
                parse_str($request->getUri()->getQuery(), $query);
                $this->assertQueryMatchesParams($case['params'], $query, $name);
                continue;
            }

            self::assertSame('application/json', $request->getHeaderLine('Content-Type'), $name);
            self::assertSame(
                $case['params'],
                json_decode((string) $request->getBody(), true, 512, JSON_THROW_ON_ERROR),
                $name
            );
        }
    }

    public function testNestedRequestParamsHydrateIntoDedicatedDataClasses(): void
    {
        $cases = $this->apiCases();

        $createParams = ProjectToolsMaterialRaiseCreatePostParams::from($cases['create']['params']);
        self::assertInstanceOf(ProjectToolsMaterialRaiseCreatePostParamRaiseInfoData::class, $createParams->raise_info);
        self::assertSame('raise-demo', $createParams->raise_info->schedule_name);
        self::assertSame(500.5, $createParams->raise_info->raise_budget);
        self::assertSame('6.5', $createParams->raise_info->adjust_duration);

        $getParams = ProjectToolsMaterialRaiseGetParams::from($cases['get']['params']);
        self::assertInstanceOf(ProjectToolsMaterialRaiseGetParamFilteringData::class, $getParams->filtering);
        self::assertSame(20002, $getParams->filtering->project_id);
        self::assertSame('春季计划', $getParams->filtering->name);
        self::assertSame('ADJUSTING', $getParams->filtering->material_adjust_status_first);
        self::assertSame('40001', $getParams->filtering->schedule_id);

        $updateParams = ProjectToolsMaterialRaiseUpdatePostParams::from($cases['update']['params']);
        self::assertInstanceOf(ProjectToolsMaterialRaiseUpdatePostParamRaiseInfoData::class, $updateParams->raise_info);
        self::assertSame([30001, 30002, 30003], $updateParams->raise_info->material_ids);
        self::assertSame(880.25, $updateParams->raise_info->raise_budget);
        self::assertSame('raise-demo-updated', $updateParams->raise_info->schedule_name);

        $deleteParams = ProjectToolsMaterialRaiseDeletePostParams::from($cases['delete']['params']);
        self::assertSame([40001, 40002], $deleteParams->schedule_ids);

        $toolsParams = ProjectStdProjectToolsGetParams::from($cases['std_project_tools']['params']);
        self::assertSame([20002, 20003], $toolsParams->project_ids);

        $costProtectParams = ProjectToolsCostProtectStatusGetParams::from($cases['cost_protect_status']['params']);
        self::assertSame([40001], $costProtectParams->schedule_ids);

        $grayParams = ToolsGrayGetParams::from($cases['gray']['params']);
        self::assertSame(['material_activation_nobid'], $grayParams->gray_keys);
        self::assertSame('OLD_VERSION', $grayParams->version);
        self::assertSame(50001, $grayParams->bp_id);

        $historyParams = ProjectToolsCompensateHistoryListGetParams::from($cases['compensate_history']['params']);
        self::assertSame(20002, $historyParams->project_id);
        self::assertSame(40001, $historyParams->schedule_id);
    }

    public function testCompensateHistoryOptionalFiltersCanBeOmitted(): void
    {
        $history = [];
        $client = $this->makeClient($history, ['compensate_history_list' => []]);
        $application = Application::init($client);
        $params = ProjectToolsCompensateHistoryListGetParams::from([
            'advertiser_id' => 10001,
        ]);

        $response = $application->apis()->openProjectToolsCompensateHistoryListGetApi($params);

        self::assertInstanceOf(ProjectToolsCompensateHistoryListGetResponse::class, $response);
        self::assertSame([], $response->getData()->compensate_history_list);
        self::assertCount(1, $history);
        self::assertSame('advertiser_id=10001', $history[0]['request']->getUri()->getQuery());
    }

    public function testDocumentedResponseStructuresHydrateIntoNestedDataClasses(): void
    {
        $cases = $this->apiCases();

        $createResponse = ProjectToolsMaterialRaiseCreatePostResponse::from(
            $this->responsePayload($cases['create']['response_data'])
        );
        $createData = $createResponse->getData();
        self::assertInstanceOf(ProjectToolsMaterialRaiseCreatePostResponseData::class, $createData);
        self::assertSame(40001, $createData->schedule_id);
        self::assertInstanceOf(ProjectToolsMaterialRaiseCreatePostResponseErrorData::class, $createData->error);
        self::assertSame('部分素材失败', $createData->error->error_message);
        self::assertInstanceOf(
            ProjectToolsMaterialRaiseCreatePostResponseErrorMaterialErrorMessageListData::class,
            $createData->error->material_error_message_list[0]
        );
        self::assertSame(30001, $createData->error->material_error_message_list[0]->error_material_id);
        self::assertSame('素材不可用', $createData->error->material_error_message_list[0]->material_error_message);

        $getResponse = ProjectToolsMaterialRaiseGetResponse::from(
            $this->responsePayload($cases['get']['response_data'])
        );
        $getData = $getResponse->getData();
        self::assertInstanceOf(ProjectToolsMaterialRaiseGetResponseData::class, $getData);
        self::assertInstanceOf(ProjectToolsMaterialRaiseGetResponseListData::class, $getData->list[0]);
        self::assertInstanceOf(ProjectToolsMaterialRaiseGetResponseListRaiseInfoData::class, $getData->list[0]->raise_info);
        self::assertSame(500.5, $getData->list[0]->raise_info->raise_budget);
        self::assertSame('EXPLORE_VOLUME', $getData->list[0]->raise_info->adjust_mode);
        self::assertInstanceOf(ResponsePageInfoData::class, $getData->page_info);
        self::assertSame(45, $getData->page_info->total_number);

        $deleteResponse = ProjectToolsMaterialRaiseDeletePostResponse::from(
            $this->responsePayload($cases['delete']['response_data'])
        );
        $deleteData = $deleteResponse->getData();
        self::assertInstanceOf(ProjectToolsMaterialRaiseDeletePostResponseData::class, $deleteData);
        self::assertInstanceOf(ProjectToolsMaterialRaiseDeletePostResponseErrorListData::class, $deleteData->error_list[0]);
        self::assertSame('任务已结束', $deleteData->error_list[0]->error_message);
        self::assertInstanceOf(
            ProjectToolsMaterialRaiseDeletePostResponseDeleteNumberListData::class,
            $deleteData->delete_number_list[0]
        );
        self::assertSame(2, $deleteData->delete_number_list[0]->delete_number);

        $updateResponse = ProjectToolsMaterialRaiseUpdatePostResponse::from(
            $this->responsePayload($cases['update']['response_data'])
        );
        $updateData = $updateResponse->getData();
        self::assertInstanceOf(ProjectToolsMaterialRaiseUpdatePostResponseData::class, $updateData);
        self::assertInstanceOf(
            ProjectToolsMaterialRaiseUpdatePostResponseMaterialErrorMessageListData::class,
            $updateData->material_error_message_list[0]
        );
        self::assertSame(30003, $updateData->material_error_message_list[0]->error_material_id);

        $toolsResponse = ProjectStdProjectToolsGetResponse::from(
            $this->responsePayload($cases['std_project_tools']['response_data'])
        );
        $toolsData = $toolsResponse->getData();
        self::assertInstanceOf(ProjectStdProjectToolsGetResponseData::class, $toolsData);
        self::assertInstanceOf(ProjectStdProjectToolsGetResponseProjectAdjustInfoData::class, $toolsData->project_adjust_info[0]);
        $projectAdjustInfo = $toolsData->project_adjust_info[0];
        self::assertInstanceOf(
            ProjectStdProjectToolsGetResponseProjectAdjustInfoAudienceAdjustInfoData::class,
            $projectAdjustInfo->audience_adjust_info
        );
        self::assertTrue($projectAdjustInfo->audience_adjust_info->if_audience);
        self::assertSame(1, $projectAdjustInfo->audience_adjust_info->quota);
        self::assertInstanceOf(
            ProjectStdProjectToolsGetResponseProjectAdjustInfoKeywordsAdjustInfoData::class,
            $projectAdjustInfo->keywords_adjust_info
        );
        self::assertFalse($projectAdjustInfo->keywords_adjust_info->if_keywords);
        self::assertInstanceOf(
            ProjectStdProjectToolsGetResponseProjectAdjustInfoMaterialAdjustInfoData::class,
            $projectAdjustInfo->material_adjust_info[0]
        );
        self::assertSame('LIVE_MATERIALS', $projectAdjustInfo->material_adjust_info[0]->material_adjust_type);
        self::assertTrue($projectAdjustInfo->material_adjust_info[0]->if_material);
        self::assertSame(2, $projectAdjustInfo->material_adjust_info[0]->quota);

        $costProtectResponse = ProjectToolsCostProtectStatusGetResponse::from(
            $this->responsePayload($cases['cost_protect_status']['response_data'])
        );
        $costProtectData = $costProtectResponse->getData();
        self::assertInstanceOf(ProjectToolsCostProtectStatusGetResponseData::class, $costProtectData);
        self::assertInstanceOf(ProjectToolsCostProtectStatusGetResponseListData::class, $costProtectData->list[0]);
        self::assertSame('IN_EFFECT', $costProtectData->list[0]->compensate_status);
        self::assertSame(12.34, $costProtectData->list[0]->compensate_amount);

        $grayResponse = ToolsGrayGetResponse::from(
            $this->responsePayload($cases['gray']['response_data'])
        );
        $grayData = $grayResponse->getData();
        self::assertInstanceOf(ToolsGrayGetResponseData::class, $grayData);
        self::assertInstanceOf(ToolsGrayGetResponseListData::class, $grayData->list[0]);
        self::assertSame('material_activation_nobid', $grayData->list[0]->gray_key);
        self::assertSame(1, $grayData->list[0]->in_whitelist);

        $historyResponse = ProjectToolsCompensateHistoryListGetResponse::from(
            $this->responsePayload($cases['compensate_history']['response_data'])
        );
        $historyData = $historyResponse->getData();
        self::assertInstanceOf(ProjectToolsCompensateHistoryListGetResponseData::class, $historyData);
        self::assertInstanceOf(
            ProjectToolsCompensateHistoryListGetResponseCompensateHistoryListData::class,
            $historyData->compensate_history_list[0]
        );
        self::assertSame('2026-12-16', $historyData->compensate_history_list[0]->date);
        self::assertSame(20.0, $historyData->compensate_history_list[0]->compensate_amount);
    }

    private function apiCases(): array
    {
        return [
            'create' => [
                'method' => 'openProjectToolsMaterialRaiseCreatePostApi',
                'desc' => '创建素材起量调控任务',
                'doc' => 'https://open.oceanengine.com/labels/7/docs/1872041259727386',
                'api' => ProjectToolsMaterialRaiseCreatePostApi::class,
                'params_class' => ProjectToolsMaterialRaiseCreatePostParams::class,
                'response_class' => ProjectToolsMaterialRaiseCreatePostResponse::class,
                'data_class' => ProjectToolsMaterialRaiseCreatePostResponseData::class,
                'http_method' => 'POST',
                'address' => 'open_api/v3.0/oc_project/tools_material_raise/create/',
                'params' => [
                    'advertiser_id' => 10001,
                    'project_id' => 20002,
                    'materials_type' => 'SPECIFY_MATERIALS',
                    'material_ids' => [30001, 30002],
                    'raise_info' => [
                        'schedule_name' => 'raise-demo',
                        'adjust_material_switch' => 'ON',
                        'raise_budget' => 500.5,
                        'adjust_duration' => '6.5',
                    ],
                ],
                'response_data' => [
                    'schedule_id' => 40001,
                    'error' => [
                        'material_error_message_list' => [
                            [
                                'error_material_id' => 30001,
                                'material_error_message' => '素材不可用',
                            ],
                        ],
                        'error_message' => '部分素材失败',
                    ],
                ],
            ],
            'get' => [
                'method' => 'openProjectToolsMaterialRaiseGetApi',
                'desc' => '获取素材起量调控任务列表',
                'doc' => 'https://open.oceanengine.com/labels/7/docs/1872033559772938',
                'api' => ProjectToolsMaterialRaiseGetApi::class,
                'params_class' => ProjectToolsMaterialRaiseGetParams::class,
                'response_class' => ProjectToolsMaterialRaiseGetResponse::class,
                'data_class' => ProjectToolsMaterialRaiseGetResponseData::class,
                'http_method' => 'GET',
                'address' => 'open_api/v3.0/oc_project/tools_material_raise/get/',
                'params' => [
                    'advertiser_id' => 10001,
                    'filtering' => [
                        'project_id' => 20002,
                        'name' => '春季计划',
                        'material_adjust_status_first' => 'ADJUSTING',
                        'material_adjust_status_second' => 'MATERIAL_ADJUST_AUDITING',
                        'schedule_id' => '40001',
                    ],
                    'page' => 2,
                    'page_size' => 20,
                ],
                'response_data' => [
                    'list' => [
                        [
                            'project_id' => 20002,
                            'schedule_id' => 40001,
                            'materials_type' => 'SPECIFY_MATERIALS',
                            'material_ids' => [30001, 30002],
                            'material_adjust_status_first' => 'ADJUSTING',
                            'material_adjust_status_second' => ['MATERIAL_ADJUST_AUDITING'],
                            'raise_info' => [
                                'adjust_duration' => '6.5',
                                'raise_budget' => 500.5,
                                'adjust_material_switch' => 'ON',
                                'start_time' => '2026-12-17 10:00:00',
                                'plan_end_time' => '2026-12-17 16:30:00',
                                'real_end_time' => '',
                                'schedule_name' => 'raise-demo',
                                'adjust_mode' => 'EXPLORE_VOLUME',
                            ],
                        ],
                    ],
                    'page_info' => [
                        'page' => 2,
                        'page_size' => 20,
                        'total_page' => 3,
                        'total_number' => 45,
                    ],
                ],
            ],
            'delete' => [
                'method' => 'openProjectToolsMaterialRaiseDeletePostApi',
                'desc' => '删除素材起量调控任务',
                'doc' => 'https://open.oceanengine.com/labels/7/docs/1872038932102156',
                'api' => ProjectToolsMaterialRaiseDeletePostApi::class,
                'params_class' => ProjectToolsMaterialRaiseDeletePostParams::class,
                'response_class' => ProjectToolsMaterialRaiseDeletePostResponse::class,
                'data_class' => ProjectToolsMaterialRaiseDeletePostResponseData::class,
                'http_method' => 'POST',
                'address' => 'open_api/v3.0/oc_project/tools_material_raise/delete/',
                'params' => [
                    'advertiser_id' => 10001,
                    'schedule_ids' => [40001, 40002],
                ],
                'response_data' => [
                    'error_list' => [
                        [
                            'schedule_id' => 40002,
                            'error_message' => '任务已结束',
                        ],
                    ],
                    'delete_number_list' => [
                        [
                            'project_id' => 20002,
                            'delete_number' => 2,
                        ],
                    ],
                ],
            ],
            'update' => [
                'method' => 'openProjectToolsMaterialRaiseUpdatePostApi',
                'desc' => '编辑素材起量调控任务NEW',
                'doc' => 'https://open.oceanengine.com/labels/7/docs/1883614245400586',
                'api' => ProjectToolsMaterialRaiseUpdatePostApi::class,
                'params_class' => ProjectToolsMaterialRaiseUpdatePostParams::class,
                'response_class' => ProjectToolsMaterialRaiseUpdatePostResponse::class,
                'data_class' => ProjectToolsMaterialRaiseUpdatePostResponseData::class,
                'http_method' => 'POST',
                'address' => 'open_api/v3.0/oc_project/tools_material_raise/update/',
                'params' => [
                    'advertiser_id' => 10001,
                    'schedule_id' => 40001,
                    'raise_info' => [
                        'material_ids' => [30001, 30002, 30003],
                        'raise_budget' => 880.25,
                        'adjust_duration' => '8.0',
                        'schedule_name' => 'raise-demo-updated',
                    ],
                ],
                'response_data' => [
                    'schedule_id' => 40001,
                    'material_error_message_list' => [
                        [
                            'error_material_id' => 30003,
                            'material_error_message' => '素材审核中',
                        ],
                    ],
                ],
            ],
            'std_project_tools' => [
                'method' => 'openProjectStdProjectToolsGetApi',
                'desc' => '获取项目下剩余可建调控任务数量',
                'doc' => 'https://open.oceanengine.com/labels/7/docs/1872130175108228',
                'api' => ProjectStdProjectToolsGetApi::class,
                'params_class' => ProjectStdProjectToolsGetParams::class,
                'response_class' => ProjectStdProjectToolsGetResponse::class,
                'data_class' => ProjectStdProjectToolsGetResponseData::class,
                'http_method' => 'GET',
                'address' => 'open_api/v3.0/oc_project/std_project/tools/get/',
                'params' => [
                    'advertiser_id' => 10001,
                    'project_ids' => [20002, 20003],
                ],
                'response_data' => [
                    'project_adjust_info' => [
                        [
                            'project_id' => 20002,
                            'audience_adjust_info' => [
                                'if_audience' => true,
                                'quota' => 1,
                            ],
                            'keywords_adjust_info' => [
                                'if_keywords' => false,
                                'quota' => 0,
                            ],
                            'material_adjust_info' => [
                                [
                                    'material_adjust_type' => 'LIVE_MATERIALS',
                                    'if_material' => true,
                                    'false_reason' => '',
                                    'quota' => 2,
                                    'adjust_mode' => 'EXPLORE_VOLUME',
                                ],
                                [
                                    'material_adjust_type' => 'SPECIFY_MATERIALS',
                                    'if_material' => false,
                                    'false_reason' => '不支持短剧项目',
                                    'quota' => 0,
                                    'adjust_mode' => 'RAISE_INTENSITY',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'cost_protect_status' => [
                'method' => 'openProjectToolsCostProtectStatusGetApi',
                'desc' => '获取任务成本保障状态',
                'doc' => 'https://open.oceanengine.com/labels/7/docs/1872133236794380',
                'api' => ProjectToolsCostProtectStatusGetApi::class,
                'params_class' => ProjectToolsCostProtectStatusGetParams::class,
                'response_class' => ProjectToolsCostProtectStatusGetResponse::class,
                'data_class' => ProjectToolsCostProtectStatusGetResponseData::class,
                'http_method' => 'GET',
                'address' => 'open_api/v3.0/oc_project/tools/cost_protect_status/get/',
                'params' => [
                    'advertiser_id' => 10001,
                    'schedule_ids' => [40001],
                ],
                'response_data' => [
                    'list' => [
                        [
                            'schedule_id' => 40001,
                            'compensate_status' => 'IN_EFFECT',
                            'compensate_invalid_reasons' => [],
                            'compensate_end_reasons' => ['CONVERT_UNDER_THRESHOLD'],
                            'compensate_amount' => 12.34,
                        ],
                    ],
                ],
            ],
            'gray' => [
                'method' => 'openToolsGrayGetApi',
                'desc' => '查询白名单能力',
                'doc' => 'https://open.oceanengine.com/labels/7/docs/1763407285579840',
                'api' => ToolsGrayGetApi::class,
                'params_class' => ToolsGrayGetParams::class,
                'response_class' => ToolsGrayGetResponse::class,
                'data_class' => ToolsGrayGetResponseData::class,
                'http_method' => 'GET',
                'address' => 'open_api/v3.0/tools/gray/get/',
                'params' => [
                    'advertiser_id' => 10001,
                    'gray_keys' => ['material_activation_nobid'],
                    'version' => 'OLD_VERSION',
                    'bp_id' => 50001,
                ],
                'response_data' => [
                    'list' => [
                        [
                            'gray_key' => 'material_activation_nobid',
                            'in_whitelist' => 1,
                        ],
                    ],
                ],
            ],
            'compensate_history' => [
                'method' => 'openProjectToolsCompensateHistoryListGetApi',
                'desc' => '获取项目/调控任务保障历史列表',
                'doc' => 'https://open.oceanengine.com/labels/7/docs/1872131888860160',
                'api' => ProjectToolsCompensateHistoryListGetApi::class,
                'params_class' => ProjectToolsCompensateHistoryListGetParams::class,
                'response_class' => ProjectToolsCompensateHistoryListGetResponse::class,
                'data_class' => ProjectToolsCompensateHistoryListGetResponseData::class,
                'http_method' => 'GET',
                'address' => 'open_api/v3.0/oc_project/tools/compensate_history_list/get/',
                'params' => [
                    'advertiser_id' => 10001,
                    'project_id' => 20002,
                    'schedule_id' => 40001,
                ],
                'response_data' => [
                    'compensate_history_list' => [
                        [
                            'date' => '2026-12-16',
                            'compensate_status' => 'PAID',
                            'compensate_invalid_reasons' => [],
                            'compensate_end_reasons' => ['CONVERT_UNDER_THRESHOLD'],
                            'compensate_amount' => 20.0,
                            'compensate_url' => 'https://example.com/compensate',
                        ],
                    ],
                ],
            ],
        ];
    }

    private function makeClient(array &$history, array $responseData): RequestClient
    {
        $mockHandler = new MockHandler([
            new Response(
                200,
                [],
                json_encode([
                    'code' => 0,
                    'message' => 'ok',
                    'request_id' => 'test-request',
                    'data' => $responseData,
                ], JSON_THROW_ON_ERROR)
            ),
        ]);
        $handlerStack = HandlerStack::create($mockHandler);
        $handlerStack->push(Middleware::history($history));

        return RequestClient::make()->setHttpClient(new Client([
            'base_uri' => 'https://api.oceanengine.com/',
            'handler' => $handlerStack,
        ]));
    }

    private function assertQueryMatchesParams(array $expectedParams, array $actualQuery, string $message): void
    {
        self::assertSame(array_keys($expectedParams), array_keys($actualQuery), $message);

        foreach ($expectedParams as $key => $expectedValue) {
            if (is_array($expectedValue)) {
                self::assertIsString($actualQuery[$key], $message . " query {$key}");
                self::assertSame(
                    $expectedValue,
                    json_decode($actualQuery[$key], true, 512, JSON_THROW_ON_ERROR),
                    $message . " query {$key}"
                );
                continue;
            }

            self::assertSame((string) $expectedValue, $actualQuery[$key], $message . " query {$key}");
        }
    }

    private function responsePayload(array $data): array
    {
        return [
            'code' => 0,
            'message' => 'ok',
            'request_id' => 'hydrate-request',
            'data' => $data,
        ];
    }
}
