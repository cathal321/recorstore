<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Record;

class ListController extends Controller
{
   public function listitem(Request $request)
   {
        $record = new Record();
        $record -> artist=$request->artist;
        $record -> title=$request->title;
        $record -> condition=$request->condition;
        $record -> price=$request->price;

        $record->save();
        return redirect()->back();
   }
}
