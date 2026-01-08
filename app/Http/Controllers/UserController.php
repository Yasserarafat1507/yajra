<?php

namespace App\Http\Controllers;
use App\Models\User;
use Yajra\DataTables\DataTables;

class UserController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function data()
    {
        return DataTables::of(User::query())
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                return '
                    <a href="#" class="btn btn-sm btn-primary">Edit</a>
                    <a href="#" class="btn btn-sm btn-danger">Delete</a>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
