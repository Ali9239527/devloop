<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\{SocialLinkRequest};
use App\Repositories\User\{SocialLinkRepository};
use Illuminate\Http\Request;

class SocialLinkController extends Controller
{
    protected $repository;

    public function __construct(SocialLinkRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index()
    {
        $data = $this->repository->all();

        return view('user.module.sociallink.index', compact('data'));
    }

    public function create()
    {
        return view('user.module.sociallink.create');
    }

    public function store(SocialLinkRequest $request)
    {
        $data = $request->validated();
        $this->repository->create($data);

        return redirect()->route('user.sociallink.index')->with('success', 'Created successfully.');
    }

    public function edit($id)
    {
        $data = $this->repository->find($id);

        return view('user.module.sociallink.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->all();
        $this->repository->update($id, $data);

        return redirect()->route('user.sociallink.index')->with('success', 'Updated successfully.');
    }

    public function destroy($id)
    {
        $this->repository->delete($id);

        return redirect()->route('user.sociallink.index')->with('success', 'Deleted successfully.');
    }
}
