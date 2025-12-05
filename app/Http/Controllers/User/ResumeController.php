<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\ResumeRequest;
use App\Repositories\User\ResumeRepository;
use Illuminate\Http\Request;

class ResumeController extends Controller
{
    protected $repository;

    public function __construct(ResumeRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index()
    {
        $data = $this->repository->all();

        return view('user.module.resume.index', compact('data'));
    }

    public function create()
    {
        return view('user.module.resume.create');
    }

    public function store(ResumeRequest $request)
    {
        $data = $request->validated();
        $this->repository->create($data);

        return redirect()->route('user.resume.index')->with('success', 'Created successfully.');
    }

    public function edit($id)
    {
        $data = $this->repository->find($id);

        return view('user.module.resume.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->all();
        $this->repository->update($id, $data);

        return redirect()->route('user.resume.index')->with('success', 'Updated successfully.');
    }

    public function destroy($id)
    {
        $this->repository->delete($id);

        return redirect()->route('user.resume.index')->with('success', 'Deleted successfully.');
    }
}