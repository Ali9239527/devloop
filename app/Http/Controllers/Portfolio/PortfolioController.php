<?php

namespace App\Http\Controllers\Portfolio;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portfolio\PortfolioRequest;
use App\Repositories\Portfolio\PortfolioRepository;
use Illuminate\Http\Request;
use App\Models\ContactUs;

class PortfolioController extends Controller
{
    protected $repository;

    public function __construct(PortfolioRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index($userName)
    {
        $data = $this->repository->all($userName);
        if($data)
        {
            return view('portfolio.theme-1.index', compact('data'));
        }
        else {
            return view('portfolio.theme-1.not-found');
        }

    }

    public function contact(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email',
            'message'=>'required',
        ]);

        ContactUs::create($request->all());
        return redirect()->back()->with('success','Your Message Submitted Successfully');
    }


}
