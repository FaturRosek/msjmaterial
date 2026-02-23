<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class trs_material extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('sys_table')->where(['gmenu' => 'transc', 'dmenu' => 'tr_mtr'])->delete();
        // Kode Baru FG
        DB::table('sys_table')->insert([
            'gmenu' => 'transc',
            'dmenu' => 'tr_mtr',
            'urut' => '0',
            'field' => 'id',
            'alias' => 'ID',
            'type' => 'number',
            'length' => '29',
            'decimals' => '0',
            'default' => '',
            'validate' => 'required|max:29',
            'primary' => '1',
            'filter' => '0',
            'list' => '0',
            'show' => '0',
            'query' => ''
        ]);
        DB::table('sys_table')->insert([
            'gmenu' => 'transc',
            'dmenu' => 'tr_mtr',
            'urut' => '1',
            'field' => 'kode_baru_fg',
            'alias' => 'Kode Baru FG',
            'type' => 'string',
            'length' => '29',
            'decimals' => '0',
            'default' => '',
            'validate' => 'required|max:29|min:29',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'class' => 'upper | notspace',
            'query' => ''
        ]);
        //ID Mat Group 
        DB::table('sys_table')->insert([
            'gmenu' => 'transc',
            'dmenu' => 'tr_mtr',
            'urut' => '2',
            'field' => 'id_mat_group',
            'alias' => 'ID Material Group',
            'type' => 'enum',
            'length' => '2',
            'decimals' => '0',
            'default' => '',
            'validate' => 'required|max:2',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => "select value, name from sys_enum where idenum = 'mat_group' and isactive = '1'"
        ]);
        // Customer
        DB::table('sys_table')->insert([
            'gmenu' => 'transc',
            'dmenu' => 'tr_mtr',
            'urut' => '3',
            'field' => 'customer',
            'alias' => 'Customer',
            'type' => 'string',
            'length' => '20',
            'decimals' => '0',
            'default' => '',
            'validate' => 'required|max:20',
            'class' => 'upper',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => ''
        ]);
        // Product Name
        DB::table('sys_table')->insert([
            'gmenu' => 'transc',
            'dmenu' => 'tr_mtr',
            'urut' => '4',
            'field' => 'product_name',
            'alias' => 'Product Name',
            'type' => 'enum',
            'length' => '25',
            'decimals' => '0',
            'default' => '',
            'validate' => 'required|max:25',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => "select name from sys_enum where idenum = 'product' and isactive = '1'"
        ]);

        // Division
        DB::table('sys_table')->insert([
            'gmenu' => 'transc',
            'dmenu' => 'tr_mtr',
            'urut' => '5',
            'field' => 'division',
            'alias' => 'Division',
            'type' => 'enum',
            'length' => '20',
            'decimals' => '0',
            'default' => '10',
            'validate' => 'required',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => "select value, name from sys_enum where idenum = 'division' and isactive = '1'"
        ]);

        // mat_g1
        DB::table('sys_table')->insert([
            'gmenu' => 'transc',
            'dmenu' => 'tr_mtr',
            'urut' => '6',
            'field' => 'mat_g1',
            'alias' => 'Mat G1',
            'type' => 'enum',
            'length' => '2',
            'decimals' => '0',
            'default' => '',
            'validate' => 'required|string',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => "select value, name from sys_enum where idenum = 'mat_g1' and isactive = '1'"
        ]);
        // mat_g2
        DB::table('sys_table')->insert([
            'gmenu' => 'transc',
            'dmenu' => 'tr_mtr',
            'urut' => '7',
            'field' => 'mat_g2',
            'alias' => 'Mat G2',
            'type' => 'enum',
            'length' => '3',
            'decimals' => '0',
            'default' => '',
            'validate' => 'required|string',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => "select value, name from sys_enum where idenum = 'mat_g2' and isactive = '1'"
        ]);
        // mat_g3
        DB::table('sys_table')->insert([
            'gmenu' => 'transc',
            'dmenu' => 'tr_mtr',
            'urut' => '8',
            'field' => 'mat_g3',
            'alias' => 'Mat G3',
            'type' => 'enum',
            'length' => '3',
            'decimals' => '0',
            'default' => '',
            'validate' => 'required|string',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => "select value, name from sys_enum where idenum = 'mat_g3' and isactive = '1'"
        ]);

        // Length
        DB::table('sys_table')->insert([
            'gmenu' => 'transc',
            'dmenu' => 'tr_mtr',
            'urut' => '9',
            'field' => 'length',
            'alias' => 'Length',
            'type' => 'number',
            'length' => '9999999999',
            'decimals' => '0',
            'default' => '',
            'validate' => 'required',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => ''
        ]);
        

          DB::table('sys_table')->insert([
            'gmenu' => 'transc',
            'dmenu' => 'tr_mtr',
            'urut' => '10',
            'field' => 'keterangan',
            'alias' => 'Keterangan',
            'type' => 'string',
            'length' => '255',
            'decimals' => '0',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
        ]);

        // alt_uom
        DB::table('sys_table')->insert([
            'gmenu' => 'transc',
            'dmenu' => 'tr_mtr',
            'urut' => '11',
            'field' => 'alt_uom',
            'alias' => 'ALT UOM',
            'type' => 'enum',
            'length' => '100',
            'decimals' => '0',
            'default' => 'ROL',
            'validate' => 'required',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => "select value from sys_enum where idenum = 'alt_uom' and isactive = '1'"
        ]);
        DB::table('sys_table')->insert([
            'gmenu' => 'transc',
            'dmenu' => 'tr_mtr',
            'urut' => '12',
            'field' => 'top_load',
            'alias' => 'Top Load',
            'type' => 'string',
            'length' => '100',
            'decimals' => '0',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
        ]);
        DB::table('sys_table')->insert([
            'gmenu' => 'transc',
            'dmenu' => 'tr_mtr',
            'urut' => '13',
            'field' => 'width',
            'alias' => 'Width',
            'type' => 'string',
            'length' => '255',
            'decimals' => '0',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
        ]);
        DB::table('sys_table')->insert([
            'gmenu' => 'transc',
            'dmenu' => 'tr_mtr',
            'urut' => '14',
            'field' => 'weight',
            'alias' => 'Weight',
            'type' => 'string',
            'length' => '255',
            'decimals' => '0',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
        ]);

        // status
        DB::table('sys_table')->insert([
            'gmenu' => 'transc',
            'dmenu' => 'tr_mtr',
            'urut' => '15',
            'field' => 'status',
            'alias' => 'Status',
            'type' => 'enum',
            'length' => '100',
            'decimals' => '0',
            'default' => '',
            'validate' => 'required',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => "select value, name from sys_enum where idenum = 'status_mat' and isactive = '1'"
        ]);
      
        DB::table('sys_table')->insert([
            'gmenu' => 'transc',
            'dmenu' => 'tr_mtr',
            'urut' => '16',
            'field' => 'user_create',
            'alias' => 'Created By',
            'type' => 'String',
            'length' => '100',
            'decimals' => '0',
            'default' => '',
            'validate' => 'required',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '0',
            'query' => ''
        ]);
        DB::table('sys_table')->insert([
            'gmenu' => 'transc',
            'dmenu' => 'tr_mtr',
            'urut' => '17',
            'field' => 'created_at',
            'alias' => 'Created at',
            'type' => 'string',
            'length' => '100',
            'decimals' => '0',
            'default' => '',
            'validate' => 'required',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '0',
            'query' => ''
        ]);
        DB::table('sys_table')->insert([
            'gmenu' => 'transc',
            'dmenu' => 'tr_mtr',
            'urut' => '18',
            'field' => 'user_update',
            'alias' => 'Update By',
            'type' => 'String',
            'length' => '100',
            'decimals' => '0',
            'default' => '',
            'validate' => 'required',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '0',
            'query' => ''
        ]);
    }
}
