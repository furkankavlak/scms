<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;

use App\Slide;

use Image;
use Validator;

class SlideController extends Controller
{

    public function all()
    {
      $slides = Slide::orderBy('id', 'desc')->get();
      return view('admin.slides')->with('slides', $slides)->with('title', trans('global.slides'));
    }

    public function add()
    {
      return view('admin.slide-form')->with('title', trans('global.add_slide'));
    }

    public function store(Request $request)
    {
      $validator = Validator::make($request->all(), [
        'title' => 'min:3',
        'text' => 'min:3',
        'image' => 'required|image',
      ]);

      if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }


      $slide = new Slide();
      $slide->title = trim($request->get('title'));
      $slide->text = trim(nl2br($request->get('text')));
      $slide->button_text = trim($request->get('button_text'));
      $slide->button_url = trim($request->get('button_url'));
      $slide->save();

      if($request->file('image')){
          $img = Image::make($request->file('image')->getRealPath());
          $filename  = $slide->id.substr(time(), 4, 6).rand(100,999);
          $img
            ->resize(1920, null, function ($constraint) { $constraint->aspectRatio(); $constraint->upsize(); } )
            ->save('images/slider/' . $filename . '.jpg');

          $slide->image = $filename;
          $slide->save();
      }

      return back()->withMessage(trans('global.slide_added'));

    }

    public function edit($id)
    {
      $slide = Slide::find($id);
      if(!$slide) abort(404);

      return view('admin.slide-form')->with('slide', $slide)->with('title', trans('global.edit_slide'));
    }

    public function update(Request $request, $id)
    {
      $validator = Validator::make($request->all(), [
        'title' => 'min:3',
        'text' => 'min:3',
        'image' => 'image',
      ]);

      if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }

      $slide = Slide::find($id);
      if(!$slide) abort(404);

      $slide->title = trim($request->get('title'));
      $slide->text = trim(nl2br($request->get('text')));
      $slide->button_text = trim($request->get('button_text'));
      $slide->button_url = trim($request->get('button_url'));
      $slide->save();

      if($request->file('image')){
          $img = Image::make($request->file('image')->getRealPath());
          $filename  = $slide->id.substr(time(), 4, 6).rand(100,999);
          $img
            ->resize(1920, null, function ($constraint) { $constraint->aspectRatio(); $constraint->upsize(); } )
            ->save('images/slider/' . $filename . '.jpg');

          $slide->image = $filename;
          $slide->save();
      }

      return back()->withMessage(trans('global.slide_edited'));

    }

    public function delete($id)
    {
      $slide = Slide::find($id);
      $slide->delete();

      return back()->withMessage(trans('global.slide_deleted'));
    }
}
