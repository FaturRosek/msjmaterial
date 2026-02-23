<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RpsummController extends Controller
{
    public function index($data)
    {
        //list data table
        $data['table_filter'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'filter' => '1'])->get();
        //check data filter


        $data['it'] = DB::table('users')->where('idroles', 'msjits')->get();

        $data['user'] = DB::table('users')->whereNotIn('idroles', ['msjits', 'msjqc'])->get();
        $data['orderedHours'] = [
            "7 AM",
            "8 AM",
            "9 AM",
            "10 AM",
            "11 AM",
            "12 PM",
            "1 PM",
            "2 PM",
            "3 PM",
            "4 PM",
            "5 PM",
            "6 PM",
            "7 PM"
        ];

        $data['matgroupall'] = DB::table('sys_enum')
            ->select('value', 'name')->where('idenum', 'mat_group')->where('isactive', '1')->orderBy('value', 'asc')->get();


        // dd($data['orderedHours']);  
        $data['years'] = DB::table('mst_material')
            ->selectRaw('YEAR(mst_material.created_at) as year')
            ->distinct()
            ->pluck('year');

        $data['selectedYear'] = request()->input('yearSelect', date('Y'));


        // Array mapping bulan (1 = Januari, 2 = Februari, dst.)
        $monthNames = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        // Ambil bulan unik dari database
        $data['month'] = DB::table('mst_material')
            ->selectRaw('DISTINCT MONTH(created_at) as month')
            ->orderBy('month', 'asc')
            ->pluck('month');

        // Ubah angka bulan menjadi nama bulan
        $data['months'] = $data['month']->map(function ($month) use ($monthNames) {
            return [
                'id' => $month,
                'name' => $monthNames[$month] ?? 'Unknown'
            ];
        });

        $data['selectedMonth'] = request()->input('monthSelect', date('n'));

        // dd($data['it']);
        if ($data['table_filter']) {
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

    public function store($data)
    {
        //list data
        $data['table_filter'] = DB::table('sys_table')->where(['gmenu' => $data['gmenuid'], 'dmenu' => $data['dmenu'], 'filter' => '1'])->get();
        $frdate = request()->input('frdate');
        $todate = request()->input('todate');
        $itname = request()->input('it_name');
        $monthReq = request()->input('report-filter-month');
        $yearReq = request()->input('report-filter-year');
        $createReq = request()->input('user_name');
        $timeReq = request()->input('filter-time');
        $matgroupReq = request()->input('matgroup_name');
        // dd($matgroupReq);
        /////////////////////////// IT ///////////////////////////////////////
        $allIT = DB::table('users')
            ->select('username as value', 'firstname as name')
            ->where('idroles', 'msjits')
            ->when($itname, fn($q) => $q->where('users.username', $itname))
            ->where('isactive', '1')
            ->orderBy('firstname', 'asc')
            ->get();

        // === Agregasi per IT ===
        $query = DB::table('mst_material')
            ->selectRaw("
                YEAR(created_at)  as year,
                MONTH(created_at) as month,
                it_update,
                COUNT(*)          as total
            ")
            ->when($monthReq, fn($q) => $q->whereMonth('mst_material.created_at', $monthReq))
            ->when($yearReq,  fn($q) => $q->whereYear('mst_material.created_at', $yearReq))
            ->when($itname,  fn($q) => $q->where('mst_material.it_update', $itname))
            ->when($matgroupReq,  fn($q) => $q->where('mst_material.id_mat_group', $matgroupReq))
            ->when($createReq,  fn($q) => $q->where('mst_material.user_create', $createReq))->when($timeReq, function ($q) use ($timeReq) {
                switch ($timeReq) {
                    case '7 AM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['00:00:00', '07:59:59']);
                    case '8 AM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['08:00:00', '08:59:59']);
                    case '9 AM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['09:00:00', '09:59:59']);
                    case '10 AM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['10:00:00', '10:59:59']);
                    case '11 AM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['11:00:00', '11:59:59']);
                    case '12 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['12:00:00', '12:59:59']);
                    case '1 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['13:00:00', '13:59:59']);
                    case '2 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['14:00:00', '14:59:59']);
                    case '3 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['15:00:00', '15:59:59']);
                    case '4 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['16:00:00', '16:59:59']);
                    case '5 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['17:00:00', '17:59:59']);
                    case '6 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['18:00:00', '18:59:59']);
                    case '7 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['19:00:00', '23:59:59']);
                }
            })
            ->whereNotNull('it_update')
            ->where('it_update', '<>', '');   // exclude kosong

        $rawData = $query
            ->groupByRaw("YEAR(created_at), MONTH(created_at), it_update")
            ->get();
        // dd($rawData);
        // === Bentuk array per (year-month) ===
        $sum_it = [];
        foreach ($rawData as $row) {
            $key = "{$row->year}-{$row->month}";
            if (!isset($sum_it[$key])) {
                $sum_it[$key] = [
                    'year'  => (int)$row->year,
                    'month' => (int)$row->month,
                    'items' => [],
                ];
            }
            $sum_it[$key]['items'][$row->it_update] = (int)$row->total;
        }

        // === Whitelist user IT yang muncul di sum_it ===
        $activeIT = [];
        foreach ($sum_it as $m) {
            foreach ($m['items'] as $uname => $total) {
                if ($total > 0) {                   // opsional; count(*) selalu > 0
                    $activeIT[$uname] = true;
                }
            }
        }

        // === Filter daftar IT master sesuai activeIT ===
        $filteredIT = $allIT->filter(fn($u) => isset($activeIT[$u->value]))->values();

        $data['sumit'] = $sum_it;
        $data['itname'] = $filteredIT;
        $data['itname_selected'] = $itname;

        //////////////////  USER //////////////////////////////
        $allUser = DB::table('users')
            ->select('username as value', 'firstname as name')
            ->where('idroles', '!=', 'msjits')
            ->orderBy('name', 'asc')
            ->get();
        $queryMat = DB::table('mst_material')
            ->selectRaw("
            YEAR(created_at) as year,
            MONTH(created_at) as month,
            user_create,
            COUNT(*) as total
            ")
            ->when($monthReq, fn($q) => $q->whereMonth('mst_material.created_at', $monthReq))
            ->when($yearReq,  fn($q) => $q->whereYear('mst_material.created_at', $yearReq))
            ->when($itname,  fn($q) => $q->where('mst_material.it_update', $itname))
            ->when($matgroupReq,  fn($q) => $q->where('mst_material.id_mat_group', $matgroupReq))
            ->when($createReq,  fn($q) => $q->where('mst_material.user_create', $createReq))
            ->when($createReq,  fn($q) => $q->where('mst_material.user_create', $createReq))->when($timeReq, function ($q) use ($timeReq) {
                switch ($timeReq) {
                    case '7 AM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['00:00:00', '07:59:59']);
                    case '8 AM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['08:00:00', '08:59:59']);
                    case '9 AM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['09:00:00', '09:59:59']);
                    case '10 AM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['10:00:00', '10:59:59']);
                    case '11 AM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['11:00:00', '11:59:59']);
                    case '12 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['12:00:00', '12:59:59']);
                    case '1 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['13:00:00', '13:59:59']);
                    case '2 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['14:00:00', '14:59:59']);
                    case '3 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['15:00:00', '15:59:59']);
                    case '4 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['16:00:00', '16:59:59']);
                    case '5 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['17:00:00', '17:59:59']);
                    case '6 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['18:00:00', '18:59:59']);
                    case '7 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['19:00:00', '23:59:59']);
                }
            })
            ->whereNotNull('it_update');

        $rawDataMat = $queryMat
            ->groupByRaw("YEAR(created_at), MONTH(created_at), user_create")
            ->get();
        // dd($rawDataMat);

        $sum_user = [];

        foreach ($rawDataMat as $row) {
            $year = $row->year;
            $month = $row->month;
            $user = $row->user_create;
            $total = $row->total;

            if (!isset($sum_user["$year-$month"])) {
                $sum_user["$year-$month"] = [
                    'year' => $year,
                    'month' => $month,
                    'items' => []
                ];
            }

            $sum_user["$year-$month"]['items'][$user] = $total;
        }



        // Ambil user yang masih ada di sum_user
        $activeUsers = [];
        foreach ($sum_user as $dataMonth) {
            foreach ($dataMonth['items'] as $user => $total) {
                $activeUsers[$user] = true;
            }
        }

        // Filter $allUser supaya hanya yang ada di $sum_user
        $filteredUsers = $allUser->filter(function ($u) use ($activeUsers) {
            return isset($activeUsers[$u->value]);
        })->values();


        $data['sumusers'] = $sum_user;
        $data['users'] = $filteredUsers;

        //////////////////  TIME //////////////////////////////

        $queryTime = DB::table('mst_material')
            ->selectRaw("
                    YEAR(created_at) as year,
                    MONTH(created_at) as month,
                    user_create,
                    CASE 
                        WHEN TIME(created_at) BETWEEN '00:00:00' AND '07:59:59' THEN '7 AM'
                        WHEN TIME(created_at) BETWEEN '08:00:00' AND '08:59:59' THEN '8 AM'
                        WHEN TIME(created_at) BETWEEN '09:00:00' AND '09:59:59' THEN '9 AM'
                        WHEN TIME(created_at) BETWEEN '10:00:00' AND '10:59:59' THEN '10 AM'
                        WHEN TIME(created_at) BETWEEN '11:00:00' AND '11:59:59' THEN '11 AM'
                        WHEN TIME(created_at) BETWEEN '12:00:00' AND '12:59:59' THEN '12 PM'
                        WHEN TIME(created_at) BETWEEN '13:00:00' AND '13:59:59' THEN '1 PM'
                        WHEN TIME(created_at) BETWEEN '14:00:00' AND '14:59:59' THEN '2 PM'
                        WHEN TIME(created_at) BETWEEN '15:00:00' AND '15:59:59' THEN '3 PM'
                        WHEN TIME(created_at) BETWEEN '16:00:00' AND '16:59:59' THEN '4 PM'
                        WHEN TIME(created_at) BETWEEN '17:00:00' AND '17:59:59' THEN '5 PM'
                        WHEN TIME(created_at) BETWEEN '18:00:00' AND '18:59:59' THEN '6 PM'
                        WHEN TIME(created_at) BETWEEN '19:00:00' AND '23:59:59' THEN '7 PM'
                        ELSE 'Other'
                    END AS hour_group,
                    COUNT(*) as total
                ")
            ->when($monthReq, fn($q) => $q->whereMonth('created_at', $monthReq))
            ->when($yearReq, fn($q) => $q->whereYear('created_at', $yearReq))
            ->when($itname,  fn($q) => $q->where('mst_material.it_update', $itname))
            ->when($matgroupReq,  fn($q) => $q->where('mst_material.id_mat_group', $matgroupReq))
            ->when($createReq,  fn($q) => $q->where('mst_material.user_create', $createReq))
            ->when($timeReq,  fn($q) => $q->havingRaw("hour_group = ?", [$timeReq]));

        $rawDataTime = $queryTime
            ->groupByRaw("YEAR(created_at), MONTH(created_at), user_create, hour_group")
            ->get();

        $orderedHours = [
            "7 AM",
            "8 AM",
            "9 AM",
            "10 AM",
            "11 AM",
            "12 PM",
            "1 PM",
            "2 PM",
            "3 PM",
            "4 PM",
            "5 PM",
            "6 PM",
            "7 PM"
        ];

        $groupedData = [];

        foreach ($rawDataTime as $row) {
            $key = $row->year . '-' . $row->month;
            $hourGroup = $row->hour_group;

            if (!isset($groupedData[$key])) {
                $groupedData[$key] = [
                    'year'  => (int)$row->year,
                    'month' => (int)$row->month,
                    'items' => array_fill_keys($orderedHours, 0), // prefill semua jam
                ];
            }

            if (isset($groupedData[$key]['items'][$hourGroup])) {
                $groupedData[$key]['items'][$hourGroup] += (int)$row->total;
            } else {
                $groupedData[$key]['items'][$hourGroup] = (int)$row->total; // untuk "Other"
            }
        }

        $data['sumtime'] = $groupedData;

        // Cari jam yang ada datanya >0
        $usedHours = [];
        foreach ($groupedData as $monthData) {
            foreach ($monthData['items'] as $hour => $total) {
                if ($total > 0) {
                    $usedHours[$hour] = true;
                }
            }
        }

        // Final list jam
        $data['time'] = collect($orderedHours)
            ->filter(fn($val) => isset($usedHours[$val]))
            ->map(fn($val) => (object)[
                'value' => $val,
                'name'  => $val,
            ])
            ->values();




        //////////////////  ID MAT GROUP ///////////////////////

        $matgroupall = DB::table('sys_enum')
            ->select('value', 'name')->where('idenum', 'mat_group')->where('isactive', '1')->orderBy('value', 'asc')->get();

        $queryMatGroup = DB::table('mst_material')
            ->selectRaw("
                    YEAR(created_at) as year,
                    MONTH(created_at) as month,
                    id_mat_group,
                    COUNT(*) as total
                ")->when($monthReq, fn($q) => $q->whereMonth('mst_material.created_at', $monthReq))
            ->when($yearReq,  fn($q) => $q->whereYear('mst_material.created_at', $yearReq))
            ->when($itname,  fn($q) => $q->where('mst_material.it_update', $itname))
            ->when($matgroupReq,  fn($q) => $q->where('mst_material.id_mat_group', $matgroupReq))
            ->when($createReq,  fn($q) => $q->where('mst_material.user_create', $createReq))->when($createReq,  fn($q) => $q->where('mst_material.user_create', $createReq))->when($timeReq, function ($q) use ($timeReq) {
                switch ($timeReq) {
                    case '7 AM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['00:00:00', '07:59:59']);
                    case '8 AM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['08:00:00', '08:59:59']);
                    case '9 AM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['09:00:00', '09:59:59']);
                    case '10 AM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['10:00:00', '10:59:59']);
                    case '11 AM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['11:00:00', '11:59:59']);
                    case '12 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['12:00:00', '12:59:59']);
                    case '1 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['13:00:00', '13:59:59']);
                    case '2 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['14:00:00', '14:59:59']);
                    case '3 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['15:00:00', '15:59:59']);
                    case '4 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['16:00:00', '16:59:59']);
                    case '5 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['17:00:00', '17:59:59']);
                    case '6 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['18:00:00', '18:59:59']);
                    case '7 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['19:00:00', '23:59:59']);
                }
            })
            ->whereNotNull('it_update');

        if ($itname) {
            $queryMatGroup->where('it_update', $itname);
        }

        $rawDataMatGroup = $queryMatGroup
            ->groupByRaw("YEAR(created_at), MONTH(created_at), id_mat_group")
            ->get();

        $sum_mat = [];

        foreach ($rawDataMatGroup as $row) {
            $year = $row->year;
            $month = $row->month;
            $matgroup = $row->id_mat_group;
            $total = $row->total;

            if (!isset($sum_mat["$year-$month"])) {
                $sum_mat["$year-$month"] = [
                    'year' => $year,
                    'month' => $month,
                    'items' => []
                ];
            }

            $sum_mat["$year-$month"]['items'][$matgroup] = $total;
        }

        $activeGroups = [];

        foreach ($sum_mat as $monthMat) {
            foreach ($monthMat['items'] as $matgroup => $total) {
                if ($total > 0) {
                    $activeGroups[$matgroup] = true;
                }
            }
        }

        // Filter master matgroupall sesuai activeGroups
        $filteredMatGroup = $matgroupall->filter(function ($g) use ($activeGroups) {
            return isset($activeGroups[$g->value]);
        })->values();

        $data['summatgroup'] = $sum_mat;
        $data['matgroup']    = $filteredMatGroup;


        //////////////////////////////// LIST MATERIAL //////////////////////////////////

        $data['list_material'] = DB::table('mst_material')

            ->when($monthReq, fn($q) => $q->whereMonth('mst_material.created_at', $monthReq))
            ->when($yearReq,  fn($q) => $q->whereYear('mst_material.created_at', $yearReq))
            ->when($itname,  fn($q) => $q->where('mst_material.it_update', $itname))
            ->when($matgroupReq,  fn($q) => $q->where('mst_material.id_mat_group', $matgroupReq))
            ->when($createReq,  fn($q) => $q->where('mst_material.user_create', $createReq))->when($createReq,  fn($q) => $q->where('mst_material.user_create', $createReq))->when($timeReq, function ($q) use ($timeReq) {
                switch ($timeReq) {
                    case '7 AM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['00:00:00', '07:59:59']);
                    case '8 AM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['08:00:00', '08:59:59']);
                    case '9 AM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['09:00:00', '09:59:59']);
                    case '10 AM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['10:00:00', '10:59:59']);
                    case '11 AM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['11:00:00', '11:59:59']);
                    case '12 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['12:00:00', '12:59:59']);
                    case '1 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['13:00:00', '13:59:59']);
                    case '2 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['14:00:00', '14:59:59']);
                    case '3 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['15:00:00', '15:59:59']);
                    case '4 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['16:00:00', '16:59:59']);
                    case '5 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['17:00:00', '17:59:59']);
                    case '6 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['18:00:00', '18:59:59']);
                    case '7 PM':
                        return $q->whereBetween(DB::raw("TIME(created_at)"), ['19:00:00', '23:59:59']);
                }
            })->get();

        // dd($data['list_material']);

        // check data result
        if ($data['sumit']) {
            // return page menu
            return view($data['url'], $data);
        } else {
            // return page menu
            return view($data['url'], $data);
        }
    }
}
