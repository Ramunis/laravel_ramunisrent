<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contracts;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\ContractsResource;


class ContractsController extends Controller
{
    public function index()
  {
    //$posts = Contracts::all();
    $posts = DB::table('contracts')
    ->join('servics', 'contracts.servic_id', '=', 'servics.id')
    ->join('districts', 'contracts.district_id', '=', 'districts.id')
    ->join('userprofiles', 'contracts.userprofile_id', '=', 'userprofiles.id')
    ->where('isarchive', false)
    ->select('contracts.*', 'servics.servic', 'districts.district', 'userprofiles.name','userprofiles.surname')
    ->get();

    return response()->json($posts);
  
  }

     public function filter()
  {
    $posts = DB::table('contracts')
    ->join('servics', 'contracts.servic_id', '=', 'servics.id')
    ->join('districts', 'contracts.district_id', '=', 'districts.id')
    ->join('userprofiles', 'contracts.userprofile_id', '=', 'userprofiles.id')
    ->select('contracts.*', 'servics.servic', 'districts.district', 'userprofiles.name','userprofiles.surname')
    ->paginate(2);

     return response()->json($posts);
  
  }

    public function showarchive()
  {
    //$posts = Contracts::all();
    $posts = DB::table('contracts')
    ->join('servics', 'contracts.servic_id', '=', 'servics.id')
    ->join('districts', 'contracts.district_id', '=', 'districts.id')
    ->join('userprofiles', 'contracts.userprofile_id', '=', 'userprofiles.id')
    ->where('isarchive', true)
    ->select('contracts.*', 'servics.servic', 'districts.district', 'userprofiles.name','userprofiles.surname')
    ->get();

    return response()->json($posts);
  
  }

   public function showrent()
  {
    $posts = DB::table('contracts')
    ->join('servics', 'contracts.servic_id', '=', 'servics.id')
    ->join('districts', 'contracts.district_id', '=', 'districts.id')
    ->join('userprofiles', 'contracts.userprofile_id', '=', 'userprofiles.id')
    ->where('servic_id', 1)
    ->where('isarchive', false)
    ->select('contracts.*', 'servics.servic', 'districts.district', 'userprofiles.name','userprofiles.surname')
    ->get();

    return response()->json($posts);
  
  }

   public function showshort()
  {
    $posts = DB::table('contracts')
    ->join('servics', 'contracts.servic_id', '=', 'servics.id')
    ->join('districts', 'contracts.district_id', '=', 'districts.id')
    ->join('userprofiles', 'contracts.userprofile_id', '=', 'userprofiles.id')
    ->where('servic_id', 2)
    ->where('isarchive', false)
    ->select('contracts.*', 'servics.servic', 'districts.district', 'userprofiles.name','userprofiles.surname')
    ->get();

    return response()->json($posts);
  
  }

  public function show($id)
  {
    //$post = Contracts::find($id);
    $post = DB::table('contracts')
    ->join('servics', 'contracts.servic_id', '=', 'servics.id')
    ->join('districts', 'contracts.district_id', '=', 'districts.id')
    ->join('userprofiles', 'contracts.userprofile_id', '=', 'userprofiles.id')
    ->where('contracts.id', $id)
    ->select('contracts.*', 'servics.servic', 'districts.district', 'userprofiles.name','userprofiles.surname')
    ->get();

    return response()->json($post);
  }

  public function search(Request $request)
  {
    $query = $request->input('adres');

    $post = DB::table('contracts')
    ->join('servics', 'contracts.servic_id', '=', 'servics.id')
    ->join('districts', 'contracts.district_id', '=', 'districts.id')
    ->join('userprofiles', 'contracts.userprofile_id', '=', 'userprofiles.id')
    ->where('contracts.adres', 'LIKE',  "%{$query}%")
    ->select('contracts.*', 'servics.servic', 'districts.district', 'userprofiles.name','userprofiles.surname')
    ->get();

    return response()->json($post);
  }
 
  public function store(Request $request)
  {
    $user = Auth::user();

    if (!$user) {
      return response()->json('Access denied');
    }

     $userid = DB::table('userprofiles')
    ->where('email', $user->email)
    ->select('id')
    ->first();


    $request->validate([
      'adres' => 'required|max:255',
      'img' => 'required',
    ]);
    //Contracts::create($request->all());
    $newcontract = new Contracts();
    $newcontract->adres = $request->input('adres');
    $newcontract->sq = $request->input('sq');
    $newcontract->level = $request->input('level');
    $newcontract->term = $request->input('term');
    $newcontract->price = $request->input('price');
    $newcontract->isarchive = false;
    $newcontract->img = $request->input('img');
    $newcontract->servic_id = $request->input('servic_id');
    $newcontract->district_id = $request->input('district_id');
    $newcontract->userprofile_id = $userid->id;

    $newcontract->save();
    
     return response()->json($newcontract);
  }
 
  public function update(Request $request, $id)
  {
     $user = Auth::user();

    if (!$user) {
      return response()->json('Access denied');
    }

     $userid = DB::table('userprofiles')
    ->where('email', $user->email)
    ->select('id')
    ->first();


    $request->validate([
      'adres' => 'required|max:255',
      'img' => 'required',
    ]);
    $post = Contracts::find($id);

    if ($post->userprofile_id!=$userid->id) { return response()->json('Access denied');}

    $post->update($request->all());

     return response()->json($request->all());
  }
  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy($id)
  {
     $user = Auth::user();

    if (!$user) {
      return response()->json('Access denied');
    }

     $userid = DB::table('userprofiles')
    ->where('email', $user->email)
    ->select('id')
    ->first();

    $post = Contracts::find($id);

    if ($post->userprofile_id!=$userid->id) { return response()->json('Access denied');}

    $post->delete();

    return response()->json($id);
  }

  public function rentdata()
  {
    $user = Auth::user();

    if (!$user) {
      return response()->json('Access denied');
    }

     $userid = DB::table('userprofiles')
    ->where('email', $user->email)
    ->select('id')
    ->first();

    $posts = DB::table('contracts')
    ->join('servics', 'contracts.servic_id', '=', 'servics.id')
    ->join('districts', 'contracts.district_id', '=', 'districts.id')
    ->join('userprofiles', 'contracts.userprofile_id', '=', 'userprofiles.id')
    ->where('userprofiles.id', $userid->id)
    ->select('contracts.*', 'servics.servic', 'districts.district', 'userprofiles.name','userprofiles.surname')
    ->get();

    return response()->json($posts);
  
  }

}
