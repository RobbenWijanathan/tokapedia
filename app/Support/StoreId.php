<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StoreId
{
    public static function next(string $model, string $prefix): string
    {
        return DB::transaction(function () use ($model, $prefix) {
            $table = (new $model)->getTable();
            DB::table('id_sequences')->insertOrIgnore(['name' => $table, 'number' => 0]);
            $sequence = DB::table('id_sequences')->where('name', $table)->lockForUpdate()->first();
            $lastId = $model::max('id');
            $number = max($sequence->number, (int) substr($lastId ?? '', 2)) + 1;

            if ($number > 999) {
                throw ValidationException::withMessages(['id' => 'The ID limit for this table has been reached.']);
            }

            DB::table('id_sequences')->where('name', $table)->update(['number' => $number]);

            return $prefix.str_pad($number, 3, '0', STR_PAD_LEFT);
        }, 3);
    }
}
