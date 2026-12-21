<?php

namespace App\Http\Services;
use App\Http\Services\Service;

class SommeService extends service
{
    public function somme($x, $y){
        $somme = $x + $y;
        return [
            $x,
            $y,
            $somme
        ];
    }
}