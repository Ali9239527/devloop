<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Admin\{ContactUsRepository};
use Illuminate\Http\Request;

class ContactUsController extends Controller
{
    protected $repository;

    public function __construct(ContactUsRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index()
    {
        $data = $this->repository->all();

        return view('admin.module.contactus.index', compact('data'));
    }


}
