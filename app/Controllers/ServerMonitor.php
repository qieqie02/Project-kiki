<?php

namespace App\Controllers;

use App\Models\ServerMonitorModel;

class ServerMonitor extends BaseController
{
    public function index()
    {
        $model = new ServerMonitorModel();
        $hw = $this->_get_hardware_specs();

        $data = [
            'title'      => 'Advanced System Monitor',
            'hw'         => $hw,
            'heavy_tabs' => $model->getHeavyTables(10),
            'disk_free'  => round(disk_free_space("/") / 1024 / 1024 / 1024, 2),
            'disk_total' => round(disk_total_space("/") / 1024 / 1024 / 1024, 2),
            'php_ver'    => PHP_VERSION,
            'mysql_ver'  => \Config\Database::connect()->getVersion(),
            'db_size'    => $model->getDbSize(),
        ];

        return view('monitor/server_status', $data);
    }

    public function realtime_stats()
    {
        return $this->response->setJSON($this->_get_server_stats());
    }

    private function _get_hardware_specs()
    {
        $specs = ['cpu_name' => '-', 'cores' => '-', 'ram_total' => 0];
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            // CPU Name & Cores
            exec("wmic cpu get name, NumberOfCores /value", $out);
            foreach($out as $l) {
                if(strpos($l, 'Name') !== false) $specs['cpu_name'] = explode("=", $l)[1];
                if(strpos($l, 'NumberOfCores') !== false) $specs['cores'] = explode("=", $l)[1];
            }
            // Total RAM
            exec("wmic computersystem get TotalPhysicalMemory /value", $outR);
            foreach($outR as $l) {
                if(strpos($l, 'TotalPhysicalMemory') !== false) {
                    $total = (int) filter_var($l, FILTER_SANITIZE_NUMBER_INT);
                    $specs['ram_total'] = round($total / (1024 * 1024 * 1024), 2);
                }
            }
        }
        return $specs;
    }

    private function _get_server_stats()
    {
        $cpu = 0; $ram_used = 0; $ram_free = 0; $net_rx = 0; $net_tx = 0;

        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            // CPU Load
            exec("wmic cpu get loadpercentage /value", $outC);
            foreach($outC as $l) if(trim($l)) $cpu = (int)filter_var($l, FILTER_SANITIZE_NUMBER_INT);

            // RAM Detail
            exec("wmic OS get FreePhysicalMemory,TotalVisibleMemorySize /Value", $outM);
            $totalM = 1; $freeM = 0;
            foreach($outM as $l) {
                if(strpos($l, 'TotalVisibleMemorySize') !== false) $totalM = (int)filter_var($l, FILTER_SANITIZE_NUMBER_INT);
                if(strpos($l, 'FreePhysicalMemory') !== false) $freeM = (int)filter_var($l, FILTER_SANITIZE_NUMBER_INT);
            }
            $ram_used = round(($totalM - $freeM) / 1024 / 1024, 2); // GB
            $ram_free = round($freeM / 1024 / 1024, 2); // GB
            $ram_pct = round((($totalM - $freeM) / $totalM) * 100, 1);

            // Network Traffic (Bytes Sent/Received)
            exec("wmic path Win32_PerfRawData_Tcpip_NetworkInterface get BytesReceivedPersec,BytesSentPersec /value", $outN);
            foreach($outN as $l) {
                if(strpos($l, 'BytesReceivedPersec') !== false) $net_rx += (int)filter_var($l, FILTER_SANITIZE_NUMBER_INT);
                if(strpos($l, 'BytesSentPersec') !== false) $net_tx += (int)filter_var($l, FILTER_SANITIZE_NUMBER_INT);
            }
        }

        return [
            'cpu' => $cpu, 
            'ram_used' => $ram_used, 
            'ram_free' => $ram_free, 
            'ram_pct' => $ram_pct,
            'net_rx' => round($net_rx / 1024, 2), // KBps
            'net_tx' => round($net_tx / 1024, 2)  // KBps
        ];
    }
}