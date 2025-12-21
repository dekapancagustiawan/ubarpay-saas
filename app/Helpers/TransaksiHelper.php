<?php

namespace App\Helpers;

use App\Models\Menu;
use Illuminate\Support\Facades\Auth;

class TransaksiHelper
{
    public static function createIDTransasksi($customerId)
    {
        $rand = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        $id = 'UP-'.date('ymdh').''.$customerId.''.$rand;

        return $id;
    }
}
