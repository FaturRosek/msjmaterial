<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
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
        $username = (session('username'));
        $data['roles'] = DB::table('users')->where('username', $username)->value('idroles');

        $data['waiting'] = DB::table('mst_material')->where('isactive', '1')
            ->whereIn('status', ['0', '3'])
            ->count();
        $data['material'] = DB::table('mst_material')->where('isactive', '1')
            ->whereDate('created_at', Carbon::today())
            ->count();
        $data['belum_inspect'] = DB::table('mst_material')->where('isactive', '1')
            ->where('status', '1')
            ->count();

        $data['materials'] = DB::table('mst_material')->get();

        $data['table_detail'] = DB::table('mst_material as m')
            ->leftJoin('sys_enum as color_enum', function ($join) {
                $join->on(DB::raw("SUBSTRING(m.kode_baru_fg, 12, 3)"), '=', 'color_enum.value')
                    ->where('color_enum.idenum', '=', 'color')
                    ->where('color_enum.isactive', '=', '1');
            })
            ->select(
                'm.*',
                DB::raw("SUBSTRING(m.kode_baru_fg, 12, 3) AS color_code"),
                'color_enum.name as color_name'
            )
            ->get();

        $data['unmatched_colors'] = $data['table_detail']->filter(function ($item) {
            return empty($item->color_name);
        })->count();

        $data['list_colors'] = $data['table_detail']->filter(function ($item) {
            return empty($item->color_name);
        });

        //  dd($data['table_detail']);

        $data['no'] = 1;
        $data['vcount'] = 1;

        $data['listmaterial'] = DB::table('mst_material as m')
            ->join('sys_enum', function ($join) {
                $join->on('m.status', '=', 'sys_enum.value')
                    ->where('sys_enum.idenum', '=', 'status_mat')
                    ->where('sys_enum.isactive', '=', '1');
            })->whereIn('m.status', ['0', '3'])
            ->select(
                'm.*',
                'sys_enum.name as status_name',
                DB::raw('(SELECT name FROM sys_enum WHERE value = SUBSTRING(m.kode_baru_fg, 12, 3) AND idenum = "color" LIMIT 1) AS color'),
                DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "1%" LIMIT 1) AS sfg_mrp_controller'),
                DB::raw('(SELECT mrp_controller FROM mst_mrp_controller WHERE m.id_mat_group = mst_mrp_controller.mat_group AND mrp_controller like "3%" LIMIT 1) AS fg_mrp_controller')
            )
            ->orderBy('m.created_at', 'desc')
            ->get();

        $listuom = DB::table('mst_material')->distinct()->pluck('alt_uom')->toArray();


        // Definisi urutan
        $order = [];
        $base = ['ROL', 'CAS', 'BAL', 'BOX', 'PAL'];
        foreach ($base as $b) {
            $order[] = $b;
        }
        foreach (['RL', 'CS', 'BL', 'BX', 'PL'] as $prefix) {
            for ($i = 1; $i <= 9; $i++) {
                $order[] = $prefix . $i;
            }
        }
        foreach (['RL', 'CS', 'BL', 'BX', 'PL'] as $prefix) {
            foreach (range('A', 'Z') as $char) {
                $order[] = $prefix . $char;
            }
        }
        $rank = array_flip($order);
        $mainUOM = ['ROL', 'CAS', 'BAL', 'BOX', 'PAL'];
        $prefixMap = [
            'ROL' => 'RL',
            'CAS' => 'CS',
            'BAL' => 'BL',
            'BOX' => 'BX',
            'PAL' => 'PL',

        ];
        $result = [];
        foreach ($mainUOM as $uom) {
            $filtered = array_filter($listuom, function ($val) use ($uom, $prefixMap) {
                return strpos($val, $prefixMap[$uom]) === 0;
            });

            if (empty($filtered)) {
                $result[$uom] = '-';
                continue;
            }

            $max = null;
            foreach ($filtered as $item) {
                if ($max === null || $rank[$item] > $rank[$max]) {
                    $max = $item;
                }
            }
            $result[$uom] = $max;
        }
        $data['maxuom'] = $result;
        // dd($data);

        $end   = Carbon::today();              // hari ini (00:00–23:59 dipakai di whereBetween)
        $start = Carbon::today()->subDays(29); // total 30 hari (termasuk hari ini)

        // Query kamu (tetap)
        $summary = DB::table('mst_material')
            ->select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('COUNT(*) as total')
            )
            ->whereBetween('created_at', [$start->startOfDay(), $end->endOfDay()])
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('tanggal', 'asc')
            ->get();

        // Jadikan map: 'YYYY-mm-dd' => total
        $map = $summary->pluck('total', 'tanggal');

        // Buat 30 tanggal lengkap, isi 0 bila tidak ada
        $period = CarbonPeriod::create($start, $end);
        $labels = [];
        $sum   = [];

        foreach ($period as $date) {
            $key = $date->format('Y-m-d');
            $labels[] = $date->isoFormat('DD MMM YYYY'); // tampilan label
            $sum[]   = (int) ($map[$key] ?? 0);
        }


        $data['tglsum'] = $labels;
        $data['totsum'] = $sum;

        return view($data['url'], $data);
    }
}
