<?php

namespace App\Http\Controllers;

use App\Helpers\Format_Helper;
use App\Helpers\Function_Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class TrmmatController extends Controller
{

    public function index($data)
    {
        // function helper
        $data['format'] = new Format_Helper;
        //list data table
        $data['table_header'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'list' => '1'])->orderBy('urut')->get();
        $data['table_primary'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'primary' => '1'])->orderBy('urut')->get();


        //check athorization access rules
        if ($data['authorize']->rules == '1') {
            $data['table_detail'] = DB::table($data['tabel'])->where('rules', session('user')->idroles)->get();
        } else {
            if ($data['authorize']->idroles == 'admins') {
                $data['table_detail'] = DB::table('mst_material as m')
                    ->join('sys_enum', function ($join) {
                        $join->on('m.status', '=', 'sys_enum.value')
                            ->where('sys_enum.idenum', '=', 'status_mat')
                            ->where('sys_enum.isactive', '=', '1');
                    })
                    ->select(
                        'm.*',
                        'sys_enum.name as status_name',
                        DB::raw('(SELECT name FROM sys_enum WHERE value = SUBSTRING(m.kode_baru_fg, 12, 3) AND idenum = "color" LIMIT 1) AS color'),
                        DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "1%" LIMIT 1) AS sfg_mrp_controller'),
                        DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "3%" LIMIT 1) AS fg_mrp_controller')
                    )
                    ->get();
                $data['unmatched_colors'] = $data['table_detail']->filter(function ($item) {
                    return empty($item->color_code);
                })->count();
            } else if ($data['authorize']->idroles == 'qcntrl') {
                $data['table_detail'] = DB::table('mst_material as m')
                    ->join('sys_enum', function ($join) {
                        $join->on('m.status', '=', 'sys_enum.value')
                            ->where('sys_enum.idenum', '=', 'status_mat')
                            ->where('sys_enum.isactive', '=', '1');
                    })
                    ->select(
                        'm.*',
                        'sys_enum.name as status_name',
                        DB::raw('(SELECT name FROM sys_enum WHERE value = SUBSTRING(m.kode_baru_fg, 12, 3) AND idenum = "color" LIMIT 1) AS color'),
                        DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "1%" LIMIT 1) AS sfg_mrp_controller'),
                        DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "3%" LIMIT 1) AS fg_mrp_controller')
                    )->where('status', '1')->get();

                $data['unmatched_colors'] = $data['table_detail']->filter(function ($item) {
                    return empty($item->color_code);
                })->count();
            } else {
                $data['table_detail'] = DB::table('mst_material as m')
                    ->join('sys_enum', function ($join) {
                        $join->on('m.status', '=', 'sys_enum.value')
                            ->where('sys_enum.idenum', '=', 'status_mat')
                            ->where('sys_enum.isactive', '=', '1');
                    })
                    ->select(
                        'm.*',
                        'sys_enum.name as status_name',
                        DB::raw('(SELECT name FROM sys_enum WHERE value = SUBSTRING(m.kode_baru_fg, 12, 3) AND idenum = "color" LIMIT 1) AS color'),
                        DB::raw('(SELECT value FROM sys_enum WHERE value = SUBSTRING(m.kode_baru_fg, 12, 3) AND idenum = "color" LIMIT 1) AS color_code'),
                        DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "1%" LIMIT 1) AS sfg_mrp_controller'),
                        DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "3%" LIMIT 1) AS fg_mrp_controller')
                    )->whereIn('status', ['0', '3'])
                    // ->where('m.user_create', session('username'))
                    ->get();

                $data['unmatched_colors'] = $data['table_detail']->filter(function ($item) {
                    return empty($item->color_code);
                })->count();

                // dd($data['unmatched_colors']);
            }
        }



        // check data table primary
        if ($data['table_primary']) {
            // return page menu
            return view($data['url'], $data);
        } else {
            //if not exist
            $data['url_menu'] = 'error';
            $data['title_group'] = 'Error';
            $data['title_menu'] = 'Error';
            $data['errorpages'] = 'Not Found!';
            //return error page
            return view("pages.errorpages", $data);
        }
    }

    public function add($data)
    {
        // function helper
        $syslog = new Function_Helper;
        //list data table
        $data['table_primary'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'primary' => '1'])->orderBy('urut')->get();
        $data['table_header'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'show' => '1'])->orderBy('urut')->get();
        $data['table_detail'] = DB::table('mst_material as m')
            ->select(
                'm.*',
                DB::raw('(SELECT name FROM sys_enum WHERE value = SUBSTRING(m.kode_baru_fg, 12, 3) AND idenum = "color" LIMIT 1) AS color'),
                DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "1%" LIMIT 1) AS sfg_mrp_controller'),
                DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "3%" LIMIT 1) AS fg_mrp_controller')
            )
            ->whereIn('status', ['0', '3'])
            ->get();

        $data['matgrup'] = DB::table('sys_enum')->where('idenum', 'idmatgrup')->get();
        $data['prodname'] = DB::table('sys_enum')->where('idenum', 'prodname')->get();
        $data['idmatgroup'] = DB::table('sys_enum')->where('idenum', 'mat_group')->where('isactive', '1')->get();
        $data['product'] = DB::table('sys_enum')->where('idenum', 'product')->where('isactive', '1')->get();
        $data['division'] = DB::table('sys_enum')->where('idenum', 'division')->where('isactive', '1')->get();
        $data['mat_g1'] = DB::table('sys_enum')->where('idenum', 'mat_g1')->where('isactive', '1')->get();
        $data['mat_g2'] = DB::table('sys_enum')->where('idenum', 'mat_g2')->where('isactive', '1')->get();
        $data['mat_g3'] = DB::table('sys_enum')->where('idenum', 'mat_g3')->where('isactive', '1')->get();
        $data['alt_uom'] = DB::table('sys_enum')->where('idenum', 'alt_uom')->where('isactive', '1')->get();
        $data['status_mat'] = DB::table('sys_enum')->where('idenum', 'status_mat')->where('isactive', '1')->get();
        $data['length'] = DB::table('mst_length')->where('isactive', '1')->get();






        //inputan
        $data['matGroup'] = DB::table('sys_enum')->where('idenum', 'mat_group')->get();
        $data['prodName'] = DB::table('sys_enum')->where('idenum', 'product')->get();
        $data['div'] = DB::table('sys_enum')->where('idenum', 'division')->get();
        $data['matG1'] = DB::table('sys_enum')->where('idenum', 'mat_g1')->get();
        $data['matG2'] = DB::table('sys_enum')->where('idenum', 'mat_g2')->get();
        $data['matG3'] = DB::table('sys_enum')->where('idenum', 'mat_g3')->get();
        $data['uom'] = DB::table('sys_enum')->where('idenum', 'alt_uom')->get();
        $data['status_mat'] = DB::table('sys_enum')->where('idenum', 'status_mat')->get();

        // dd($data['matgrup']);
        //check athorization access add
        if ($data['authorize']->add == '1') {
            // return page menu
            return view($data['url'], $data);
        } else {
            //if not athorize
            $data['url_menu'] = $data['url_menu'];
            $data['title_group'] = 'Error';
            $data['title_menu'] = 'Error';
            $data['errorpages'] = 'Not Authorized!';
            //insert log
            $syslog->log_insert('E', $data['url_menu'], 'Not Authorized!' . ' - Add -' . $data['url_menu'], '0');
            //return error page
            return view("pages.errorpages", $data);
        }
    }


    public function store($data)
    {
        $insert_data = false;
        $syslog = new Function_Helper;
        $onesignal = new \App\Helpers\OneSignal_Helper;

        $kodeBaru = request()->input('kode_baru_fg', []);
        $idMatGrup = request()->input('id_mat_group', []);
        $customer = request()->input('customer', []);
        $product_name = request()->input('product_name', []);
        $division = request()->input('division', []);
        $mat_g1 = request()->input('mat_g1', []);
        $mat_g2 = request()->input('mat_g2', []);
        $mat_g3 = request()->input('mat_g3', []);
        $length = request()->input('length', []);
        $uom = request()->input('alt_uom', []);
        $width = request()->input('width', []);
        $weight = request()->input('weight', []);
        $top_load = request()->input('top_load', []);
        $keterangan = request()->input('keterangan', []);

        $jmlItem = count($kodeBaru);

        $insertedMaterials = [];

        for ($i = 0; $i < $jmlItem; $i++) {
            DB::table('mst_material')->insert([
                'kode_baru_fg' => $kodeBaru[$i],
                'id_mat_group' => $idMatGrup[$i],
                'customer' => strtoupper($customer[$i]),
                'product_name' => $product_name[$i],
                'division' => $division[$i],
                'mat_g1' => $mat_g1[$i],
                'mat_g2' => $mat_g2[$i],
                'mat_g3' => $mat_g3[$i],
                'keterangan' => $keterangan[$i],
                'length' => $length[$i],
                'width' => $width[$i],
                'weight' => $weight[$i],
                'alt_uom' => $uom[$i],
                'top_load' => $top_load[$i],
                'user_create' => session('username'),
                'status' => '0'
            ]);

            $insertedMaterials[] = [
                'code' => $kodeBaru[$i],
                'customer' => strtoupper($customer[$i]),
                'product' => $product_name[$i]
            ];

            $insert_data = true;
        }

        //check insert
        if ($insert_data) {
            //insert sys_log
            $syslog->log_insert('C', $data['dmenu'], 'Created : ' . $jmlItem . ' Material(s)', '1');
            $username = session('username') ?? 'User';

            if ($jmlItem === 1) {
                $title = 'Material Baru Diinputkan';
                $message = "Material '{$insertedMaterials[0]['product']}' ({$insertedMaterials[0]['code']}) telah diinputkan oleh {$username}";
            } else {
                $title = "{$jmlItem} Material Baru Diinputkan";
                $materialList = array_slice($insertedMaterials, 0, 3);
                $preview = implode(', ', array_map(function ($m) {
                    return $m['code'];
                }, $materialList));

                if ($jmlItem > 3) {
                    $preview .= ", dan " . ($jmlItem - 3) . " lainnya";
                }

                $message = "{$jmlItem} material baru telah diinputkan oleh {$username}: {$preview}";
            }

            // Send notification
            $notificationResult = $onesignal->sendNotificationByRole(
                'msjits',
                $title,
                $message,
                [
                    'type' => 'new_materials',
                    'count' => $jmlItem,
                    'materials' => $insertedMaterials,
                    'created_by' => $username,
                    'url' => url($data['url_menu'])
                ]
            );

            if ($notificationResult['success']) {
                logger()->info('Multiple materials notification sent', [
                    'count' => $jmlItem,
                    'created_by' => $username,
                    'notification_id' => $notificationResult['data']['id'] ?? null
                ]);
            }

            // Set a session message
            Session::flash('message', 'Tambah ' . $jmlItem . ' Data Berhasil!');
            Session::flash('class', 'success');

            // return page menu
            return redirect($data['url_menu'])->with($data);
        } else {
            //insert sys_log
            $syslog->log_insert('E', $data['dmenu'], 'Create Error', '0');

            // Set a session message
            Session::flash('message', 'Tambah Data Gagal!');
            Session::flash('class', 'danger');

            // return page menu
            return redirect($data['url_menu'])->with($data);
        }
    }
}
