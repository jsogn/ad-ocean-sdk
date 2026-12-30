<?php

declare(strict_types=1);

use AdOceanSdk\Application;
use AdOceanSdk\EBP\Api\EbpAccountCreatePostApi;
use AdOceanSdk\EBP\Api\EbpAdvBindGroupGetGetApi;
use AdOceanSdk\EBP\Api\EbpAdvertiserAllListGetApi;
use AdOceanSdk\EBP\Api\EbpGroupBindAccountCreatePostApi;
use AdOceanSdk\EBP\Api\EbpGroupBindAccountDeletePostApi;
use AdOceanSdk\EBP\Api\EbpGroupBindAccountUpdatePostApi;
use AdOceanSdk\EBP\Api\EbpRolePermissionGetGetApi;
use AdOceanSdk\EBP\Api\EbpSubGroupCreatePostApi;
use AdOceanSdk\EBP\Api\EbpTaskInfoGetGetApi;
use AdOceanSdk\EBP\Data\EbpAccountCreatePostParamOwnerUserData;
use AdOceanSdk\EBP\Data\EbpAccountCreatePostResponseData;
use AdOceanSdk\EBP\Data\EbpAccountCreatePostResponseResultsData;
use AdOceanSdk\EBP\Data\EbpAdvBindGroupGetGetResponseData;
use AdOceanSdk\EBP\Data\EbpAdvBindGroupGetGetResponseGroupInfosData;
use AdOceanSdk\EBP\Data\EbpAdvertiserAllListGetResponseAccountsData;
use AdOceanSdk\EBP\Data\EbpAdvertiserAllListGetResponseData;
use AdOceanSdk\EBP\Data\EbpGroupBindAccountCreatePostParamAccountsData;
use AdOceanSdk\EBP\Data\EbpGroupBindAccountCreatePostParamBindModelData;
use AdOceanSdk\EBP\Data\EbpGroupBindAccountCreatePostResponseData;
use AdOceanSdk\EBP\Data\EbpGroupBindAccountCreatePostResponseFailedAccountsData;
use AdOceanSdk\EBP\Data\EbpGroupBindAccountDeletePostParamAccountsData;
use AdOceanSdk\EBP\Data\EbpGroupBindAccountDeletePostParamAccountsGroupQueriesData;
use AdOceanSdk\EBP\Data\EbpGroupBindAccountDeletePostResponseData;
use AdOceanSdk\EBP\Data\EbpGroupBindAccountDeletePostResponseFailedAccountsData;
use AdOceanSdk\EBP\Data\EbpGroupBindAccountUpdatePostParamAccountsData;
use AdOceanSdk\EBP\Data\EbpGroupBindAccountUpdatePostParamAccountsGroupQueriesData;
use AdOceanSdk\EBP\Data\EbpGroupBindAccountUpdatePostResponseData;
use AdOceanSdk\EBP\Data\EbpGroupBindAccountUpdatePostResponseFailedAccountsData;
use AdOceanSdk\EBP\Data\EbpRolePermissionGetGetResponseData;
use AdOceanSdk\EBP\Data\EbpRolePermissionGetGetResponsePermissionScopeData;
use AdOceanSdk\EBP\Data\EbpRolePermissionGetGetResponsePermissionScopePermissionData;
use AdOceanSdk\EBP\Data\EbpSubGroupCreatePostResponseData;
use AdOceanSdk\EBP\Data\EbpTaskInfoGetGetParamFilterData;
use AdOceanSdk\EBP\Data\EbpTaskInfoGetGetResponseAccountRowsData;
use AdOceanSdk\EBP\Data\EbpTaskInfoGetGetResponseData;
use AdOceanSdk\EBP\Params\EbpAccountCreatePostParams;
use AdOceanSdk\EBP\Params\EbpAdvBindGroupGetGetParams;
use AdOceanSdk\EBP\Params\EbpAdvertiserAllListGetParams;
use AdOceanSdk\EBP\Params\EbpGroupBindAccountCreatePostParams;
use AdOceanSdk\EBP\Params\EbpGroupBindAccountDeletePostParams;
use AdOceanSdk\EBP\Params\EbpGroupBindAccountUpdatePostParams;
use AdOceanSdk\EBP\Params\EbpRolePermissionGetGetParams;
use AdOceanSdk\EBP\Params\EbpSubGroupCreatePostParams;
use AdOceanSdk\EBP\Params\EbpTaskInfoGetGetParams;
use AdOceanSdk\EBP\Response\EbpAccountCreatePostResponse;
use AdOceanSdk\EBP\Response\EbpAdvBindGroupGetGetResponse;
use AdOceanSdk\EBP\Response\EbpAdvertiserAllListGetResponse;
use AdOceanSdk\EBP\Response\EbpGroupBindAccountCreatePostResponse;
use AdOceanSdk\EBP\Response\EbpGroupBindAccountDeletePostResponse;
use AdOceanSdk\EBP\Response\EbpGroupBindAccountUpdatePostResponse;
use AdOceanSdk\EBP\Response\EbpRolePermissionGetGetResponse;
use AdOceanSdk\EBP\Response\EbpSubGroupCreatePostResponse;
use AdOceanSdk\EBP\Response\EbpTaskInfoGetGetResponse;
use AdOceanSdk\Kernel\Interface\OpenApiInterface;
use AdOceanSdk\OpenApi;
use AdOceanSdk\RequestClient;
use AdOceanSdk\RequestMethodEnum;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

