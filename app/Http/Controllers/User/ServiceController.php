<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\{ServiceRequest};
use App\Repositories\User\{ServiceRepository};
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    protected $repository;

    public function __construct(ServiceRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index()
    {
        $data = $this->repository->all();

        return view('user.module.service.index', compact('data'));
    }

    public function create()
    {
        return view('user.module.service.create');
    }

    public function store(ServiceRequest $request)
    {
        $data = $request->validated();
        $this->repository->create($data);

        return redirect()->route('user.service.index')->with('success', 'Created successfully.');
    }

    public function edit($id)
    {
        $service = $this->repository->find($id);

        return view('user.module.service.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->all();
        $this->repository->update($id, $data);

        return redirect()->route('user.service.index')->with('success', 'Updated successfully.');
    }

    public function destroy($id)
    {
        $this->repository->delete($id);

        return redirect()->route('user.service.index')->with('success', 'Deleted successfully.');
    }
}