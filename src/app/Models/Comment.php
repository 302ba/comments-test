<?php

namespace App\Models;

use CodeIgniter\Model;

class Comment extends Model
{
    protected $table            = 'comments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = ['name', 'text', 'date'];

    protected $validationRules = [
        'name' => 'required|regex_match[/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/]',
        'text' => 'required|min_length[1]',
    ];

    protected $validationMessages = [
        'name' => [
            'regex_match' => 'Please enter a valid email address.',
        ],
    ];

    protected $skipValidation = false;
}
