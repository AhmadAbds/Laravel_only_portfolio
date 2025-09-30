<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Header;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeaderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $headers = Header::all();
        $headers = $headers->map(function($header){
            return [
                'id' => $header->id,
                'name' => $header->name,
                'my_jop' => $header->my_jop,
                'description' => $header->description,
                'profile_image' => $header->image_url
            ];
        });
           if ($headers->isEmpty()) {
            return response()->json(["message" => 'not found headers'] , 404);
        }
        return response()->json([
            "status" => 'success'
            ,
            "data" => $headers] , 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'my_jop' => 'required|string',
            'description' => 'required|string' ,
            'profile_image' => 'required|image'
        ]);
    $imagePath = $request->file('profile_image')->store('header', 'public');
        $header = Header::create([
            'name' => $request->name,
            'my_jop' => $request->my_jop,
            'description' => $request->description,
            'profile_image' => $imagePath
        ]);
        $header->save();
        
         return response()->json([
            "status" => 'success'
            ,
            "data" => $header] , 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
    
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
      $request->validate([
            'name' => 'required|string',
            'my_jop' => 'required|string',
            'description' => 'required|string' ,
            'profile_image' => 'image|sometimes'
        ]);
        $header =Header::find($id);
      if (empty($header)) {
            return response()->json(["message" => "header not found"]);
        }
         $data = [
        'name' => $request->name,
        'my_jop' => $request->my_jop,
        'description' => $request->description
    ];

     if ($request->hasFile("profile_image")) {
             $imagePath = $request->file('profile_image')->store('header', 'public');
             Storage::disk('public')->delete($header->profile_image);
             $header->update(['profile_image' => $imagePath]);
         }
    

    $header->update($data);

    return response()->json($header , 200);
           
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
          $header = Header::find($id);
         if (empty($header)) {
            return response()->json(["message" => "header not found"]);
        }
        if ($header->profile_image && Storage::disk('public')->exists($header->profile_image)) {
        Storage::disk('public')->delete($header->profile_image);
    }
        $header->delete();
        return response()->json(["message" => "delete data of header successfully"]);
    }
}
