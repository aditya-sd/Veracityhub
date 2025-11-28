<?php
/**
 * Created by PhpStorm.
 * User: joshsolomon
 * Date: 2/28/25
 * Time: 2:55 PM
 */

namespace App\Repositories;


use App\Models\SpRecord;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class FastDataRepository
{

    private $api_version = 2;
    private $api_key = null;
    private $customer_id = null;

    public function __construct()
    {
        $this->api_key = config('services.fast_data.api_key');
        $this->customer_id = config('services.fast_data.customer_id');
    }

    /**
     * @param $user
     * @param string $website_url
     * @return \Illuminate\Http\Client\Response
     */
    private function runV1SoftPull($user, $website_url = 'https://ai.usadebtadvisors.com') {
        $url = 'https://api.fastdata.com/v2/sandbox/verify';

        if(config('app.env') == 'production') {
            $url = 'https://api.fastdata.com/v2/verify';
        }

        $array = [
            "customer_id" => $this->customer_id,
            "customer_api_key" => $this->api_key,
            "first_name" => $user->first_name,
            "last_name" => $user->last_name,
            "email" => $user->email,
            "phone" => $user->phone,
            "address" => [
                "street" => $user->address . ' ' . $user->address_2,
                "city" => $user->city,
                "state" => $user->state,
                "zipcode" => $user->zip_code
            ],
            "website" => $website_url
        ];

        $request = Http::withHeaders([
            'Content-type' => 'application/json',
            'accept' => 'application/json',
            'x-api-key' => $this->api_key
        ])->post($url, $array);

        return $request;
    }

    /**
     * @param $user
     * @param $website_url
     * @return \GuzzleHttp\Promise\PromiseInterface|\Illuminate\Http\Client\Response
     * @throws \Illuminate\Http\Client\ConnectionException
     */
    private function runV2SoftPull($user, $website_url = 'https://ai.usadebtadvisors.com') {
        $url = 'https://api.fastdata.com/v2/sandbox/verify';

        if(config('app.env') == 'production') {
            $url = 'https://api.fastdata.com/v2/verify';
        }

        $array = [
            "customer_id" => $this->customer_id,
            "first_name" => $user->first_name,
            "last_name" => $user->last_name,
            "email" => $user->email,
            "phone_number" => (int) !empty($user->phone) ? preg_replace('/[^0-9]/', '', $user->phone) : 0,
            "address" => [
                "street" => $user->address . ' ' . $user->address_2,
                "city" => $user->city,
                "state" => $user->state,
                "zipcode" => $user->zip_code
            ],
            "website" => $website_url,
            "product_codes" => ['01000']
        ];

        $request = Http::withHeaders([
            'Content-type' => 'application/json',
            'accept' => 'application/json',
            'x-api-key' => $this->api_key
        ])->post($url, $array);

        return $request;
    }

    /**
     * @param $fields
     * @param $return_obj
     * @return mixed
     */
    private function buildV1Response($fields, $return_obj) {
        if(isset($return_obj->data)) {
            $data = $return_obj->data;

            if(isset($data->creditScore)) {
                if(isset($data->creditScore->max)) {
                    $fields->credit_score = $data->creditScore->max;
                }
            }

            if(isset($data->balance_unsecured_credit_cards)) {
                if(isset($data->balance_unsecured_credit_cards->max)) {
                    $fields->credit_card_debt = $data->balance_unsecured_credit_cards->max;
                }
            }

            if(isset($data->balance_open_mortgages)) {
                if(isset($data->balance_open_mortgages->max)) {
                    $fields->mortgage_balance = $data->balance_open_mortgages->max;
                }
            }

            if(isset($data->non_federal_student_loans)) {
                if(isset($data->non_federal_student_loans->max)) {
                    $fields->student_loan_balance = $data->non_federal_student_loans->max;
                }
            }
        }

        return $fields;
    }

    /**
     * @param $fields
     * @param $return_obj
     * @return mixed
     */
    private function buildV2Response($fields, $return_obj) {
        //request id
        if(isset($return_obj->details) && isset($return_obj->details->request_id)) {
            $fields->fd_request_id = $return_obj->details->request_id;
        }

        if(isset($return_obj->data)) {
            $data = $return_obj->data;

//            if(isset($data->summary)) {
//                if(isset($data->summary->{'02003-Open Trades Balance (3M)'})) {
//                    $fields->credit_score = $data->summary->{'02003-Open Trades Balance (3M)'};
//                }
//            }

            //01030 -- credit score

            //credit card 02005-Open Bankcard Balance (24M)

            //medical debt -- (cyrus will tell how to get)

            //student loan balance -- outstanding balance (02022-Max Loan Amt Student Loans (24M))

            //mortgage balance -- 02018-Open Mortgage Loan Amt (3M)

            //mortgage refinance -- (cyrus will tell)

            //installment loan amount -- 02006-Max Balance Installment Excl. Mortgage

            //auto loan balance -- (cyrus will check)

            //collection balance -- 02010-Collection Balance (12M)

            //422 = we can't find someone (cyrus to verify)

            //we can show individual creditor information if required -- only available in 1 buereau report

            //save the request id for all request (for purposes of debugging)

            if(isset($data->summary)) {
                if(isset($data->summary->{'02008-Open Unsecured Balance (3M)'})) {
                    $fields->credit_card_debt = is_integer($data->summary->{'02008-Open Unsecured Balance (3M)'}) || is_float($data->summary->{'02008-Open Unsecured Balance (3M)'}) ? $data->summary->{'02008-Open Unsecured Balance (3M)'} : 0;
                }

                if(isset($data->summary->{'02010-Collection Balance (12M)'})) {
                    $fields->collection_balance = is_integer($data->summary->{'02010-Collection Balance (12M)'}) || is_float($data->summary->{'02010-Collection Balance (12M)'}) ? $data->summary->{'02010-Collection Balance (12M)'} : 0;
                }


                /** possible errors
                - No Trade on file
                - No Unsecured Trade excluding Student Loan Trade on file
                - All Unsecured Trades other than Student Loan Trade are excluded
                - Conditions other than trade type missing or excluded
                - Not available
                 */
                if(isset($data->summary->{'02018-Open Mortgage Loan Amt (3M)'})) {
                    $fields->mortgage_balance = is_integer($data->summary->{'02018-Open Mortgage Loan Amt (3M)'}) || is_float($data->summary->{'02018-Open Mortgage Loan Amt (3M)'}) ? $data->summary->{'02018-Open Mortgage Loan Amt (3M)'} : 0;
                }

            }
        }

        Log::info('FASTDATA RESPONSE -- ' . json_encode($fields));

        return $fields;
    }



    /**
     * @param $data
     */
    public function runSoftPull($user, $website_url = 'https://ai.usadebtadvisors.com') {

        if($this->api_version === 1) {
            $request = $this->runV1SoftPull($user, $website_url);
        } else {
            $request = $this->runV2SoftPull($user, $website_url);
        }

        $fields = new \stdClass();
        $fields->fd_request_id = null;
        $fields->credit_score = 0;
        $fields->credit_card_debt = 0;
        $fields->mortgage_balance = 0;
        $fields->student_loan_balance = 0;
        $fields->collection_balance = 0;

        if($request->status() == 200) {
            $return_obj = $request->object();

            if($this->api_version === 1) {
                $fields = $this->buildV1Response($fields, $return_obj);
            } else {
                $fields = $this->buildV2Response($fields, $return_obj);
            }

            if(!empty($fields->fd_request_id)) {
                //log record of match
                $spr = new SpRecord();
                $spr->request_id = $fields->fd_request_id;
                $spr->result = 'Match';
                $spr->save();
            }
        }

        //log no-hit match
        if($request->status() !== 200) {
            //log no match with request id
            if(!empty($fields->fd_request_id)) {
                //log record
                $spr = new SpRecord();
                $spr->request_id = $fields->fd_request_id;
                $spr->result = 'No Match';
                $spr->save();
            }

            Log::info('FastDataRepository > runSoftPull -- No match');

            return 'No Match';
        }

        return $fields;
    }


}
