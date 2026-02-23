<?php

namespace App\Http\Controllers;

use App\Helpers\Format_Helper;
use App\Helpers\Function_Helper;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;


class Tr_mtrController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index($data)
    {
        $data['format'] = new Format_Helper;
        $data['table_header'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'list' => '1'])->orderBy('urut')->get();
        $data['table_primary'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'primary' => '1'])->orderBy('urut')->get();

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
                        'm.status as status_value',
                        'sys_enum.name as status_name',
                        DB::raw('(SELECT name FROM sys_enum WHERE value = SUBSTRING(m.kode_baru_fg, 12, 3) AND idenum = "color" LIMIT 1) AS color'),
                        DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "1%" LIMIT 1) AS sfg_mrp_controller'),
                        DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "3%" LIMIT 1) AS fg_mrp_controller')
                    )
                    ->orderBy('m.created_at', 'desc')
                    ->get();
            } else if ($data['authorize']->idroles == 'qcntrl') {
                $data['table_detail'] = DB::table('mst_material as m')
                    ->join('sys_enum', function ($join) {
                        $join->on('m.status', '=', 'sys_enum.value')
                            ->where('sys_enum.idenum', '=', 'status_mat')
                            ->where('sys_enum.isactive', '=', '1');
                    })
                    ->select(
                        'm.*',
                        'm.status as status_value',
                        'sys_enum.name as status_name',
                        DB::raw('(SELECT name FROM sys_enum WHERE value = SUBSTRING(m.kode_baru_fg, 12, 3) AND idenum = "color" LIMIT 1) AS color'),
                        DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "1%" LIMIT 1) AS sfg_mrp_controller'),
                        DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "3%" LIMIT 1) AS fg_mrp_controller')
                    )
                    ->where('m.status', '1')
                    ->get();
            } else if ($data['authorize']->idroles == 'msjits') {
                $data['table_detail'] = DB::table('mst_material as m')
                    ->join('sys_enum', function ($join) {
                        $join->on('m.status', '=', 'sys_enum.value')
                            ->where('sys_enum.idenum', '=', 'status_mat')
                            ->where('sys_enum.isactive', '=', '1');
                    })
                    ->select(
                        'm.*',
                        'm.status as status_value',
                        'sys_enum.name as status_name',
                        DB::raw('(SELECT name FROM sys_enum WHERE value = SUBSTRING(m.kode_baru_fg, 12, 3) AND idenum = "color" LIMIT 1) AS color'),
                        DB::raw('(SELECT value FROM sys_enum WHERE value = SUBSTRING(m.kode_baru_fg, 12, 3) AND idenum = "color" LIMIT 1) AS color_code'),
                        DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "1%" LIMIT 1) AS sfg_mrp_controller'),
                        DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "3%" LIMIT 1) AS fg_mrp_controller')
                    )
                    ->whereIn('m.status', ['0', '3'])
                    ->get();
            } else {
                $data['table_detail'] = DB::table('mst_material as m')
                    ->join('sys_enum', function ($join) {
                        $join->on('m.status', '=', 'sys_enum.value')
                            ->where('sys_enum.idenum', '=', 'status_mat')
                            ->where('sys_enum.isactive', '=', '1');
                    })
                    ->select(
                        'm.*',
                        'm.status as status_value',
                        'sys_enum.name as status_name',
                        DB::raw('(SELECT name FROM sys_enum WHERE value = SUBSTRING(m.kode_baru_fg, 12, 3) AND idenum = "color" LIMIT 1) AS color'),
                        DB::raw('(SELECT value FROM sys_enum WHERE value = SUBSTRING(m.kode_baru_fg, 12, 3) AND idenum = "color" LIMIT 1) AS color_code'),
                        DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "1%" LIMIT 1) AS sfg_mrp_controller'),
                        DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "3%" LIMIT 1) AS fg_mrp_controller')
                    )
                    ->whereIn('m.status', ['0', '3'])
                    ->orderBy('m.created_at', 'desc')
                    // ->where('m.user_create', session('username'))
                    ->get();
            }

            $data['unmatched_colors'] = $data['table_detail']->filter(function ($item) {
                return empty($item->color_code);
            })->count();
        }

        if ($data['table_primary']) {
            return view($data['url'], $data);
        } else {
            $data['url_menu'] = 'error';
            $data['title_group'] = 'Error';
            $data['title_menu'] = 'Error';
            $data['errorpages'] = 'Not Found!';
            return view("pages.errorpages", $data);
        }
    }
    /**
     * Display the specified resource.
     */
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
                'm.status as status_value',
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
    /**aa
     * Store a newly created resource in storage.
     */

    public function store($data)
    {
        // function helper
        $data['format'] = new Format_Helper;
        $syslog = new Function_Helper;
        $onesignal = new \App\Helpers\OneSignal_Helper;

        //list data table
        $data['table_header'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'show' => '1'])->orderBy('urut')->get();
        $data['table_primary'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'primary' => '1'])->orderBy('urut')->get();
        $sys_id = DB::table('sys_id')->where('dmenu', $data['dmenu'])->where('isactive', '1')->orderBy('urut', 'ASC')->first();

        //cek data primary key
        $wherekey = [];
        $idtrans = '';
        foreach ($data['table_primary'] as $key) {
            $wherekey[$key->field] = request()->{$key->field};
            $idtrans = ($idtrans == '') ? $idtrans = request()->{$key->field} : $idtrans . ',' . request()->{$key->field};
        }
        $data_key = DB::table($data['tabel'])->where($wherekey)->first();

        //get data validate
        foreach (
            $data['table_header']->map(function ($item) {
                return (array) $item;
            }) as $item
        ) {
            $primary = false;
            $generateid = false;
            foreach ($data['table_primary'] as $p) {
                $primary == false
                    ? ($p->field == $item['field']
                        ? ($primary = true)
                        : ($primary = false))
                    : '';
                $generateid == false
                    ? ($p->generateid != ''
                        ? ($generateid = true)
                        : ($generateid = false))
                    : '';
            }
            if ($primary  && $sys_id) {
                $validate[$item['field']] = '';
            } elseif ($primary && !$data_key) {
                $validate[$item['field']] = '';
            } else {
                $validate[$item['field']] = $item['validate'];
            }
        }

        //validasi data
        $attributes = request()->validate(
            $validate,
            [
                'required' => ':attribute tidak boleh kosong',
                'unique' => ':attribute sudah ada',
                'min' => ':attribute minimal :min karakter',
                'max' => ':attribute maksimal :max karakter',
                'email' => 'format :attribute salah',
                'mimes' => ':attribute format harus :values',
                'between' => ':attribute diisi antara :min sampai :max'
            ]
        );

        //check password
        if (isset($attributes['password'])) {
            //encrypt password
            $new_password = bcrypt($attributes['password']);
            $attributes['password'] = $new_password;
        }

        // check data image and file
        $data['image'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu']])->whereIn('type', ['image', 'file'])->get();
        foreach ($data['image'] as $img) {
            if (request()->file($img->field)) {
                $attributes[$img->field] = request()->file($img->field)->store($data['tabel']);
            }
        }

        //list data
        $data['table_header'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'],  'list' => '1'])->orderBy('urut')->get();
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
                    DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "1%" LIMIT 1) AS sfg_mrp_controller'),
                    DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "3%" LIMIT 1) AS fg_mrp_controller')
                )->where('status', '0')->get();
        }

        $data['table_primary_generate'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'primary' => '1'])->orderBy('urut')->first();

        if (
            str_starts_with($attributes['alt_uom'], 'BOX') ||
            str_starts_with($attributes['alt_uom'], 'BAL') ||
            str_starts_with($attributes['alt_uom'], 'BX') ||
            str_starts_with($attributes['alt_uom'], 'BL')
        ) {
            if (!isset($attributes['top_load']) || $attributes['top_load'] < 1) {
                $attributes['top_load'] = 1;
            };
        } else {
            $attributes['top_load'] = null;
        }

        $attributes['status'] = "0";

        if ($sys_id) {
            $insert_data = DB::table($data['tabel'])
                ->insert([$data['table_primary_generate']->field => $data['format']
                    ->IDFormat($data['dmenu'])] + $attributes + [
                    'user_create' => session('username'),
                    'status' => "0"
                ]);
        } else {
            //set ID manual
            $insert_data = DB::table($data['tabel'])->insert($attributes + [
                'user_create' => session('username'),
                'status' => "0"
            ]);
        }

        //check insert
        //check insert
        if ($insert_data) {
            //insert sys_log
            $syslog->log_insert('C', $data['dmenu'], 'Created : ' . $idtrans, '1');

            $materialCode = $attributes['kode_baru_fg'] ?? 'N/A';
            $materialName = $attributes['material_name'] ?? 'Material Baru';
            $username = session('username') ?? 'User';

            $notificationResult = $onesignal->sendNotificationByRole(
                'msjits',
                'Material Baru Perlu Di-upload',
                "{$materialName} ({$materialCode}) telah diinputkan oleh {$username} dan perlu di-upload ke SAP",
                [
                    'type' => 'new_material',
                    'material_code' => $materialCode,
                    'material_name' => $materialName,
                    'created_by' => $username,
                    'url' => url($data['url_menu'])
                ]
            );

            // Log hasil notifikasi
            if ($notificationResult['success']) {
                logger()->info('Material notification sent to msjits', [
                    'material_code' => $materialCode,
                    'recipients' => $notificationResult['data']['recipients'] ?? 0
                ]);
            }

            // Set a session message
            Session::flash('message', 'Tambah Data Berhasil!');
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
    /**
     * Display the specified resource.
     */
    public function show($data)
    {
        //list data table
        $data['table_header'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'],  'filter' => '1', 'show' => '1'])->orderBy('urut')->get();
        $data['table_primary'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'primary' => '1'])->orderBy('urut')->get();
        //check decrypt
        try {
            $id = decrypt($data['idencrypt']);
        } catch (DecryptException $e) {
            $id = "";
        }
        // data primary key
        $primaryArray = explode(':', $id);
        $wherekey = [];
        $i = 0;
        foreach ($data['table_primary'] as $key) {
            $wherekey[$key->field] = $primaryArray[$i];
            $i++;
        }
        $list = DB::table($data['tabel'])->where($wherekey)->first();
        // check data list
        if ($list) {
            $data['list'] = $list;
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
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($data)
    {

        // function helper
        $syslog = new Function_Helper;
        //list data table
        $data['table_header'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'],  'filter' => '1', 'show' => '1'])->orderBy('urut')->get();
        $data['table_primary'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'primary' => '1'])->orderBy('urut')->get();
        //check decrypt
        try {
            $id = decrypt($data['idencrypt']);
        } catch (DecryptException $e) {
            $id = "";
        }
        // data primary key
        $primaryArray = explode(':', $id);
        $wherekey = [];
        $i = 0;
        foreach ($data['table_primary'] as $key) {
            $wherekey[$key->field] = $primaryArray[$i];
            $i++;
        }
        //inputan
        $data['matGroup'] = DB::table('sys_enum')->where('idenum', 'mat_group')->get();
        $data['prodName'] = DB::table('sys_enum')->where('idenum', 'product')->get();
        $data['div'] = DB::table('sys_enum')->where('idenum', 'division')->get();
        $data['matG1'] = DB::table('sys_enum')->where('idenum', 'mat_g1')->get();
        $data['matG2'] = DB::table('sys_enum')->where('idenum', 'mat_g2')->get();
        $data['matG3'] = DB::table('sys_enum')->where('idenum', 'mat_g3')->get();
        $data['uom'] = DB::table('sys_enum')->where('idenum', 'alt_uom')->get();
        $data['status'] = DB::table('sys_enum')->where('idenum', 'status_mat')->get();

        $list = DB::table($data['tabel'])->where($wherekey)->first();
        // check data list
        if ($list) {
            //check athorization access edit
            if ($data['authorize']->edit == '1') {
                $data['list'] = $list;
                // return page menu
                return view($data['url'], $data);
            } else {
                //if not athorize
                $data['url_menu'] = $data['url_menu'];
                $data['title_group'] = 'Error';
                $data['title_menu'] = 'Error';
                $data['errorpages'] = 'Not Authorized!';
                //insert log
                $syslog->log_insert('E', $data['url_menu'], 'Not Authorized!' . ' - Edit -' . $data['url_menu'], '0');
                //return error page
                return view("pages.errorpages", $data);
            }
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
    /**
     * Update the specified resource in storage.
     */
    public function update($data)
    {
        // UPDATED: Handle status 3 -> 1 untuk msjits
        if ($data['idencrypt']) {
            $id = $data['idencrypt'];

            // Handler untuk Download Excel - ubah status 0 menjadi 3
            if ($id == "0_to_3") {
                try {
                    $affected = DB::table($data['tabel'])
                        ->where('status', '0')
                        ->update([
                            'status' => '3',
                            'user_update' => session('username'),
                            'updated_at' => now()
                        ]);

                    if ($affected > 0) {
                        Session::flash('message', "Berhasil download Excel");
                        Session::flash('class', 'success');
                    } else {
                        Session::flash('message', 'Tidak ada material untuk didownload');
                        Session::flash('class', 'info');
                    }
                } catch (\Exception $e) {
                    Session::flash('message', 'Gagal mengubah status: ' . $e->getMessage());
                    Session::flash('class', 'danger');
                }

                return redirect($data['url_menu'])->with($data);
            }

            // Handler untuk tombol "Sudah Upload" - ubah status 3 menjadi 1
            if ($id == "3_to_1") {
                try {
                    $successMaterials = request('success_materials') ? json_decode(request('success_materials'), true) : [];
                    $failedMaterials = request('failed_materials') ? json_decode(request('failed_materials'), true) : [];

                    $successCount = 0;
                    $failedCount = 0;

                    // Update material yang berhasil ke status 1
                    if (!empty($successMaterials)) {
                        foreach ($successMaterials as $material) {
                            $affected = DB::table($data['tabel'])
                                ->where('kode_baru_fg', $material['kode_baru_fg'])
                                ->where('length', $material['length'])
                                ->where('status', '3')
                                ->update([
                                    'status' => '1',
                                    'user_update' => session('username'),
                                    'updated_at' => now()
                                ]);

                            if ($affected > 0) {
                                $successCount++;
                            }
                        }
                    }

                    // Update material yang gagal ke status 0
                    if (!empty($failedMaterials)) {
                        foreach ($failedMaterials as $material) {
                            $affected = DB::table($data['tabel'])
                                ->where('kode_baru_fg', $material['kode_baru_fg'])
                                ->where('length', $material['length'])
                                ->where('status', '3')
                                ->update([
                                    'status' => '0',
                                    'user_update' => session('username'),
                                    'updated_at' => now()
                                ]);

                            if ($affected > 0) {
                                $failedCount++;
                            }
                        }
                    }

                    // Kirim notifikasi jika ada material yang berhasil
                    if ($successCount > 0) {
                        $onesignal = new \App\Helpers\OneSignal_Helper;

                        $materialCodes = collect($successMaterials)
                            ->take(3)
                            ->pluck('kode_baru_fg')
                            ->implode(', ');

                        if (count($successMaterials) > 3) {
                            $materialCodes .= ' dan ' . (count($successMaterials) - 3) . ' lainnya';
                        }

                        $notificationResult = $onesignal->sendNotificationByRoleOperator(
                            'msjits',
                            '!=',
                            'Material Sudah Di-upload ke SAP',
                            "{$successCount} material baru sudah tersedia di SAP: {$materialCodes}",
                            [
                                'type' => 'material_uploaded',
                                'count' => $successCount,
                                'uploaded_by' => session('username'),
                                'url' => url($data['url_menu'])
                            ]
                        );

                        if ($notificationResult['success']) {
                            logger()->info('Upload notification sent to non-IT users', [
                                'material_count' => $successCount,
                                'recipients' => $notificationResult['data']['recipients'] ?? 0
                            ]);
                        }
                    }

                    // Buat pesan berdasarkan hasil
                    $message = '';
                    if ($successCount > 0 && $failedCount > 0) {
                        $message = "Berhasil! {$successCount} material diubah ke status 'Sudah Upload', {$failedCount} material dikembalikan ke 'Belum Upload'";
                        Session::flash('class', 'warning');
                    } elseif ($successCount > 0) {
                        $message = "Berhasil! {$successCount} material berhasil di upload";
                        Session::flash('class', 'success');
                    } elseif ($failedCount > 0) {
                        $message = "{$failedCount} material dikembalikan ke status 'Belum Upload' karena tidak ditemukan di SAP";
                        Session::flash('class', 'info');
                    } else {
                        $message = 'Tidak ada material yang diupdate';
                        Session::flash('class', 'info');
                    }

                    Session::flash('message', $message);
                } catch (\Exception $e) {
                    Log::error('Error updating material status', [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);

                    Session::flash('message', 'Gagal mengubah status: ' . $e->getMessage());
                    Session::flash('class', 'danger');
                }

                return redirect($data['url_menu'])->with($data);
            }

            // Handler untuk QC Download Excel - ubah status 1 menjadi 2
            if ($id == "1_to_2") {
                try {
                    $affected = DB::table($data['tabel'])
                        ->where('status', '1')
                        ->where('isactive', '1')
                        ->update([
                            'status' => '2',
                            'user_update' => session('username'),
                            'updated_at' => now()
                        ]);

                    if ($affected > 0) {
                        Session::flash('message', "Berhasil download Excel. {$affected} material telah diubah statusnya menjadi 'Sudah Inspect'");
                        Session::flash('class', 'success');
                    } else {
                        Session::flash('message', 'Tidak ada material dengan status "Sudah Upload" untuk di-inspect');
                        Session::flash('class', 'info');
                    }
                } catch (\Exception $e) {
                    Session::flash('message', 'Gagal mengubah status: ' . $e->getMessage());
                    Session::flash('class', 'danger');
                }

                return redirect($data['url_menu'])->with($data);
            }

            // Handler untuk status 1 (IT Upload) - tidak digunakan lagi untuk flow baru
            // elseif ($id == "1") {
            //     DB::table($data['tabel'])
            //         ->where('status', '0')
            //         ->update([
            //             'status' => '1',
            //             'it_update' => session('username'),
            //             'user_update' => session('username'),
            //             'updated_at' => now()
            //         ]);

            //     Session::flash('message', 'Berhasil mengubah status Material');
            //     Session::flash('class', 'success');
            //     return redirect($data['url_menu'])->with($data);
            // }
        }

        // Rest of update logic remains the same...
        $syslog = new Function_Helper;

        try {
            $id = decrypt($data['idencrypt']);
        } catch (DecryptException $e) {
            $id = "";
        }

        $data['table_primary'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'primary' => '1'])->orderBy('urut')->get();

        $primaryArray = explode(':', $id);
        $wherekey = [];
        $wherenotkey = [];
        $i = 0;
        foreach ($data['table_primary'] as $key) {
            $wherekey[$key->field] = $primaryArray[$i];
            $wherenotkey[] = $key->field;
            $i++;
        }

        $data['table_header'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'filter' => '1', 'show' => '1'])->whereNotIn('field', $wherenotkey)->orderBy('urut')->get();

        foreach (
            $data['table_header']->map(function ($item) {
                return (array) $item;
            }) as $item
        ) {
            if ($item['primary'] == '2') {
                $i = 0;
                $rule = [];
                foreach ($data['table_primary'] as $key) {
                    $rule = array_merge($rule, [Rule::unique($data['tabel'], $item['field'])->ignore($primaryArray[$i], $key->field)]);
                    $i++;
                }
                $primarykey = explode('|', $item['validate']);
                $p = [$primarykey[0]];
                for ($i = 1; $i < count($primarykey); $i++) {
                    $p = array_merge($p, [$primarykey[$i]]);
                }
                $validate[$item['field']] = array_merge($p, $rule);
            } else if ($item['field'] == 'password' && request()->email && empty(request()->password)) {
                unset($validate[$item['field']]);
            } else {
                $validate[$item['field']] = $item['validate'];
            }
        }

        $attributes = request()->validate(
            $validate,
            [
                'required' => ':attribute tidak boleh kosong',
                'unique' => ':attribute sudah ada',
                'min' => ':attribute minimal :min karakter',
                'max' => ':attribute maksimal :max karakter',
                'email' => 'format :attribute salah',
                'mimes' => ':attribute format harus :values',
                'between' => ':attribute diisi antara :min sampai :max'
            ]
        );

        if (isset($attributes['password'])) {
            $new_password = bcrypt($attributes['password']);
            $attributes['password'] = $new_password;
        }

        $data['image'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu']])->whereIn('type', ['image', 'file'])->get();
        foreach ($data['image'] as $img) {
            if (request()->file($img->field)) {
                $attributes[$img->field] = request()->file($img->field)->store($data['tabel']);
            }
        }

        $updateData = DB::table($data['tabel'])->where($wherekey)->update($attributes + ['user_update' => session('username')]);

        if ($updateData) {
            $syslog->log_insert('U', $data['dmenu'], 'Updated : ' . $id, '1');
            Session::flash('message', 'Edit Data Berhasil!');
            Session::flash('class', 'success');
            return redirect($data['url_menu'])->with($data);
        } else {
            $syslog->log_insert('E', $data['dmenu'], 'Update Error', '0');
            Session::flash('message', 'Edit Data Gagal!');
            Session::flash('class', 'danger');
            return redirect($data['url_menu'])->with($data);
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($data)
    {
        // function helper
        $syslog = new Function_Helper;
        //list data
        $data['table_primary'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'primary' => '1'])->orderBy('urut')->get();
        $data['table_header'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'],  'list' => '1'])->orderBy('urut')->get();



        if ($data['authorize']->idroles == 'admins') {
            $data['table_detail'] = DB::table('mst_material as m')
                ->select(
                    'm.*',
                    'm.status as status_value',
                    DB::raw('(SELECT name FROM sys_enum WHERE value = SUBSTRING(m.kode_baru_fg, 12, 3) AND idenum = "color" LIMIT 1) AS color'),
                    DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "1%" LIMIT 1) AS sfg_mrp_controller'),
                    DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "3%" LIMIT 1) AS fg_mrp_controller')
                )
                ->get();
        } else if ($data['authorize']->idroles == 'qcntrl') {
            $data['table_detail'] = DB::table('mst_material as m')
                ->select(
                    'm.*',
                    'm.status as status_value',
                    DB::raw('(SELECT name FROM sys_enum WHERE value = SUBSTRING(m.kode_baru_fg, 12, 3) AND idenum = "color" LIMIT 1) AS color'),
                    DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "1%" LIMIT 1) AS sfg_mrp_controller'),
                    DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "3%" LIMIT 1) AS fg_mrp_controller')
                )->where('status', '1')->get();
        } else {
            $data['table_detail'] = DB::table('mst_material as m')
                ->select(
                    'm.*',
                    'm.status as status_value',
                    DB::raw('(SELECT name FROM sys_enum WHERE value = SUBSTRING(m.kode_baru_fg, 12, 3) AND idenum = "color" LIMIT 1) AS color'),
                    DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "1%" LIMIT 1) AS sfg_mrp_controller'),
                    DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "3%" LIMIT 1) AS fg_mrp_controller')
                )->where('status', '0')->get();
        }
        //check decrypt
        try {
            $id = decrypt($data['idencrypt']);
        } catch (DecryptException $e) {
            $id = "";
        }
        // data primary key
        $primaryArray = explode(':', $id);
        $wherekey = [];
        $i = 0;
        foreach ($data['table_primary'] as $key) {
            $wherekey[$key->field] = $primaryArray[$i];
            $i++;
        }
        // list data update
        $list = DB::table($data['tabel'])->where($wherekey)->first();
        // Update data by id
        $deleteData = DB::table($data['tabel'])->where($wherekey)->delete();
        // $updateData = DB::table($data['tabel'])->where($wherekey)->update(['isactive' => ($list->isactive == '1') ? '0' : '1']);
        // check update
        if ($deleteData) {
            //insert sys_log
            $syslog->log_insert('D', $data['dmenu'], ($list->isactive == '1') ? 'Deleted : ' . $id : 'UnDeleted : ' . $id, '1');
            // Set a session message
            Session::flash('message', ($list->isactive == '0') ? 'Berhasil Menghapus Data!' : 'Berhasil Menghapus Data!');
            Session::flash('class', 'success');
            // return page menu
            return redirect($data['url_menu'])->with($data);
        } else {
            //insert sys_log
            $syslog->log_insert('E', $data['dmenu'], ($list->isactive == '1') ? 'Delete Error : ' . $id : 'UnDelete Error : ' . $id, '0');
            // Set a session message
            Session::flash('message', ($list->isactive == '0') ? 'Aktif Data Gagal!' : 'Non Aktif Data Gagal!');
            Session::flash('class', 'danger');
            //return error page
            return redirect($data['url_menu'])->with($data);
        }
    }


    public function copy($data)
    {
        dd($data);
        // function helper
        $syslog = new Function_Helper;
        //list data table
        //check decrypt
        try {
            $id = decrypt($data['idencrypt']);
        } catch (DecryptException $e) {
            $id = "";
        }
        dd($data);

        $data['table_detail'] = DB::table('mst_material as m')
            ->select(
                'm.*',
                DB::raw('(SELECT name FROM sys_enum WHERE value = SUBSTRING(m.kode_baru_fg, 12, 3) AND idenum = "color" LIMIT 1) AS color'),
                DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "1%" LIMIT 1) AS sfg_mrp_controller'),
                DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "3%" LIMIT 1) AS fg_mrp_controller')
            )->where('status', '0')->where('id', $id)->get();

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


        // data primary key
        $primaryArray = explode(':', $id);
        $wherekey = [];
        $i = 0;
        foreach ($data['table_primary'] as $key) {
            $wherekey[$key->field] = $primaryArray[$i];
            $i++;
        }
        $list = DB::table($data['tabel'])->where($wherekey)->first();
        // check data list
        if ($list) {
            //check athorization access edit
            if ($data['authorize']->edit == '1') {
                $data['list'] = $list;
                // return page menu
                return view($data['url'], $data);
            } else {
                //if not athorize
                $data['url_menu'] = $data['url_menu'];
                $data['title_group'] = 'Error';
                $data['title_menu'] = 'Error';
                $data['errorpages'] = 'Not Authorized!';
                //insert log
                $syslog->log_insert('E', $data['url_menu'], 'Not Authorized!' . ' - Edit -' . $data['url_menu'], '0');
                //return error page
                return view("pages.errorpages", $data);
            }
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
}
