<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function generateId($model, $prefix)
    {
        $lastId = $model::max('id');

        if ($lastId == null) {
            $number = 1;
        } else {
            $number = (int) substr($lastId, 2);
            $number = $number + 1;
        }

        if ($number > 999) {
            throw ValidationException::withMessages([
                'id' => 'ID limit reached.'
            ]);
        }

        $number = str_pad($number, 3, '0', STR_PAD_LEFT);

        $id = $prefix . $number;

        return $id;
    }
}
