<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Technology;

class TechnologyController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => Technology::orderBy('name')->get(['id', 'name', 'slug']),
        ]);
    }
}
