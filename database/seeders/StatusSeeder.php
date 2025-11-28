<?php
// database/seeders/StatusSeeder.php
namespace Database\Seeders;

use App\Models\ApiToken;
use App\Models\Service;
use App\Models\ServiceEndpoint;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    public function run(): void
    {

        //seed health API
        $api_token = ApiToken::firstOrCreate(
            ['token' => '801ab102-807f-4831-b52c-fa4027b2ccfe'],
            [
                'name' => 'Health Check API',
                'daily_request_limit' => 1000000,
            ]
        );

        $svc_1 = Service::firstOrCreate(['slug'=>'v1-api'], ['name'=>'V1 API', 'group'=>'External']);
        $svc_2 = Service::firstOrCreate(['slug'=>'v2-api'], ['name'=>'V2 API', 'group'=>'External']);

        ServiceEndpoint::firstOrCreate(
            ['service_id'=>$svc_1->id,'name'=>'Soft Credit Check'],
            [
                'method'=>'GET',
                'url'=>config('app.url').'/v1/soft-pull?api_token='.$api_token->token.'&up_check=1',
                'headers'=>null,
                'timeout_ms'=>3000,
                'retries'=>1,
                'expected_status'=>200,
                'expect_body_contains'=>null,
                'enabled'=>true,
            ]
        );

        ServiceEndpoint::firstOrCreate(
            ['service_id'=>$svc_2->id,'name'=>'Verify Start'],
            [
                'method'=>'POST',
                'url'=>config('app.url').'/v2/verify/start?api_token='.$api_token->token,
                'headers'=>['X-API-Token' => $api_token->token],
                'timeout_ms'=>3000,
                'retries'=>1,
                'expected_status'=>200,
                'expect_body_contains'=>null,
                'enabled'=>true,
            ]
        );

        ServiceEndpoint::firstOrCreate(
            ['service_id'=>$svc_2->id,'name'=>'Verify Complete'],
            [
                'method'=>'POST',
                'url'=>config('app.url').'/v2/verify/start?api_token='.$api_token->token,
                'headers'=>['X-API-Token' => $api_token->token],
                'timeout_ms'=>3000,
                'retries'=>1,
                'expected_status'=>200,
                'expect_body_contains'=>null,
                'enabled'=>true,
            ]
        );

        ServiceEndpoint::firstOrCreate(
            ['service_id'=>$svc_2->id,'name'=>'Soft Credit Check'],
            [
                'method'=>'POST',
                'url'=>config('app.url').'/v2/soft-pull?api_token='.$api_token->token.'&up_check=1',
                'headers'=>['X-API-Token' => $api_token->token],
                'timeout_ms'=>3000,
                'retries'=>1,
                'expected_status'=>200,
                'expect_body_contains'=>null,
                'enabled'=>true,
            ]
        );

        ServiceEndpoint::firstOrCreate(
            ['service_id'=>$svc_2->id,'name'=>'Phone Data Append'],
            [
                'method'=>'POST',
                'url'=>config('app.url').'/v2/data/append?api_token='.$api_token->token,
                'headers'=>['X-API-Token' => $api_token->token],
                'timeout_ms'=>3000,
                'retries'=>1,
                'expected_status'=>200,
                'expect_body_contains'=>null,
                'enabled'=>true,
            ]
        );


    }
}

