<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\{ContactUsRequest};
use App\Repositories\User\{ContactUsRepository};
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

        return view('user.module.contactus.index', compact('data'));
    }

    public function create()
    {
        return view('user.module.contactus.create');
    }

    public function store(ContactUsRequest $request)
    {
        $data = $request->validated();
        $this->repository->create($data);

        return redirect()->route('user.contactus.index')->with('success', 'Created successfully.');
    }

    public function edit($id)
    {
        $data = $this->repository->find($id);

        return view('user.module.contactus.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->all();
        $this->repository->update($id, $data);

        return redirect()->route('user.contactus.index')->with('success', 'Updated successfully.');
    }

    public function destroy($id)
    {
        $this->repository->delete($id);

        return redirect()->route('user.message.index')->with('success', 'Deleted successfully.');
    }
    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!empty($ids)) {
            $this->repository->deleteMany($ids);
            return redirect()->route('user.message.index')->with('success', 'Selected messages deleted successfully.');
        }
        return redirect()->route('user.message.index')->with('error', 'No messages selected.');
    }
}
