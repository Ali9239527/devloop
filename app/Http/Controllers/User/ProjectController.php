<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\ProjectRequest;
use App\Repositories\User\ProjectRepository;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    protected $repository;

    public function __construct(ProjectRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index()
    {
        $data = $this->repository->all();

        return view('user.module.project.index', compact('data'));
    }

    public function create()
    {
        return view('user.module.project.create');
    }

    public function store(ProjectRequest $request)
    {
        $data = $request->validated();
        $this->repository->create($data);

        return redirect()->route('user.project.index')->with('success', 'Created successfully.');
    }

    public function edit($id)
    {
        $project = $this->repository->find($id);

        return view('user.module.project.edit', compact('project'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->all();
        $this->repository->update($id, $data);

        return redirect()->route('user.project.index')->with('success', 'Updated successfully.');
    }

    public function destroy($id)
    {
        $this->repository->delete($id);

        return redirect()->route('user.project.index')->with('success', 'Deleted successfully.');
    }

    public function images($id)
    {
        $data=$this->repository->images($id);
        return view('user.module.project.images',compact('data','id'));
    }
    public function imageDelete($id)
    {
        $this->repository->imageDelete($id);
        return redirect()->back()->with('success','deleted successfully');
    }
    public function imageAdd(Request $request,$id)
    {
        $data=$request->validate([
            'image'=>'required|image',
        ]);
        $this->repository->imageAdd( $data,$id);
        return redirect()->back()->with('success','added successfully');
    }

}