<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class mrp_controller extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sys_dmenu')->insert(
            [
                'dmenu' => "msmrpc",
                'gmenu' => "master",
                'urut' => "2",
                'name' => "Master MRP Controller",
                'icon' => "fa fa-pen-to-square",
                'url' => "msmrpc",
                'tabel' => "mst_mrp_controller",
                'where' => "",
                'layout' => "standr",
                'sub' => "",
                'show' => "1",
                'js' => "0",
                'notif' => "",
                'isactive' => "1",
                'created_at' => "2025-06-20 14:37:10",
                'updated_at' => "2025-06-20 14:37:10",
                'user_create' => "adminmis",
                'user_update' => "",
            ]
        );

        DB::table('sys_table')->insert(
            [
                'gmenu' => "master",
                'dmenu' => "msmrpc",
                'urut' => "1",
                'field' => "mat_group",
                'alias' => "MAT GROUP",
                'type' => "enum",
                'length' => "3",
                'decimals' => "0",
                'default' => "",
                'validate' => "required",
                'primary' => "1",
                'generateid' => "",
                'filter' => "1",
                'list' => "1",
                'show' => "1",
                'query' => "select value, name from sys_enum where id_enum = 'mat_group' AND isactive = '1'",
                'class' => "",
                'sub' => "",
                'link' => "",
                'note' => "",
                'position' => "0",
                'isactive' => "1",
                'created_at' => "2025-06-20 14:40:25",
                'updated_at' => "2025-06-20 14:43:38",
                'user_create' => "adminmis",
                'user_update' => "adminmis",
            ]
        );
        DB::table('sys_table')->insert(
            [
                'gmenu' => "master",
                'dmenu' => "msmrpc",
                'urut' => "2",
                'field' => "mrp_controller",
                'alias' => "MRP Controller",
                'type' => "char",
                'length' => "3",
                'decimals' => "0",
                'default' => "",
                'validate' => "nullable",
                'primary' => "2",
                'generateid' => "",
                'filter' => "1",
                'list' => "1",
                'show' => "1",
                'query' => "",
                'class' => "",
                'sub' => "",
                'link' => "",
                'note' => "",
                'position' => "0",
                'isactive' => "1",
                'created_at' => "2025-06-20 14:41:15",
                'updated_at' => "2025-06-20 14:43:44",
                'user_create' => "adminmis",
                'user_update' => "adminmis",
            ]
        );
        DB::table('sys_table')->insert(
            [
                'gmenu' => "master",
                'dmenu' => "msmrpc",
                'urut' => "3",
                'field' => "deskripsi",
                'alias' => "Deskripsi",
                'type' => "char",
                'length' => "255",
                'decimals' => "0",
                'default' => "",
                'validate' => "nullable",
                'primary' => "0",
                'generateid' => "",
                'filter' => "1",
                'list' => "1",
                'show' => "1",
                'query' => "",
                'class' => "",
                'sub' => "",
                'link' => "",
                'note' => "",
                'position' => "0",
                'isactive' => "1",
                'created_at' => "2025-06-20 14:42:00",
                'updated_at' => "2025-06-20 14:42:00",
                'user_create' => "adminmis",
                'user_update' => "",
            ]
        );
        DB::table('sys_table')->insert(
            [
                'gmenu' => "master",
                'dmenu' => "msmrpc",
                'urut' => "4",
                'field' => "isactive",
                'alias' => "isactive",
                'type' => "enum",
                'length' => "1",
                'decimals' => "0",
                'default' => "1",
                'validate' => "required",
                'primary' => "0",
                'generateid' => "",
                'filter' => "1",
                'list' => "1",
                'show' => "1",
                'query' => "select value, name from sys_enum where idenum = 'isactive' and isactive = '1'",
                'class' => "",
                'sub' => "",
                'link' => "",
                'note' => "",
                'position' => "0",
                'isactive' => "1",
                'created_at' => "2025-06-20 15:02:47",
                'updated_at' => "2025-06-20 15:02:47",
                'user_create' => "adminmis",
                'user_update' => "",
            ]
        );
        DB::table('sys_auth')->insert(
            [
                'idroles' => "admins",
                'dmenu' => "msmrpc",
                'gmenu' => "master",
                'add' => "1",
                'edit' => "1",
                'delete' => "1",
                'approval' => "1",
                'value' => "0",
                'print' => "1",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2025-06-20 14:37:33",
                'updated_at' => "2025-06-20 14:37:33",
                'user_create' => "adminmis",
                'user_update' => "",
            ]
        );
    }
}
