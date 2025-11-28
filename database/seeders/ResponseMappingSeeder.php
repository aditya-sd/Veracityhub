<?php

// database/seeders/ResponseMappingSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ResponseMapping;

class ResponseMappingSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            // Flat keys
            ['endpoint'=>'data_append','key'=>'phone','source_path'=>'phone','cast'=>'string','sort_order'=>1],
            ['endpoint'=>'data_append','key'=>'status','source_path'=>'=verified','sort_order'=>2],
            ['endpoint'=>'data_append','key'=>'verified_at','source_path'=>'verified_at','transform'=>'date:Y-m-d\TH:i:sP','sort_order'=>3],

            // Pull from meta.*
            ['endpoint'=>'data_append','key'=>'person.first_name','source_path'=>'meta.first_name','transform'=>'title','sort_order'=>10],
            ['endpoint'=>'data_append','key'=>'person.last_name','source_path'=>'meta.last_name','transform'=>'upper','sort_order'=>11],
            ['endpoint'=>'data_append','key'=>'person.full_name','source_path'=>'meta.first_name','transform'=>'concat:{value} {last}','sort_order'=>12], // (see note below)

            // Address as nested object
            ['endpoint'=>'data_append','key'=>'address.line1','source_path'=>'meta.address_1','sort_order'=>20],
            ['endpoint'=>'data_append','key'=>'address.city','source_path'=>'meta.city','sort_order'=>21],
            ['endpoint'=>'data_append','key'=>'address.state','source_path'=>'meta.state','sort_order'=>22],
            ['endpoint'=>'data_append','key'=>'address.zip','source_path'=>'meta.zip_code','sort_order'=>23],

            // Provide defaults
            ['endpoint'=>'data_append','key'=>'flags.is_known_email','source_path'=>'meta.email','transform'=>'bool','default_value'=>'false','cast'=>'bool','sort_order'=>30],
        ];

        foreach ($rows as $r) {
            ResponseMapping::updateOrCreate(
                ['endpoint'=>$r['endpoint'],'key'=>$r['key'],'sort_order'=>$r['sort_order']],
                $r
            );
        }
    }
}

