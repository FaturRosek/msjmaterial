<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class tabel_rpt_obat extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sys_table')->where(['gmenu' => 'report', 'dmenu' => 'robatx'])->delete();

        DB::table('sys_table')->insert([
            'gmenu' => 'report',
            'dmenu' => 'robatx',
            'urut' => '1',
            'field' => 'query',
            'type' => 'report',
            'query' => "SELECT A.IDOBAT, B.IMAGE AS 'IMG_WARNA', B.NAMA AS 'JENIS', A.NAMA, A.KEMASAN, A.IMAGE AS 'IMG_IMAGE', CASE WHEN A.isactive = '1' THEN 'Active' ELSE 'Not Active' END AS 'STATUS', A.EXPIRED AS 'CDT30_EXPIRED', A.ISACTIVE FROM mst_obat A LEFT OUTER JOIN mst_jenis B ON B.idjenis = A.jenis WHERE A.idobat LIKE :idobat AND A.nama LIKE :nama AND A.isactive LIKE :isactive AND B.idjenis LIKE :idjenis AND (A.expired <= :expired OR (A.expired BETWEEN :frdate AND :todate)) AND A.rules LIKE :rules"
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'report',
            'dmenu' => 'robatx',
            'urut' => '2',
            'field' => 'date',
            'alias' => 'Expired',
            'type' => 'date2',
            'validate' => 'nullable',
            'filter' => '1',
            'query' => ""
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'report',
            'dmenu' => 'robatx',
            'urut' => '3',
            'field' => 'idobat',
            'alias' => 'Kode Obat',
            'type' => 'string',
            'length' => '6',
            'validate' => 'max:6',
            'filter' => '1',
            'query' => "",
            'class' => 'upper'
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'report',
            'dmenu' => 'robatx',
            'urut' => '4',
            'field' => 'nama',
            'alias' => 'Nama Obat',
            'type' => 'string',
            'length' => '50',
            'validate' => 'max:50',
            'filter' => '1',
            'query' => '',
            'class' => 'upper'
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'report',
            'dmenu' => 'robatx',
            'urut' => '5',
            'field' => 'idjenis',
            'alias' => 'Jenis Obat',
            'type' => 'enum',
            'length' => '2',
            'validate' => 'max:2',
            'filter' => '1',
            'query' => "select idjenis, nama from mst_jenis where isactive = '1'"
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'report',
            'dmenu' => 'robatx',
            'urut' => '6',
            'field' => 'isactive',
            'alias' => 'isactive',
            'type' => 'enum',
            'length' => '1',
            'validate' => 'max:1',
            'filter' => '1',
            'class' => 'filter',
            'query' => "select value, name from sys_enum where idenum = 'isactive' and isactive = '1'"
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'report',
            'dmenu' => 'robatx',
            'urut' => '7',
            'field' => 'expired',
            'alias' => 'Expired',
            'type' => 'date',
            'validate' => 'nullable',
            'filter' => '1',
            'query' => ""
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'report',
            'dmenu' => 'robatx',
            'urut' => '8',
            'field' => 'rules',
            'alias' => 'Rules',
            'type' => 'hidden',
            'validate' => 'nullable',
            'filter' => '1',
            'query' => ""
        ]);
    }
}
