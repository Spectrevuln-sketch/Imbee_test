<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class FcmJobRepository
{
    public function save(string $identifier, string $deliverAt): void
    {
        DB::table('fcm_jobs')->insert([
            'identifier' => $identifier,
            'delivered_at' => $deliverAt
        ]);
    }
}
