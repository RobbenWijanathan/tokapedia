<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function generateId($model, $prefix)
    {
        $lastId = $model::max('id');

        $number = $lastId
            ? (int) substr($lastId, 2) + 1
            : 1;

        if ($number > 999) {
            throw ValidationException::withMessages([
                'id' => 'ID limit reached.',
            ]);
        }

        return $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);
    }
}
