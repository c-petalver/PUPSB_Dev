<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToArray;

class ExcelDataImport implements ToArray
{
    /**
     * Return the entire Excel file as an array.
     *
     * @param array $array
     * @return array
     */
    public function array(array $array)
    {
        return $array;
    }
}
