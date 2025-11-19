<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TopController extends Controller
{
    function index() {
        // 今回はviews/top/index.blade.phpなので"top.index"で指定可能
        return view("top.index");
    }
}