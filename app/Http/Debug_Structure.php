<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Debug_Structure extends HttpKernel{

    static function rlog(...$data){
        foreach($data as $item){
            $debug_arr = debug_backtrace();
            file_put_contents('debug.log',"[ ".date("Y-m-d H:i:s")." ]\n"."[ File: ".$debug_arr[0]['file']." ]\n[ Line: ".$debug_arr[0]['line']." ]\n[ Data: ".var_export($item,true)." ]\n\n",FILE_APPEND);
        }
    }
}