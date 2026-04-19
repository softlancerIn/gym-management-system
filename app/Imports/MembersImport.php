<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class MembersImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new User([
            'name'       => $row['name'],
            'phone'      => $row['phone'],
            'email'      => $row['email'] ?? null,
            'address'    => $row['address'] ?? null,
            'dob'        => $row['dob'] ?? null,
            'experience' => $row['experience'] ?? 'Fresher',
            'password'   => Hash::make($row['phone']),
            'role'       => 'Member',
            'status'     => 'Inactive', 
        ]);
    }

    public function rules(): array
    {
        return [
            'name'  => 'required|string|max:255',
            'phone' => [
                'required', 
                'string', 
                'regex:/^[0-9]{10}$/', 
                'unique:users,phone'
            ],
            'email' => 'nullable|email|unique:users,email',
            'dob'   => 'nullable|date',
        ];
    }
}
