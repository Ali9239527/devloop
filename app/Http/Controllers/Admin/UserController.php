<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Repositories\Admin\UserRepository;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $repository;

    public function __construct(UserRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index()
    {
        $data = $this->repository->all();

        return view('admin.module.user.index', compact('data'));
    }

    public function create()
    {
        return view('admin.module.user.create');
    }

    public function store(UserRequest $request)
    {

        $data = $request->validated();
        $this->repository->create($data);

        return redirect()->route('admin.user.index')->with('success', 'Created successfully.');
    }

    public function edit($id)
    {
        $user = $this->repository->find($id);

        return view('admin.module.user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->all();
        $this->repository->update($id, $data);

        return redirect()->route('admin.user.index')->with('success', 'Updated successfully.');
    }

    public function destroy($id)
    {
        $this->repository->delete($id);

        return redirect()->route('admin.user.index')->with('success', 'Deleted successfully.');
    }
}