<?php

namespace App\Models;
use CodeIgniter\Model;

class MenuModel extends Model {
    protected $table = 'menus';
    protected $primaryKey = 'id';
    protected $allowedFields = ['menu_name', 'category'];
}