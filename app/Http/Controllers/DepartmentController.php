<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;

use App\Department;

use Validator;

class DepartmentController extends Controller
{

    public function all()
    {
      $departments = Department::orderBy('id', 'asc')->get();
      return view('admin.departments')->with('departments', $departments)->with('title', trans('global.departments'));
    }

    public function add()
    {
      return view('admin.department-form')->with('title', trans('global.add_department'));
    }

    public function store(Request $request)
    {
      $validator = Validator::make($request->all(), [
        'name' => 'required|min:3',
        'slug' => 'required|min:3|unique:departments'
      ]);

      if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }

      $department = new Department();
      $department->name = trim($request->get('name'));
      $department->slug = trim($request->get('slug'));
      $department->save();

      return back()->withMessage(trans('global.department_added'));

    }

    public function edit($id)
    {
      $department = Department::find($id);
      if(!$department) abort(404);

      return view('admin.department-form')->with('department', $department)->with('title', trans('global.edit_department'));
    }

    public function update(Request $request, $id)
    {
      $validator = Validator::make($request->all(), [
        'name' => 'required|min:3',
        'slug' => 'required|min:3'
      ]);

      if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }

      $department = Department::find($id);
      if(!$department) abort(404);

      $department->name = trim($request->get('name'));
      $department->slug = trim($request->get('slug'));
      $department->save();

      return back()->withMessage(trans('global.department_edited'));

    }

    public function delete($id)
    {
      $department= Department::find($id);
      $department->delete();

      return back()->withMessage(trans('global.department_deleted'));

    }
}
