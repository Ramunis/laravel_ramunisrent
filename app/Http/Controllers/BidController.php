<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\Bids;
use App\Models\Contracts;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;


class BidController extends Controller
{
    //
      public function mybids()
  {

    $user = Auth::user();

    if (!$user) {
      return response()->json('Access denied');
    }

     $userid = DB::table('userprofiles')
    ->where('email', $user->email)
    ->select('id')
    ->first();

    $posts = DB::table('bids')
    ->join('contracts', 'bids.contract_id', '=', 'contracts.id')
    ->join('statuses', 'bids.status_id', '=', 'statuses.id')
    ->join('userprofiles', 'bids.userowner_id', '=', 'userprofiles.id')
    ->where('bids.userclient_id', $userid->id)
    ->select('bids.*', 'contracts.adres', 'statuses.status', 'userprofiles.name','userprofiles.surname')
    ->get();

    return response()->json($posts);
  
  }

     public function myclients()
  {

    $user = Auth::user();

    if (!$user) {
      return response()->json('Access denied');
    }

     $userid = DB::table('userprofiles')
    ->where('email', $user->email)
    ->select('id')
    ->first();

    $posts = DB::table('bids')
    ->join('contracts', 'bids.contract_id', '=', 'contracts.id')
    ->join('statuses', 'bids.status_id', '=', 'statuses.id')
    ->join('userprofiles', 'bids.userclient_id', '=', 'userprofiles.id')
    ->where('bids.userowner_id', $userid->id)
    ->select('bids.*', 'contracts.adres', 'statuses.status', 'userprofiles.name','userprofiles.surname')
    ->get();

    return response()->json($posts);
  
  }

   public function create(Request $request)
  {

    $user = Auth::user();

    if (!$user) {
      return response()->json('Access denied');
    }

     $userid = DB::table('userprofiles')
    ->where('email', $user->email)
    ->select('id')
    ->first();

     $newbid = new Bids();
    $newbid->contract_id = $request->input('contract_id');
    $newbid->userclient_id = $userid->id;
    $newbid->userowner_id = $request->input('userowner_id');
    $newbid->status_id = 1;

    $newbid->save();

    return response()->json($newbid);
  
  }
  
    public function cancel(Request $request, $id)
  {

     $user = Auth::user();

    if (!$user) {
      return response()->json('Access denied');
    }

     $userid = DB::table('userprofiles')
    ->where('email', $user->email)
    ->select('id')
    ->first();

    $post = Bids::find($id);

    if ($post->userowner_id!=$userid->id) { return response()->json('Access denied');}



    //Contracts::create($request->all());

    $post->status_id = 3;

    $post->update();
    
     return response()->json($post);
  }

  public function agree(Request $request, $id)
  {

     $user = Auth::user();

    if (!$user) {
      return response()->json('Access denied');
    }

     $userid = DB::table('userprofiles')
    ->where('email', $user->email)
    ->select('id')
    ->first();

    $post = Bids::find($id);

    if ($post->userowner_id!=$userid->id) { return response()->json('Access denied');}

     DB::transaction(function () use ($request,$userid,$post ): void {

    $post->status_id = 2;
    $post->update();

    $cont = Contracts::find($post->contract_id);
    $cont->isarchive = true;
    $cont->update();


     });

   
    
     return response()->json($post);
  }

  
}
