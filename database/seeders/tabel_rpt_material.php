<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class tabel_rpt_material extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sys_dmenu')->where(['dmenu' => '"rp_mtr"'])->delete();
        DB::table('sys_dmenu')->insert([

            [
                'gmenu' => 'report',
                'dmenu' => 'rp_mtr',
                'urut' => 1,
                'name' => 'Report Material',
                'url' => 'rp_mtr',
                'icon' => 'ni-tv-2',
                'tabel' => 'mst_material',
                'layout' => 'report',
            ]
        ]);

        DB::table('sys_table')->where(['gmenu' => 'report', 'dmenu' => 'rp_mtr'])->delete();
        // Kode Baru FG

        DB::table('sys_table')->insert([
            'gmenu' => 'report',
            'dmenu' => 'rp_mtr',
            'urut' => '1',
            'field' => 'query',
            'type' => 'report',
            'query' => "SELECT
                        kode_baru_fg AS 'Kode Baru FG',
                        id_mat_group AS 'ID Mat Group',
                        customer,
                        product_name AS 'Product Name',
                        division,
                        mat_g1 AS 'Mat G1',
                        mat_g2 AS 'Mat G2',
                        mat_g3 AS 'Mat G3',
                        length ,
                        CASE status 
                            WHEN '0' THEN 'Belum Upload' 
                            WHEN '1' THEN 'Sudah Upload' 
                            WHEN '2' THEN 'Sudah Inspect' 
                        END AS status, keterangan, user_create AS 'Created BY',
                        created_at AS 'Created AT'
                        FROM
                        mst_material
                        WHERE
                        created_at BETWEEN CONCAT(:frdate, ' 00:00:00') AND CONCAT(:todate, ' 23:59:59')
                        AND status LIKE :status 
                        AND user_create LIKE :user_create
                        AND kode_baru_fg LIKE :kode_baru_fg
                        ORDER BY
                        created_at DESC;
                        "
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'report',
            'dmenu' => 'rp_mtr',
            'urut' => '2',
            'field' => 'date',
            'alias' => 'Date',
            'type' => 'date2',
            'validate' => 'nullable',
            'filter' => '1',
            'query' => ""
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'report',
            'dmenu' => 'rp_mtr',
            'urut' => '4',
            'field' => 'status',
            'alias' => 'Status',
            'type' => 'enum',
            'validate' => 'nullable',
            'filter' => '1',
            'query' => "SELECT DISTINCT  
                        status AS VALUE, 
                        CASE status 
                            WHEN '0' THEN 'Belum Upload' 
                            WHEN '1' THEN 'Sudah Upload' 
                            WHEN '2' THEN 'Sudah Inspect' 
                        END AS LABEL 
                        FROM mst_material ORDER BY status"
        ]);
        DB::table('sys_table')->insert([
            'gmenu' => 'report',
            'dmenu' => 'rp_mtr',
            'urut' => '5',
            'field' => 'user_create',
            'alias' => 'User Create',
            'type' => 'enum',
            'validate' => 'nullable',
            'filter' => '1',
            'query' => "SELECT  
    username AS value, 
    CONCAT(firstname, ' ', lastname) AS label 
FROM users;"
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'report',
            'dmenu' => 'rp_mtr',
            'urut' => '3',
            'field' => 'kode_baru_fg',
            'alias' => 'Kode Baru FG',
            'type' => 'string',
            'validate' => 'nullable',
            'filter' => '1',
            'query' => ""
        ]);
    }
}
