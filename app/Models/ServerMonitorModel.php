<?php

namespace App\Models;

use CodeIgniter\Model;

class ServerMonitorModel extends Model
{
    public function getDbSize()
    {
        $dbName = $this->db->database;
        $query = $this->db->query("
            SELECT SUM(data_length + index_length) / 1024 / 1024 AS size_mb 
            FROM information_schema.TABLES 
            WHERE table_schema = '$dbName'
        ");
        return $query->getRow()->size_mb ?? 0;
    }

    public function getHeavyTables($limit = 10)
    {
        $dbName = $this->db->database;
        return $this->db->query("
            SELECT table_name, table_rows, (data_length + index_length) / 1024 / 1024 as size_mb
            FROM information_schema.TABLES 
            WHERE table_schema = '$dbName'
            ORDER BY (data_length + index_length) DESC LIMIT $limit
        ")->getResultArray();
    }

    public function getActiveConnections()
    {
        $query = $this->db->query("SHOW STATUS LIKE 'Threads_connected'");
        return $query->getRow()->Value ?? 0;
    }

    public function getDbUptime()
    {
        $query = $this->db->query("SHOW STATUS LIKE 'Uptime'");
        $seconds = $query->getRow()->Value ?? 0;
        return floor($seconds / 3600) . " Jam";
    }
}