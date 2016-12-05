<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;

use App\Gallery;
use App\Photo;

use Validator;
use Image;

class GalleryController extends Controller
{

    public function all()
    {
      $galleries = Gallery::orderBy('id', 'asc')->get();
      return view('admin.galleries')->with('galleries', $galleries)->with('title', trans('global.galleries'));
    }

    public function add()
    {
      return view('admin.gallery-form')->with('title', trans('global.add_gallery'));
    }

    public function show($id)
    {
      $gallery = Gallery::find($id);
      if(!$gallery) abort(404);

      return view('admin.gallery')->with('gallery', $gallery)->with('title', $gallery->name);
    }

    public function store(Request $request)
    {
      $validator = Validator::make($request->all(), [
        'name' => 'required|min:3',
        'slug' => 'required|min:3|unique:galleries'
      ]);

      if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }

      $gallery = new Gallery();
      $gallery->name = trim($request->get('name'));
      $gallery->slug = trim($request->get('slug'));
      $gallery->event_id = intval($request->get('event'));
      $gallery->save();

      return redirect('management/gallery/show/'.$gallery->id);

    }

    public function edit($id)
    {
      $gallery = Gallery::find($id);
      if(!$gallery) abort(404);

      return view('admin.gallery-form')->with('gallery', $gallery)->with('title', trans('global.edit_gallery'));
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

      $gallery = Gallery::find($id);
      if(!$gallery) abort(404);

      $gallery->name = trim($request->get('name'));
      $gallery->slug = trim($request->get('slug'));
      $gallery->event_id = intval($request->get('event'));
      $gallery->save();

      return back()->withMessage(trans('global.gallery_edited'));

    }

    public function delete($id)
    {
      $gallery= Gallery::find($id);
      $gallery->delete();

      return back()->withMessage(trans('global.gallery_deleted'));

    }

    public function addPhoto(Request $request, $id)
    {
      $validator = Validator::make($request->all(), [
        'name' => 'required|min:3',
        'slug' => 'required|min:3'
      ]);

      if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }

      $gallery = Gallery::find($id);
      if(!$gallery) abort(404);

      /* Photo Upload Start */
      if($request->file('photo')){


          $img = Image::make($request->file('photo')->getRealPath());
          $filename  = $gallery->id.'-'.trim($request->get('slug')).'-'.substr(time(), 4, 6).rand(100,999);

          $img->backup();
          $img
            ->resize(1080, null, function ($constraint) { $constraint->aspectRatio(); $constraint->upsize(); } )
            ->save('images/gallery/big/' . $filename . '.jpg');

          $img->reset();
          $img
            ->resize(720, null, function ($constraint) { $constraint->aspectRatio(); $constraint->upsize(); })
            ->save('images/gallery/medium/' . $filename . '.jpg');

          $img->reset();
          $img
            ->resize(250, null, function ($constraint) { $constraint->aspectRatio(); $constraint->upsize(); })
            ->crop(250,250)
            ->save('images/gallery/small/' . $filename . '.jpg');

          $photo = new Photo();
          $photo->gallery_id = $gallery->id;
          $photo->name = trim($request->get('name'));
          $photo->photo = $filename;
          $photo->save();
      }
      /* Photo Upload End */

      return back()->withMessage(trans('global.photo_added'));
    }

    public function deletePhoto($id)
    {
      $photo= Photo::find($id);
      $photo->delete();

      return back()->withMessage(trans('global.photo_deleted'));

    }
}
