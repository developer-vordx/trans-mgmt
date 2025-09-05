<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tag;

class TagController extends Controller
{
    public function index()
    {
        return Tag::query()->select('id', 'name', 'slug')->orderBy('name')->get();
    }
}
