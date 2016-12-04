<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;

use Setting;

class SettingController extends Controller
{
  public function all()
  {
    $settings = Setting::all();
    return view('admin.settings')->with('settings', $settings)->with('title', trans('global.settings'));
  }

  public function edit($id)
  {
    $setting = Setting::get($id);
    if(!isset($setting)) abort(404);

    return view('admin.setting-form')->with('key', $id)->with('setting', $setting)->with('title', trans('global.edit_setting'));
  }

  public function update(Request $request, $id)
  {
    $setting = Setting::get($id);
    if(!isset($setting)) abort(404);

    Setting::set($id, trim($request->get('setting')));

    return back()->withMessage(trans('global.setting_edited'));

  }
}
