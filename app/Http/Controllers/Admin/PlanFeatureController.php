<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\{PlanFeatureRequest};
use App\Repositories\Admin\{PlanFeatureRepository};
use Illuminate\Http\Request;

class PlanFeatureController extends Controller
{
    protected $repository;

    public function __construct(PlanFeatureRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index()
    {
        $data = $this->repository->all();

        return view('admin.module.planfeature.index', compact('data'));
    }

    public function create()
    {
        return view('admin.module.planfeature.create');
    }

    public function store(PlanFeatureRequest $request)
    {
        $data = $request->validated();
        $this->repository->create($data);

        return redirect()->route('admin.planfeature.index')->with('success', 'Created successfully.');
    }

    public function edit($id)
    {
        $data = $this->repository->find($id);

        return view('admin.module.planfeature.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->all();
        $this->repository->update($id, $data);

        return redirect()->route('admin.planfeature.index')->with('success', 'Updated successfully.');
    }

    public function destroy($id)
    {
        $this->repository->delete($id);

        return redirect()->route('admin.planfeature.index')->with('success', 'Deleted successfully.');
    }
}