final class EbpOrganizationApiTest extends TestCase
{
    public function testOrganizationApisAreRegisteredWithExpectedMetadataAndHttpDefinitions(): void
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

    public function testOrganizationApisPassParamsAndHydrateResponsesThroughOpenApi(): void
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

        $advBindGroupParams = EbpAdvBindGroupGetGetParams::from($cases['adv_bind_group']['params']);
        self::assertSame([ 'EBP' ], $advBindGroupParams->group_type);
        self::assertSame('DIRECT', $advBindGroupParams->query_type);

        $taskInfoParams = EbpTaskInfoGetGetParams::from($cases['task_info']['params']);
        self::assertInstanceOf(EbpTaskInfoGetGetParamFilterData::class, $taskInfoParams->filter);
        self::assertSame(10001, $taskInfoParams->filter->account_id);
        self::assertSame('SUCCESS', $taskInfoParams->filter->sub_task_status);

        $bindParams = EbpGroupBindAccountCreatePostParams::from($cases['bind']['params']);
        self::assertInstanceOf(EbpGroupBindAccountCreatePostParamBindModelData::class, $bindParams->bind_model);
        self::assertSame('COMPANY_BIND', $bindParams->bind_model->apply_bind_type);
        self::assertInstanceOf(EbpGroupBindAccountCreatePostParamAccountsData::class, $bindParams->accounts[0]);
        self::assertSame([10001, 10002], $bindParams->accounts[0]->account_ids);
        self::assertTrue($bindParams->accounts[0]->all_company_account);

        $unbindParams = EbpGroupBindAccountDeletePostParams::from($cases['unbind']['params']);
        self::assertInstanceOf(EbpGroupBindAccountDeletePostParamAccountsData::class, $unbindParams->accounts[0]);
        self::assertInstanceOf(
            EbpGroupBindAccountDeletePostParamAccountsGroupQueriesData::class,
            $unbindParams->accounts[0]->group_queries[0]
        );
        self::assertSame('TRAVERSE', $unbindParams->accounts[0]->group_queries[0]->query_type);

        $transferParams = EbpGroupBindAccountUpdatePostParams::from($cases['transfer']['params']);
        self::assertInstanceOf(EbpGroupBindAccountUpdatePostParamAccountsData::class, $transferParams->accounts[0]);
        self::assertInstanceOf(
            EbpGroupBindAccountUpdatePostParamAccountsGroupQueriesData::class,
            $transferParams->accounts[0]->group_queries[0]
        );
        self::assertSame(30002, $transferParams->to_group_id);

        $roleParams = EbpRolePermissionGetGetParams::from($cases['role_permission']['params']);
        self::assertSame([30001, 30002], $roleParams->enterprise_organization_ids);

