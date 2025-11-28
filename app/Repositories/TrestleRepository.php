<?php
/**
 * Created by PhpStorm.
 * User: joshsolomon
 * Date: 2/24/25
 * Time: 3:38 PM
 */

namespace App\Repositories;

use Illuminate\Support\Facades\Http;

class TrestleRepository
{
    private $api_key = null;

    /**
     * TrestleRepository constructor.
     */
    public function __construct()
    {
        $this->api_key = config('services.trestle.api_key');
    }

    /**
     * @param $phone
     */
    public function reversePhoneDataLookup($phone) {
        $request = Http::withHeaders([
            'accept' => 'application/json',
            'x-api-key' => $this->api_key
        ])->get("https://api.trestleiq.com/3.2/phone?phone=$phone");

        if($request->status() == 200) {
            $return_obj = $request->object();

            $response_data = new \stdClass();
            $response_data->first_name = null;
            $response_data->last_name = null;
            $response_data->address_1 = null;
            $response_data->address_2 = null;
            $response_data->city = null;
            $response_data->state = null;
            $response_data->zip_code = null;
            $response_data->email = null;
            $response_data->secondary_email = null;
            $response_data->gender = null;
            $response_data->dob = null;

            if(isset($return_obj->owners[0]) && !empty($return_obj->owners[0])) {
                $response_data->first_name = $return_obj->owners[0]->firstname;
                $response_data->last_name = $return_obj->owners[0]->lastname;
                $response_data->gender = $return_obj->owners[0]->gender;

                if(isset($return_obj->owners[0]->current_addresses[0]) && !empty($return_obj->owners[0]->current_addresses[0])) {
                    $response_data->address_1 = $return_obj->owners[0]->current_addresses[0]->street_line_1;
                    $response_data->address_2 = $return_obj->owners[0]->current_addresses[0]->street_line_2;
                    $response_data->city = $return_obj->owners[0]->current_addresses[0]->city;
                    $response_data->state = $return_obj->owners[0]->current_addresses[0]->state_code;
                    $response_data->zip_code = $return_obj->owners[0]->current_addresses[0]->postal_code;
                }

                if(isset($return_obj->owners[0]->emails[0]) && !empty($return_obj->owners[0]->emails[0])) {
                    $response_data->email = $return_obj->owners[0]->emails[0];
                }

                if(isset($return_obj->owners[0]->emails[1]) && !empty($return_obj->owners[0]->emails[1])) {
                    $response_data->secondary_email = $return_obj->owners[0]->emails[1];
                }

            }

            return $response_data;
        }

        return 'nomatch';
    }

}
