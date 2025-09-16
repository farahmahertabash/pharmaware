<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{User, Branch, EmployeeProfile};
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RolesAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        $super = Role::firstOrCreate(['name'=>'super-admin','guard_name'=>'web']);
        $manager = Role::firstOrCreate(['name'=>'branch-manager','guard_name'=>'web']);
        $employee = Role::firstOrCreate(['name'=>'branch-employee','guard_name'=>'web']);

        // Branches
        $main = Branch::firstOrCreate(['code'=>'MAIN'],['name'=>'Main Warehouse','address'=>'','phone'=>'','is_main'=>true]);
        $rafah = Branch::firstOrCreate(['code'=>'RAF'],['name'=>'Rafah','address'=>'','phone'=>'','is_main'=>false]);
        $kh = Branch::firstOrCreate(['code'=>'KHY'],['name'=>'Khan Younis','address'=>'','phone'=>'','is_main'=>false]);

        // Users
        $admin = User::firstOrCreate(['email'=>'admin@demo.test'],[
            'name'=>'Admin', 'password'=>Hash::make('password')
        ]);
        $admin->assignRole('super-admin');

        $rafahMgr = User::firstOrCreate(['email'=>'rafah.manager@demo.test'],[
            'name'=>'Rafah Manager','password'=>Hash::make('password')
        ]);
        $rafahMgr->assignRole('branch-manager');
        EmployeeProfile::firstOrCreate(['user_id'=>$rafahMgr->id],['branch_id'=>$rafah->id,'position'=>'Manager']);

        $rafahEmp = User::firstOrCreate(['email'=>'rafah.staff@demo.test'],[
            'name'=>'Rafah Staff','password'=>Hash::make('password')
        ]);
        $rafahEmp->assignRole('branch-employee');
        EmployeeProfile::firstOrCreate(['user_id'=>$rafahEmp->id],['branch_id'=>$rafah->id,'position'=>'Staff']);

        $khMgr = User::firstOrCreate(['email'=>'kh.manager@demo.test'],[
            'name'=>'KhanY Manager','password'=>Hash::make('password')
        ]);
        $khMgr->assignRole('branch-manager');
        EmployeeProfile::firstOrCreate(['user_id'=>$khMgr->id],['branch_id'=>$kh->id,'position'=>'Manager']);

        $khEmp = User::firstOrCreate(['email'=>'kh.staff@demo.test'],[
            'name'=>'KhanY Staff','password'=>Hash::make('password')
        ]);
        $khEmp->assignRole('branch-employee');
        EmployeeProfile::firstOrCreate(['user_id'=>$khEmp->id],['branch_id'=>$kh->id,'position'=>'Staff']);
    }
}
