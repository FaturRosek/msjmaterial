<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class tabel_trs_material extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('sys_dmenu')->where(['dmenu' => '"tr_mtr"'])->delete();

        DB::table('sys_dmenu')->insert([
            [
                'gmenu' => 'transc',
                'dmenu' => 'tr_mtr',
                'urut' => 1,
                'name' => 'Master Material',
                'url' => 'tr_mtr',
                'icon' => 'ni-tv-2',
                'tabel' => 'mst_material',
                'layout' => 'manual'
            ],

        ]);
        DB::table('mst_mrp_controller')->delete();

        DB::table('mst_mrp_controller')->insert([
            ['mat_group' => 'BP', 'mrp_controller' => '1P0', 'deskripsi' => 'SFG JB Polypropyle'],
            ['mat_group' => 'BJ', 'mrp_controller' => '1P0', 'deskripsi' => 'SFG JB Polypropyle'],
            ['mat_group' => 'MB', 'mrp_controller' => '1P0', 'deskripsi' => 'SFG JB Polypropyle'],
            ['mat_group' => 'PL', 'mrp_controller' => '1P0', 'deskripsi' => 'SFG JB Polypropyle'],
            ['mat_group' => 'SS', 'mrp_controller' => '1P0', 'deskripsi' => 'SFG JB Polypropyle'],
            ['mat_group' => 'PA', 'mrp_controller' => '1P0', 'deskripsi' => 'SFG JB Polypropyle'],
            ['mat_group' => 'PB', 'mrp_controller' => '1P0', 'deskripsi' => 'SFG JB Polypropyle'],
            ['mat_group' => 'PP', 'mrp_controller' => '1P0', 'deskripsi' => 'SFG JB Polypropyle'],
            ['mat_group' => 'BS', 'mrp_controller' => '1PE', 'deskripsi' => 'SFG JB BICO–PP+PE'],
            ['mat_group' => 'PE', 'mrp_controller' => '1T0', 'deskripsi' => 'SFG JB Polyester'],
            ['mat_group' => 'BT', 'mrp_controller' => '1TE', 'deskripsi' => 'SFG JB BICO–PET+PE'],
            ['mat_group' => 'BP', 'mrp_controller' => '3P0', 'deskripsi' => 'FG Polypropyle'],
            ['mat_group' => 'BJ', 'mrp_controller' => '3P0', 'deskripsi' => 'FG Polypropyle'],
            ['mat_group' => 'MB', 'mrp_controller' => '3P0', 'deskripsi' => 'FG Polypropyle'],
            ['mat_group' => 'PL', 'mrp_controller' => '3P0', 'deskripsi' => 'FG Polypropyle'],
            ['mat_group' => 'SS', 'mrp_controller' => '3P0', 'deskripsi' => 'FG Polypropyle'],
            ['mat_group' => 'PA', 'mrp_controller' => '3P0', 'deskripsi' => 'FG Polypropyle'],
            ['mat_group' => 'PB', 'mrp_controller' => '3P0', 'deskripsi' => 'FG Polypropyle'],
            ['mat_group' => 'PP', 'mrp_controller' => '3P0', 'deskripsi' => 'FG Polypropyle'],
            ['mat_group' => 'BS', 'mrp_controller' => '3PE', 'deskripsi' => 'FG BICO–PP+PE'],
            ['mat_group' => 'PE', 'mrp_controller' => '3T0', 'deskripsi' => 'FG Polyester'],
            ['mat_group' => 'BT', 'mrp_controller' => '3TE', 'deskripsi' => 'FG BICO–PET+PE'],
        ]);

        DB::table('sys_enum')->where(['idenum' => 'mat_group'])->delete();
        DB::table('sys_enum')->where(['idenum' => 'mat_g1'])->delete();
        DB::table('sys_enum')->where(['idenum' => 'mat_g2'])->delete();
        DB::table('sys_enum')->where(['idenum' => 'mat_g3'])->delete();
        DB::table('sys_enum')->where(['idenum' => 'color'])->delete();
        DB::table('sys_enum')->where(['idenum' => 'product'])->delete();
        DB::table('sys_enum')->where(['idenum' => 'alt_uom'])->delete();
        DB::table('sys_enum')->where(['idenum' => 'division'])->delete();

        DB::table('sys_enum')->insert([
            ['idenum' => 'mat_group', 'value' => 'AF', 'name' => 'AF'],
            ['idenum' => 'mat_group', 'value' => 'BE', 'name' => 'PET CoPET'],
            ['idenum' => 'mat_group', 'value' => 'BJ', 'name' => 'Beli Jadi'],
            ['idenum' => 'mat_group', 'value' => 'BP', 'name' => 'Beli Jadi Proses'],
            ['idenum' => 'mat_group', 'value' => 'BS', 'name' => 'Bico Pp'],
            ['idenum' => 'mat_group', 'value' => 'BT', 'name' => 'Bico Pet'],
            ['idenum' => 'mat_group', 'value' => 'MB', 'name' => 'Meltblown'],
            ['idenum' => 'mat_group', 'value' => 'PA', 'name' => 'Absorbent'],
            ['idenum' => 'mat_group', 'value' => 'PB', 'name' => 'Sms'],
            ['idenum' => 'mat_group', 'value' => 'PE', 'name' => 'Chips Polyetylene'],
            ['idenum' => 'mat_group', 'value' => 'PL', 'name' => 'PLA'],
            ['idenum' => 'mat_group', 'value' => 'PP', 'name' => 'Chips Polypropylene'],
        ]);
        DB::table('sys_enum')->insert([
            ['idenum' => 'mat_g1', 'value' => '01', 'name' => 'Polypropylene'],
            ['idenum' => 'mat_g1', 'value' => '02', 'name' => 'Polyester'],
            ['idenum' => 'mat_g1', 'value' => '03', 'name' => 'Polyester + PE (Bi Component)'],
            ['idenum' => 'mat_g1', 'value' => '04', 'name' => 'PLA'],
            ['idenum' => 'mat_g1', 'value' => '05', 'name' => 'Polyethylene'],
            ['idenum' => 'mat_g1', 'value' => '06', 'name' => 'Polyester + CoPolyester (Bi Component)'],
        ]);

        DB::table('sys_enum')->insert([
            ['idenum' => 'mat_g2', 'value' => '103', 'name' => 'M L-03'],
            ['idenum' => 'mat_g2', 'value' => '105', 'name' => 'M L-05'],
            ['idenum' => 'mat_g2', 'value' => '111', 'name' => 'M L-11'],
            ['idenum' => 'mat_g2', 'value' => '201', 'name' => 'S L-01'],
            ['idenum' => 'mat_g2', 'value' => '202', 'name' => 'S L-02'],
            ['idenum' => 'mat_g2', 'value' => '206', 'name' => 'S L-06'],
            ['idenum' => 'mat_g2', 'value' => '208', 'name' => 'S L-08'],
            ['idenum' => 'mat_g2', 'value' => '210', 'name' => 'S L-10'],
            ['idenum' => 'mat_g2', 'value' => '215', 'name' => 'S L-15'],
            ['idenum' => 'mat_g2', 'value' => '309', 'name' => 'SSS L-09'],
            ['idenum' => 'mat_g2', 'value' => '407', 'name' => 'SSMMS L-07'],
            ['idenum' => 'mat_g2', 'value' => '412', 'name' => 'SSMMS L-12'],
            ['idenum' => 'mat_g2', 'value' => '501', 'name' => 'SAP-51 Jia De Li'],
            ['idenum' => 'mat_g2', 'value' => '502', 'name' => 'LC-52 Liquid Coating NDC NTH 2100'],
            ['idenum' => 'mat_g2', 'value' => '503', 'name' => 'U-53 Ultrasonic Dimple'],
            ['idenum' => 'mat_g2', 'value' => '504', 'name' => 'PC-54 Powder Coating (Scattering)'],
            ['idenum' => 'mat_g2', 'value' => '505', 'name' => '3D-55 Mesin 3D'],
            ['idenum' => 'mat_g2', 'value' => '999', 'name' => 'Trading'],
        ]);

        DB::table('sys_enum')->insert([
            ['idenum' => 'mat_g3', 'value' => '001', 'name' => 'Adult Diapers'],
            ['idenum' => 'mat_g3', 'value' => '002', 'name' => 'Agriculture'],
            ['idenum' => 'mat_g3', 'value' => '003', 'name' => 'Automotive'],
            ['idenum' => 'mat_g3', 'value' => '004', 'name' => 'Baby Diapers'],
            ['idenum' => 'mat_g3', 'value' => '005', 'name' => 'Bedding'],
            ['idenum' => 'mat_g3', 'value' => '006', 'name' => 'Bubble Packaging'],
            ['idenum' => 'mat_g3', 'value' => '007', 'name' => 'Cable Wrapping'],
            ['idenum' => 'mat_g3', 'value' => '008', 'name' => 'Car Battery'],
            ['idenum' => 'mat_g3', 'value' => '009', 'name' => 'Carpet Underlay'],
            ['idenum' => 'mat_g3', 'value' => '010', 'name' => 'CD Sleeve'],
            ['idenum' => 'mat_g3', 'value' => '011', 'name' => 'Disposable Underwear'],
            ['idenum' => 'mat_g3', 'value' => '012', 'name' => 'Ducting'],
            ['idenum' => 'mat_g3', 'value' => '013', 'name' => 'Filter'],
            ['idenum' => 'mat_g3', 'value' => '014', 'name' => 'Flooring'],
            ['idenum' => 'mat_g3', 'value' => '015', 'name' => 'Flower Wrapping'],
            ['idenum' => 'mat_g3', 'value' => '016', 'name' => 'Frost Cloth'],
            ['idenum' => 'mat_g3', 'value' => '017', 'name' => 'Furniture'],
            ['idenum' => 'mat_g3', 'value' => '018', 'name' => 'Geotextile'],
            ['idenum' => 'mat_g3', 'value' => '019', 'name' => 'Head Rest Cover'],
            ['idenum' => 'mat_g3', 'value' => '020', 'name' => 'House Wrapping'],
            ['idenum' => 'mat_g3', 'value' => '021', 'name' => 'Housing Application'],
            ['idenum' => 'mat_g3', 'value' => '022', 'name' => 'Lamination'],
            ['idenum' => 'mat_g3', 'value' => '023', 'name' => 'Laundry Cover'],
            ['idenum' => 'mat_g3', 'value' => '024', 'name' => 'Medical'],
            ['idenum' => 'mat_g3', 'value' => '025', 'name' => 'Needle Punch'],
            ['idenum' => 'mat_g3', 'value' => '026', 'name' => 'Oil Absorbent'],
            ['idenum' => 'mat_g3', 'value' => '027', 'name' => 'Packaging'],
            ['idenum' => 'mat_g3', 'value' => '028', 'name' => 'Pet Sheet'],
            ['idenum' => 'mat_g3', 'value' => '029', 'name' => 'Printing & Promotion'],
            ['idenum' => 'mat_g3', 'value' => '030', 'name' => 'Roofing'],
            ['idenum' => 'mat_g3', 'value' => '031', 'name' => 'Sanitary & Napkins'],
            ['idenum' => 'mat_g3', 'value' => '032', 'name' => 'Shopping Bag'],
            ['idenum' => 'mat_g3', 'value' => '033', 'name' => 'Surface Veil'],
            ['idenum' => 'mat_g3', 'value' => '034', 'name' => 'Shoes'],
            ['idenum' => 'mat_g3', 'value' => '035', 'name' => 'Tape'],
            ['idenum' => 'mat_g3', 'value' => '036', 'name' => 'Wallpaper'],
            ['idenum' => 'mat_g3', 'value' => '037', 'name' => 'Wipes'],
            ['idenum' => 'mat_g3', 'value' => '038', 'name' => 'Insulation'],
            ['idenum' => 'mat_g3', 'value' => '039', 'name' => 'Electronic'],
            ['idenum' => 'mat_g3', 'value' => '040', 'name' => 'Absorbent Material'],
            ['idenum' => 'mat_g3', 'value' => '041', 'name' => 'Off Cut'],
            ['idenum' => 'mat_g3', 'value' => '042', 'name' => 'Sample'],
            ['idenum' => 'mat_g3', 'value' => '043', 'name' => 'Old'],
            ['idenum' => 'mat_g3', 'value' => '044', 'name' => 'Textile'],
            ['idenum' => 'mat_g3', 'value' => '045', 'name' => 'Ocean Bound Plastic'],
            ['idenum' => 'mat_g3', 'value' => '046', 'name' => 'Weed Mat'],
            ['idenum' => 'mat_g3', 'value' => '047', 'name' => 'PVD'],
            ['idenum' => 'mat_g3', 'value' => '048', 'name' => 'Lining'],
            ['idenum' => 'mat_g3', 'value' => '049', 'name' => 'Spring Pocket'],
            ['idenum' => 'mat_g3', 'value' => '050', 'name' => 'Glass Wiper'],
            ['idenum' => 'mat_g3', 'value' => '051', 'name' => 'Backing'],
        ]);

        DB::table('sys_enum')->insert([
            ['idenum' => 'color', 'value' => 'A05', 'name' => 'GREY A05'],
            ['idenum' => 'color', 'value' => 'A07', 'name' => 'GREY A07'],
            ['idenum' => 'color', 'value' => 'A10', 'name' => 'GREY A10'],
            ['idenum' => 'color', 'value' => 'A15', 'name' => 'GREY A15'],
            ['idenum' => 'color', 'value' => 'A20', 'name' => 'GREY A20'],
            ['idenum' => 'color', 'value' => 'A21', 'name' => 'GREY A21'],
            ['idenum' => 'color', 'value' => 'A23', 'name' => 'GREY A23'],
            ['idenum' => 'color', 'value' => 'A25', 'name' => 'GREY A25'],
            ['idenum' => 'color', 'value' => 'A26', 'name' => 'GREY A26'],
            ['idenum' => 'color', 'value' => 'A30', 'name' => 'GREY A30'],
            ['idenum' => 'color', 'value' => 'A35', 'name' => 'GREY A35'],
            ['idenum' => 'color', 'value' => 'A40', 'name' => 'GREY A40'],
            ['idenum' => 'color', 'value' => 'A45', 'name' => 'GREY A45'],
            ['idenum' => 'color', 'value' => 'A50', 'name' => 'GREY A50'],
            ['idenum' => 'color', 'value' => 'A55', 'name' => 'GREY A55'],
            ['idenum' => 'color', 'value' => 'B09', 'name' => 'BLACK B09'],
            ['idenum' => 'color', 'value' => 'B07', 'name' => 'BLACK B07'],
            ['idenum' => 'color', 'value' => 'B10', 'name' => 'BLACK B10'],
            ['idenum' => 'color', 'value' => 'B12', 'name' => 'BLACK B12'],
            ['idenum' => 'color', 'value' => 'G01', 'name' => 'GREEN G01'],
            ['idenum' => 'color', 'value' => 'G02', 'name' => 'GREEN G02'],
            ['idenum' => 'color', 'value' => 'G03', 'name' => 'GREEN G03'],
            ['idenum' => 'color', 'value' => 'G10', 'name' => 'GREEN G10'],
            ['idenum' => 'color', 'value' => 'G12', 'name' => 'GREEN G12'],
            ['idenum' => 'color', 'value' => 'G15', 'name' => 'GREEN G15'],
            ['idenum' => 'color', 'value' => 'G17', 'name' => 'GREEN G17'],
            ['idenum' => 'color', 'value' => 'G25', 'name' => 'GREEN G25'],
            ['idenum' => 'color', 'value' => 'I07', 'name' => 'INDIGO I07'],
            ['idenum' => 'color', 'value' => 'I10', 'name' => 'INDIGO I10'],
            ['idenum' => 'color', 'value' => 'I20', 'name' => 'INDIGO I20'],
            ['idenum' => 'color', 'value' => 'L10', 'name' => 'LIME L10'],
            ['idenum' => 'color', 'value' => 'L15', 'name' => 'LIME L15'],
            ['idenum' => 'color', 'value' => 'N10', 'name' => 'BROWN N10'],
            ['idenum' => 'color', 'value' => 'N15', 'name' => 'BROWN N15'],
            ['idenum' => 'color', 'value' => 'N16', 'name' => 'BROWN N16'],
            ['idenum' => 'color', 'value' => 'N17', 'name' => 'BROWN N17'],
            ['idenum' => 'color', 'value' => 'N18', 'name' => 'BROWN N18'],
            ['idenum' => 'color', 'value' => 'N19', 'name' => 'BROWN N19'],
            ['idenum' => 'color', 'value' => 'N20', 'name' => 'BROWN N20'],
            ['idenum' => 'color', 'value' => 'N23', 'name' => 'BROWN N23'],
            ['idenum' => 'color', 'value' => 'N25', 'name' => 'BROWN N25'],
            ['idenum' => 'color', 'value' => 'O10', 'name' => 'ORANGE O10'],
            ['idenum' => 'color', 'value' => 'O15', 'name' => 'ORANGE O15'],
            ['idenum' => 'color', 'value' => 'O20', 'name' => 'ORANGE O20'],
            ['idenum' => 'color', 'value' => 'O30', 'name' => 'ORANGE O30'],
            ['idenum' => 'color', 'value' => 'P05', 'name' => 'PINK P05'],
            ['idenum' => 'color', 'value' => 'P10', 'name' => 'PINK P10'],
            ['idenum' => 'color', 'value' => 'P11', 'name' => 'PINK P11'],
            ['idenum' => 'color', 'value' => 'P12', 'name' => 'PINK P12'],
            ['idenum' => 'color', 'value' => 'P13', 'name' => 'PINK P13'],
            ['idenum' => 'color', 'value' => 'P15', 'name' => 'PINK P15'],
            ['idenum' => 'color', 'value' => 'P17', 'name' => 'PINK P17'],
            ['idenum' => 'color', 'value' => 'P25', 'name' => 'PINK P25'],
            ['idenum' => 'color', 'value' => 'R10', 'name' => 'RED R10'],
            ['idenum' => 'color', 'value' => 'R15', 'name' => 'RED R15'],
            ['idenum' => 'color', 'value' => 'R20', 'name' => 'RED R20'],
            ['idenum' => 'color', 'value' => 'R24', 'name' => 'RED R24'],
            ['idenum' => 'color', 'value' => 'R25', 'name' => 'RED R25'],
            ['idenum' => 'color', 'value' => 'R35', 'name' => 'RED R35'],
            ['idenum' => 'color', 'value' => 'T05', 'name' => 'TOSCA T05'],
            ['idenum' => 'color', 'value' => 'T10', 'name' => 'TOSCA T10'],
            ['idenum' => 'color', 'value' => 'T12', 'name' => 'TOSCA T12'],
            ['idenum' => 'color', 'value' => 'T15', 'name' => 'TOSCA T15'],
            ['idenum' => 'color', 'value' => 'T20', 'name' => 'TOSCA T20'],
            ['idenum' => 'color', 'value' => 'T25', 'name' => 'TOSCA T25'],
            ['idenum' => 'color', 'value' => 'U08', 'name' => 'BLUE U08'],
            ['idenum' => 'color', 'value' => 'U10', 'name' => 'BLUE U10'],
            ['idenum' => 'color', 'value' => 'U13', 'name' => 'BLUE U13'],
            ['idenum' => 'color', 'value' => 'U15', 'name' => 'BLUE U15'],
            ['idenum' => 'color', 'value' => 'U17', 'name' => 'BLUE U17'],
            ['idenum' => 'color', 'value' => 'U18', 'name' => 'BLUE U18'],
            ['idenum' => 'color', 'value' => 'U19', 'name' => 'BLUE U19'],
            ['idenum' => 'color', 'value' => 'U20', 'name' => 'BLUE U20'],
            ['idenum' => 'color', 'value' => 'U23', 'name' => 'BLUE U23'],
            ['idenum' => 'color', 'value' => 'U25', 'name' => 'BLUE U25'],
            ['idenum' => 'color', 'value' => 'U30', 'name' => 'BLUE U30'],
            ['idenum' => 'color', 'value' => 'V03', 'name' => 'PURPLE V03'],
            ['idenum' => 'color', 'value' => 'V10', 'name' => 'PURPLE V10'],
            ['idenum' => 'color', 'value' => 'V15', 'name' => 'PURPLE V15'],
            ['idenum' => 'color', 'value' => 'W10', 'name' => 'WHITE W10'],
            ['idenum' => 'color', 'value' => 'W15', 'name' => 'WHITE W15'],
            ['idenum' => 'color', 'value' => 'W20', 'name' => 'WHITE W20'],
            ['idenum' => 'color', 'value' => 'Y10', 'name' => 'YELLOW Y10'],
            ['idenum' => 'color', 'value' => 'Y15', 'name' => 'YELLOW Y15'],
            ['idenum' => 'color', 'value' => 'Y20', 'name' => 'YELLOW Y20'],
            ['idenum' => 'color', 'value' => 'Y22', 'name' => 'YELLOW Y22'],
            ['idenum' => 'color', 'value' => 'Y25', 'name' => 'YELLOW Y25'],
            ['idenum' => 'color', 'value' => 'Z10', 'name' => 'TRANSISI Z10'],
        ]);

        DB::table('sys_enum')->insert([
            ['idenum' => 'product', 'value' => '001', 'name' => 'ABSORBENT'],
            ['idenum' => 'product', 'value' => '002', 'name' => 'AIRLAID'],
            ['idenum' => 'product', 'value' => '003', 'name' => 'BICO PET SPUNBOND'],
            ['idenum' => 'product', 'value' => '004', 'name' => 'BICO SPUNBOND'],
            ['idenum' => 'product', 'value' => '005', 'name' => 'CMP SPUNBOND'],
            ['idenum' => 'product', 'value' => '006', 'name' => 'MB MELTBLOWN'],
            ['idenum' => 'product', 'value' => '007', 'name' => 'NEEDLE PUNCH'],
            ['idenum' => 'product', 'value' => '008', 'name' => 'PA ABSORBENT'],
            ['idenum' => 'product', 'value' => '009', 'name' => 'PE SPUNBOND'],
            ['idenum' => 'product', 'value' => '010', 'name' => 'PET SPUNBOND'],
            ['idenum' => 'product', 'value' => '011', 'name' => 'PLA SPUNBOND'],
            ['idenum' => 'product', 'value' => '012', 'name' => 'PP MELTBLOWN'],
            ['idenum' => 'product', 'value' => '013', 'name' => 'PP SPUNBOND'],
            ['idenum' => 'product', 'value' => '014', 'name' => 'SAP SHEET'],
            ['idenum' => 'product', 'value' => '015', 'name' => 'SM SPUNBOND'],
        ]);
        DB::table('sys_enum')->insert([
            ['idenum' => 'alt_uom', 'value' => 'ROL', 'name' => 'ROL'],
            ['idenum' => 'alt_uom', 'value' => 'BAL', 'name' => 'BAL'],
            ['idenum' => 'alt_uom', 'value' => 'BOX', 'name' => 'BOX'],
            ['idenum' => 'alt_uom', 'value' => 'PAL', 'name' => 'PAL'],
            ['idenum' => 'alt_uom', 'value' => 'CAS', 'name' => 'CAS'],
        ]);

        DB::table('sys_enum')->insert([
            ['idenum' => 'division', 'value' => '10', 'name' => 'Meltblown'],
            ['idenum' => 'division', 'value' => '20', 'name' => 'Spunbond'],
        ]);

        DB::table('sys_roles')->where(['idroles' => 'userss'])->delete();
        DB::table('sys_roles')->where(['idroles' => 'qcntrl'])->delete();
        DB::table('sys_roles')->where(['idroles' => 'msjits'])->delete();
        DB::table('sys_roles')->insert([
            ['idroles' => 'userss', 'name' => 'User', 'description' => 'User'],
            ['idroles' => 'qcntrl', 'name' => 'QC', 'description' => 'Quality Control'],
            ['idroles' => 'msjits', 'name' => 'IT', 'description' => 'Information Technology']
        ]);

        DB::table('users')->where(['idroles' => 'userss'])->delete();
        DB::table('users')->where(['idroles' => 'qcntrl'])->delete();
        DB::table('users')->where(['idroles' => 'msjits'])->delete();
        DB::table('users')->insert([
            [
                'username' => 'msjqc',
                'firstname' => 'MSJQC',
                'lastname' => 'QC',
                'email' => 'msjqc@spunindo.com',
                'password' => bcrypt('Msjmat123.'),
                'idroles' => 'qcntrl'
            ],
            [
                'username' => 'msjusr',
                'firstname' => 'MSJUSR',
                'lastname' => 'USR',
                'email' => 'msjusr@spunindo.com',
                'password' => bcrypt('Msjmat123.'),
                'idroles' => 'userss'
            ],
            [
                'username' => 'msjits',
                'firstname' => 'MSJIT',
                'lastname' => 'IT',
                'email' => 'msjits@spunindo.com',
                'password' => bcrypt('Msjmat123.'),
                'idroles' => 'msjits'
            ]
        ]);


        DB::table('sys_auth')->where(['dmenu' => 'tr_mtr'])->delete();
        DB::table('sys_auth')->where(['dmenu' => 'rp_mtr'])->delete();
        DB::table('sys_auth')->insert([
            'idroles' => 'admins',
            'dmenu' => 'usrmnl',
            'gmenu' => 'blankx',
            'add' => '1',
            'edit' => '1',
            'delete' => '1'
        ],);
        DB::table('sys_auth')->insert([
            'idroles' => 'userss',
            'dmenu' => 'usrmnl',
            'gmenu' => 'blankx',
            'add' => '1',
            'edit' => '1',
            'delete' => '1'
        ],);
        DB::table('sys_auth')->insert([
            'idroles' => 'msjits',
            'dmenu' => 'usrmnl',
            'gmenu' => 'blankx',
            'add' => '1',
            'edit' => '1',
            'delete' => '1'
        ],);
        DB::table('sys_auth')->insert([
            'idroles' => 'qcntrl',
            'dmenu' => 'usrmnl',
            'gmenu' => 'blankx',
            'add' => '1',
            'edit' => '1',
            'delete' => '1'
        ],);
        DB::table('sys_auth')->insert([

            [
                'idroles' => 'admins',
                'dmenu' => 'rp_mtr',
                'gmenu' => 'report',
                'add' => '1',
                'edit' => '1',
                'delete' => '1',
                'approval' => '1',
                'value' => '1',
                'print' => '1',
                'excel' => '1',
                'pdf' => '1',
                'rules' => '0',
                'isactive' => '1',
            ],
            [
                'idroles' => 'msjits',
                'dmenu' => 'rp_mtr',
                'gmenu' => 'report',
                'add' => '1',
                'edit' => '1',
                'delete' => '1',
                'approval' => '1',
                'value' => '1',
                'print' => '1',
                'excel' => '1',
                'pdf' => '1',
                'rules' => '0',
                'isactive' => '1',
            ],
            [
                'idroles' => 'qcntrl',
                'dmenu' => 'rp_mtr',
                'gmenu' => 'report',
                'add' => '1',
                'edit' => '1',
                'delete' => '1',
                'approval' => '1',
                'value' => '1',
                'print' => '1',
                'excel' => '1',
                'pdf' => '1',
                'rules' => '0',
                'isactive' => '1',
            ],
            [
                'idroles' => 'userss',
                'dmenu' => 'rp_mtr',
                'gmenu' => 'report',
                'add' => '1',
                'edit' => '1',
                'delete' => '1',
                'approval' => '1',
                'value' => '1',
                'print' => '1',
                'excel' => '1',
                'pdf' => '1',
                'rules' => '0',
                'isactive' => '1',
            ],
            [
                'idroles' => 'admins',
                'dmenu' => 'tr_mtr',
                'gmenu' => 'transc',
                'add' => '1',
                'edit' => '1',
                'delete' => '1',
                'approval' => '1',
                'value' => '1',
                'print' => '1',
                'excel' => '1',
                'pdf' => '1',
                'rules' => '0',
                'isactive' => '1',
            ],
            [
                'idroles' => 'msjits',
                'dmenu' => 'tr_mtr',
                'gmenu' => 'transc',
                'add' => '0',
                'edit' => '0',
                'delete' => '0',
                'approval' => '0',
                'value' => '0',
                'print' => '1',
                'excel' => '0',
                'pdf' => '0',
                'rules' => '0',
                'isactive' => '1',
            ],
            [
                'idroles' => 'qcntrl',
                'dmenu' => 'tr_mtr',
                'gmenu' => 'transc',
                'add' => '0',
                'edit' => '0',
                'delete' => '0',
                'approval' => '0',
                'value' => '0',
                'print' => '1',
                'excel' => '0',
                'pdf' => '0',
                'rules' => '0',
                'isactive' => '1',
            ],
            [
                'idroles' => 'userss',
                'dmenu' => 'tr_mtr',
                'gmenu' => 'transc',
                'add' => '1',
                'edit' => '1',
                'delete' => '1',
                'approval' => '0',
                'value' => '0',
                'print' => '0',
                'excel' => '0',
                'pdf' => '0',
                'rules' => '0',
                'isactive' => '1',
            ]
        ]);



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
        // status
        DB::table('sys_table')->insert([
            'gmenu' => 'transc',
            'dmenu' => 'tr_mtr',
            'urut' => '13',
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
            'show' => '0',
            'query' => ''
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
        DB::table('sys_table')->insert([
            'gmenu' => 'transc',
            'dmenu' => 'tr_mtr',
            'urut' => '14',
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
            'urut' => '15',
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
    }
}
