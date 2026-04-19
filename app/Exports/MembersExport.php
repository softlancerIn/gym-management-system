<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MembersExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return User::where('role', 'Member')->get();
    }

    public function headings(): array
    {
        return [
            'Name',
            'Phone',
            'Email',
            'Address',
            'DOB',
            'Experience',
            'Status',
            'Joined Date'
        ];
    }

    public function map($user): array
    {
        return [
            $user->name,
            $user->phone,
            $user->email,
            $user->address,
            $user->dob,
            $user->experience,
            $user->status,
            $user->created_at->format('d M, Y')
        ];
    }
}
