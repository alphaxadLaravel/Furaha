<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['ref_no' => 'MEM-001', 'nida' => '19900515001234', 'first_name' => 'John', 'middle_name' => null, 'last_name' => 'Mwangi', 'doj' => '2024-01-10', 'gender' => 'Male', 'phone' => '0712345678', 'email' => 'john@example.com', 'last_contribution' => '2025-02-14', 'member_status' => 'Active', 'account_no' => '1234567890', 'bank_name' => 'KCB Bank'],
            ['ref_no' => 'MEM-002', 'nida' => '19881220005678', 'first_name' => 'Jane', 'middle_name' => null, 'last_name' => 'Akinyi', 'doj' => '2024-02-15', 'gender' => 'Female', 'phone' => '0723456789', 'email' => 'jane@example.com', 'last_contribution' => '2025-02-15', 'member_status' => 'Active', 'account_no' => null, 'bank_name' => null],
            ['ref_no' => 'MEM-003', 'nida' => null, 'first_name' => 'Peter', 'middle_name' => 'O.', 'last_name' => 'Ochieng', 'doj' => '2024-03-01', 'gender' => 'Male', 'phone' => '0734567890', 'email' => 'peter@example.com', 'last_contribution' => null, 'member_status' => 'Pending', 'account_no' => null, 'bank_name' => null],
            ['ref_no' => 'MEM-004', 'nida' => '19851128007890', 'first_name' => 'Mary', 'middle_name' => null, 'last_name' => 'Wanjiku', 'doj' => '2024-01-20', 'gender' => 'Female', 'phone' => '0745678901', 'email' => 'mary@example.com', 'last_contribution' => '2025-01-18', 'member_status' => 'Active', 'account_no' => '0987654321', 'bank_name' => 'Equity Bank'],
            ['ref_no' => 'MEM-005', 'nida' => '19790410001111', 'first_name' => 'James', 'middle_name' => null, 'last_name' => 'Kamau', 'doj' => '2023-11-05', 'gender' => 'Male', 'phone' => '0756789012', 'email' => 'james@example.com', 'last_contribution' => '2024-06-01', 'member_status' => 'Inactive', 'account_no' => null, 'bank_name' => null],
        ];

        foreach ($members as $m) {
            Member::firstOrCreate(['ref_no' => $m['ref_no']], $m);
        }
    }
}
