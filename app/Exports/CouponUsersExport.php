<?php
  
namespace App\Exports;
  
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CouponUsersExport implements FromArray, WithHeadings
{
    protected $invoices;

    public function __construct(array $invoices)
    {
        $this->invoices = $invoices;
    }

    public function array(): array
    {
        return $this->invoices;
    }

    public function headings(): array
    {
        return [
               'User Name',
               'User Mobile',
               'User Code',
               'Referal Coupon',
               'Coupon Used Count',
               'Amount Earned',
               'Pending Amount'
        ];
    }
}