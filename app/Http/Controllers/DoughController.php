<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\DoughService;
use Illuminate\Http\Request;

class DoughController extends Controller
{
    public function index(Request $request)
    {
        $dough = DoughService::fromParams($request->query());
        return view('home', compact('dough'));
    }

    public function results(Request $request)
    {
        $dough = DoughService::fromParams($request->query());
        $metaTitle = $dough->buildTitle();
        $metaDescription = $dough->buildDescription();

        return view('dough', compact('dough', 'metaTitle', 'metaDescription'));
    }
}
