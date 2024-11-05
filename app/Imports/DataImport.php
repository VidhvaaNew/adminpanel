<?php

namespace App\Imports;

use App\Models\User; // Adjust to your model
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class DataImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new User([
            'subject' => $row['subject'],
            'title' => $row['title'],
            'date' => \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['date']),
            // Add other fields as necessary
        ]);
    }

    public function getDateFormats(): array
    {
        return [
            'date' => 'Y-m-d', // Adjust the format as needed
        ];
    }
}