        $allListParams = EbpAdvertiserAllListGetParams::from($cases['advertiser_all']['params']);
        self::assertSame('TRAVERSE', $allListParams->query_type);
        self::assertSame('next-cursor', $allListParams->cursor);
        self::assertTrue($allListParams->is_active);

        $subGroupParams = EbpSubGroupCreatePostParams::from($cases['sub_group_create']['params']);
        self::assertSame('新子组织', $subGroupParams->name);

        $accountCreateParams = EbpAccountCreatePostParams::from($cases['account_create']['params']);
        self::assertSame(['新账户A', '新账户B'], $accountCreateParams->new_account_names);
        self::assertInstanceOf(EbpAccountCreatePostParamOwnerUserData::class, $accountCreateParams->owner_user);
        self::assertSame('owner@example.com', $accountCreateParams->owner_user->email);
    }

    public function testDocumentedResponseStructuresHydrateIntoNestedDataClasses(): void
    {
        $cases = $this->apiCases();

        $advBindGroupResponse = EbpAdvBindGroupGetGetResponse::from(
            $this->responsePayload($cases['adv_bind_group']['response_data'])
        );
        $advBindGroupData = $advBindGroupResponse->getData();
        self::assertInstanceOf(EbpAdvBindGroupGetGetResponseData::class, $advBindGroupData);
        self::assertInstanceOf(
            EbpAdvBindGroupGetGetResponseGroupInfosData::class,
            $advBindGroupData->group_infos[0]
        );
        self::assertSame(20001, $advBindGroupData->group_infos[0]->group_id);
        self::assertSame('测试组织', $advBindGroupData->group_infos[0]->grooup_name);

        $taskInfoResponse = EbpTaskInfoGetGetResponse::from(
            $this->responsePayload($cases['task_info']['response_data'])
        );
        $taskInfoData = $taskInfoResponse->getData();
        self::assertInstanceOf(EbpTaskInfoGetGetResponseData::class, $taskInfoData);
        self::assertSame('PARTIAL_SUCCESS', $taskInfoData->task_status);
        self::assertSame(2, $taskInfoData->total_cnt);
        self::assertInstanceOf(EbpTaskInfoGetGetResponseAccountRowsData::class, $taskInfoData->account_rows[0]);
        self::assertSame('FAILED', $taskInfoData->account_rows[1]->sub_task_status);

        $bindResponse = EbpGroupBindAccountCreatePostResponse::from(
            $this->responsePayload($cases['bind']['response_data'])
        );
        $bindData = $bindResponse->getData();
        self::assertInstanceOf(EbpGroupBindAccountCreatePostResponseData::class, $bindData);
        self::assertTrue($bindData->is_async);
        self::assertInstanceOf(
            EbpGroupBindAccountCreatePostResponseFailedAccountsData::class,
            $bindData->failed_accounts[0]
        );
        self::assertSame(10002, $bindData->failed_accounts[0]->account_id);

        $unbindResponse = EbpGroupBindAccountDeletePostResponse::from(
            $this->responsePayload($cases['unbind']['response_data'])
        );
        $unbindData = $unbindResponse->getData();
        self::assertInstanceOf(EbpGroupBindAccountDeletePostResponseData::class, $unbindData);
        self::assertInstanceOf(
            EbpGroupBindAccountDeletePostResponseFailedAccountsData::class,
            $unbindData->failed_accounts[0]
        );
        self::assertSame(40002, $unbindData->task_id);

        $transferResponse = EbpGroupBindAccountUpdatePostResponse::from(
            $this->responsePayload($cases['transfer']['response_data'])
        );
        $transferData = $transferResponse->getData();
        self::assertInstanceOf(EbpGroupBindAccountUpdatePostResponseData::class, $transferData);
        self::assertInstanceOf(
            EbpGroupBindAccountUpdatePostResponseFailedAccountsData::class,
            $transferData->failed_accounts[0]
        );
        self::assertSame('账户转移失败', $transferData->failed_accounts[0]->err_msg);

        $roleResponse = EbpRolePermissionGetGetResponse::from(
            $this->responsePayload($cases['role_permission']['response_data'])
        );
        $roleData = $roleResponse->getData();
        self::assertInstanceOf(EbpRolePermissionGetGetResponseData::class, $roleData);
        self::assertInstanceOf(
            EbpRolePermissionGetGetResponsePermissionScopeData::class,
            $roleData->permission_scope[0]
        );
        self::assertInstanceOf(
            EbpRolePermissionGetGetResponsePermissionScopePermissionData::class,
            $roleData->permission_scope[0]->permission[0]
        );
        self::assertSame(
            ['/open_api/v3.0/ebp/group_bind_account/update/'],
            $roleData->permission_scope[0]->permission[0]->path
        );

        $allListResponse = EbpAdvertiserAllListGetResponse::from(
            $this->responsePayload($cases['advertiser_all']['response_data'])
        );
        $allListData = $allListResponse->getData();
        self::assertInstanceOf(EbpAdvertiserAllListGetResponseData::class, $allListData);
        self::assertInstanceOf(
            EbpAdvertiserAllListGetResponseAccountsData::class,
            $allListData->accounts[0]
        );
        self::assertSame('next-cursor', $allListData->cursor);

        $subGroupResponse = EbpSubGroupCreatePostResponse::from(
            $this->responsePayload($cases['sub_group_create']['response_data'])
        );
        self::assertInstanceOf(EbpSubGroupCreatePostResponseData::class, $subGroupResponse->getData());
        self::assertSame(30002, $subGroupResponse->getData()->group_id);

        $accountCreateResponse = EbpAccountCreatePostResponse::from(
            $this->responsePayload($cases['account_create']['response_data'])
        );
        $accountCreateData = $accountCreateResponse->getData();
        self::assertInstanceOf(EbpAccountCreatePostResponseData::class, $accountCreateData);
        self::assertInstanceOf(EbpAccountCreatePostResponseResultsData::class, $accountCreateData->results[0]);
        self::assertSame(10003, $accountCreateData->results[0]->account_id);
    }

    private function apiCases(): array
    {
        return [
            'adv_bind_group' => [
                'method' => 'openEbpAdvBindGroupGetGetApi',
                'desc' => '工作台组织管理——查看账户绑定组织',
                'doc' => 'https://open.oceanengine.com/labels/7/docs/1873740163136728',
                'api' => EbpAdvBindGroupGetGetApi::class,
                'params_class' => EbpAdvBindGroupGetGetParams::class,
                'response_class' => EbpAdvBindGroupGetGetResponse::class,
                'data_class' => EbpAdvBindGroupGetGetResponseData::class,
                'http_method' => 'GET',
                'address' => 'open_api/v3.0/ebp/adv_bind_group/get/',
                'params' => [
                    'advertiser_id' => 10001,
                    'query_type' => 'DIRECT',
                    'group_type' => ['EBP'],
                ],
                'response_data' => [
                    'group_infos' => [
                        [
                            'group_id' => 20001,
                            'grooup_name' => '测试组织',
                        ],
                    ],
                ],
            ],
            'task_info' => [
                'method' => 'openEbpTaskInfoGetGetApi',
                'desc' => '查看异步任务执行进度/结果',
                'doc' => 'https://open.oceanengine.com/labels/7/docs/1873739525036032',
                'api' => EbpTaskInfoGetGetApi::class,
                'params_class' => EbpTaskInfoGetGetParams::class,
                'response_class' => EbpTaskInfoGetGetResponse::class,
                'data_class' => EbpTaskInfoGetGetResponseData::class,
                'http_method' => 'GET',
                'address' => 'open_api/v3.0/ebp/task_info/get/',
                'params' => [
                    'enterprise_organization_id' => 30001,
                    'task_id' => 40001,
                    'filter' => [
                        'account_id' => 10001,
                        'sub_task_status' => 'SUCCESS',
                    ],
                    'page' => 1,
                    'page_size' => 20,
                ],
                'response_data' => [
                    'task_id' => '40001',
                    'task_status' => 'PARTIAL_SUCCESS',
                    'total_cnt' => 2,
                    'success_cnt' => 1,
                    'fail_cnt' => 1,
                    'account_rows' => [
                        [
                            'account_id' => 10001,
                            'fail_msg' => '',
                            'sub_task_status' => 'SUCCESS',
                        ],
                        [
                            'account_id' => 10002,
                            'fail_msg' => '账户不存在',
                            'sub_task_status' => 'FAILED',
                        ],
                    ],
                ],
            ],
            'bind' => [
                'method' => 'openEbpGroupBindAccountCreatePostApi',
                'desc' => '工作台组织管理——绑定账户',
                'doc' => 'https://open.oceanengine.com/labels/7/docs/1873739341685916',
                'api' => EbpGroupBindAccountCreatePostApi::class,
                'params_class' => EbpGroupBindAccountCreatePostParams::class,
                'response_class' => EbpGroupBindAccountCreatePostResponse::class,
                'data_class' => EbpGroupBindAccountCreatePostResponseData::class,
                'http_method' => 'POST',
                'address' => 'open_api/v3.0/ebp/group_bind_account/create/',
                'params' => [
                    'enterprise_organization_id' => 30001,
                    'bind_model' => [
                        'apply_bind_type' => 'COMPANY_BIND',
                        'company_id' => 50001,
                        'customer_id' => 60001,
                    ],
                    'accounts' => [
                        [
                            'account_type' => 'AD',
                            'account_ids' => [10001, 10002],
                            'all_company_account' => true,
                            'all_customer_account' => false,
                            'only_active' => true,
                        ],
                    ],
                ],
                'response_data' => [
                    'failed_accounts' => [
                        [
                            'err_code' => 40001,
                            'err_msg' => '账户已绑定',
                            'account_id' => 10002,
                        ],
                    ],
                    'is_async' => true,
                    'task_id' => 40002,
                ],
            ],
            'unbind' => [
                'method' => 'openEbpGroupBindAccountDeletePostApi',
                'desc' => '工作台组织管理——解绑账户',
                'doc' => 'https://open.oceanengine.com/labels/7/docs/1873738023776650',
                'api' => EbpGroupBindAccountDeletePostApi::class,
                'params_class' => EbpGroupBindAccountDeletePostParams::class,
                'response_class' => EbpGroupBindAccountDeletePostResponse::class,
                'data_class' => EbpGroupBindAccountDeletePostResponseData::class,
                'http_method' => 'POST',
                'address' => 'open_api/v3.0/ebp/group_bind_account/delete/',
                'params' => [
                    'enterprise_organization_id' => 30001,
                    'accounts' => [
                        [
                            'account_type' => 'AD',
                            'account_ids' => [10001, 10002],
                            'group_queries' => [
                                [
                                    'group_id' => 20001,
                                    'query_type' => 'TRAVERSE',
                                ],
                            ],
                        ],
                    ],
                ],
                'response_data' => [
                    'failed_accounts' => [
                        [
                            'err_code' => 40001,
                            'err_msg' => '账户未绑定',
                            'account_id' => 10002,
                        ],
                    ],
                    'is_async' => true,
                    'task_id' => 40002,
                ],
            ],
            'sub_group_create' => [
                'method' => 'openEbpSubGroupCreatePostApi',
                'desc' => '工作台组织管理——创建子组织',
                'doc' => 'https://open.oceanengine.com/labels/7/docs/1873739066289152',
                'api' => EbpSubGroupCreatePostApi::class,
                'params_class' => EbpSubGroupCreatePostParams::class,
                'response_class' => EbpSubGroupCreatePostResponse::class,
                'data_class' => EbpSubGroupCreatePostResponseData::class,
                'http_method' => 'POST',
                'address' => 'open_api/v3.0/ebp/sub_group/create/',
                'params' => [
                    'enterprise_organization_id' => 30001,
                    'name' => '新子组织',
                ],
                'response_data' => [
                    'group_id' => 30002,
                ],
            ],
            'transfer' => [
                'method' => 'openEbpGroupBindAccountUpdatePostApi',
                'desc' => '工作台组织管理——组织内账户转移',
                'doc' => 'https://open.oceanengine.com/labels/7/docs/1873738841264328',
                'api' => EbpGroupBindAccountUpdatePostApi::class,
                'params_class' => EbpGroupBindAccountUpdatePostParams::class,
                'response_class' => EbpGroupBindAccountUpdatePostResponse::class,
                'data_class' => EbpGroupBindAccountUpdatePostResponseData::class,
                'http_method' => 'POST',
                'address' => 'open_api/v3.0/ebp/group_bind_account/update/',
                'params' => [
                    'enterprise_organization_id' => 30001,
                    'to_group_id' => 30002,
                    'accounts' => [
                        [
                            'account_type' => 'AD',
                            'account_ids' => [10001, 10002],
                            'group_queries' => [
                                [
                                    'group_id' => 20001,
                                    'query_type' => 'DIRECT',
                                ],
                            ],
                        ],
                    ],
                ],
                'response_data' => [
                    'failed_accounts' => [
                        [
                            'err_code' => 40001,
                            'err_msg' => '账户转移失败',
                            'account_id' => 10002,
                        ],
                    ],
                    'is_async' => true,
                    'task_id' => 40003,
                ],
            ],
            'role_permission' => [
                'method' => 'openEbpRolePermissionGetGetApi',
                'desc' => 'EBP用户角色接口权限查询',
                'doc' => 'https://open.oceanengine.com/labels/7/docs/1872666215168064',
                'api' => EbpRolePermissionGetGetApi::class,
                'params_class' => EbpRolePermissionGetGetParams::class,
                'response_class' => EbpRolePermissionGetGetResponse::class,
                'data_class' => EbpRolePermissionGetGetResponseData::class,
                'http_method' => 'GET',
                'address' => 'open_api/2/ebp/role_permission/get/',
                'params' => [
                    'enterprise_organization_ids' => [30001, 30002],
                ],
                'response_data' => [
                    'permission_scope' => [
                        [
                            'ebp_id' => 30001,
                            'role_id' => 50001,
                            'permission' => [
                                [
                                    'permission_name' => '工作台组织管理',
                                    'path' => ['/open_api/v3.0/ebp/group_bind_account/update/'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'advertiser_all' => [
                'method' => 'openEbpAdvertiserAllListGetApi',
                'desc' => '获取升级版巨量引擎工作台下全量账户',
                'doc' => 'https://open.oceanengine.com/labels/7/docs/1877181848465418',
                'api' => EbpAdvertiserAllListGetApi::class,
                'params_class' => EbpAdvertiserAllListGetParams::class,
                'response_class' => EbpAdvertiserAllListGetResponse::class,
                'data_class' => EbpAdvertiserAllListGetResponseData::class,
                'http_method' => 'GET',
                'address' => 'open_api/v3.0/ebp/advertiser_all/list/',
                'params' => [
                    'enterprise_organization_id' => 30001,
                    'account_type' => 'AD',
                    'query_type' => 'TRAVERSE',
                    'is_active' => true,
                    'cursor' => 'next-cursor',
                ],
                'response_data' => [
                    'accounts' => [
                        [
                            'account_id' => 10001,
                            'name' => '测试账户',
                        ],
                    ],
                    'cursor' => 'next-cursor',
                ],
            ],
            'account_create' => [
                'method' => 'openEbpAccountCreatePostApi',
                'desc' => '工作台组织下创建账户',
                'doc' => 'https://open.oceanengine.com/labels/7/docs/1873739173952896',
                'api' => EbpAccountCreatePostApi::class,
                'params_class' => EbpAccountCreatePostParams::class,
                'response_class' => EbpAccountCreatePostResponse::class,
                'data_class' => EbpAccountCreatePostResponseData::class,
                'http_method' => 'POST',
                'address' => 'open_api/v3.0/ebp/account/create/',
                'params' => [
                    'enterprise_organization_id' => 30001,
                    'company_id' => 50001,
                    'customer_id' => 60001,
                    'new_account_names' => ['新账户A', '新账户B'],
                    'owner_user' => [
                        'user_id' => 70001,
                        'email' => 'owner@example.com',
                        'mobile' => '13800000000',
                    ],
                ],
                'response_data' => [
                    'results' => [
                        [
                            'account_name' => '新账户A',
                            'account_id' => 10003,
                            'code' => 0,
                            'message' => 'success',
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
            'request_id' => 'test-request',
            'data' => $data,
        ];
    }
}
