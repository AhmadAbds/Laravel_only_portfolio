<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AchievementController extends Controller
{
    public function index()
    {
        $Achievements = Achievement::all();
        $Achievements = $Achievements->map(function($Achievement){
            return [
                'image' => $Achievement->image_url
            ];
        });
           if ($Achievements->isEmpty()) {
            return response()->json(["message" => 'not found data of Achievements'] , 404);
        }
        return response()->json([
            "status" => 'success'
            ,
            "data" => $Achievements] , 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image',
        ]);
    $imagePath = $request->file('image')->store('Achievement', 'public');
        $Achievement = Achievement::create([
            'image' => $imagePath
        ]);
        $Achievement->save();
        
         return response()->json([
            "status" => 'success'
            ,
            "data" => $Achievement] , 200);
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
            'image' => 'required|image',
        ]);
        $Achievement = Achievement::find($id);
      if (empty($Achievement)) {
            return response()->json(["message" => "data of Achievement not found"]);
        }
        

     if ($request->hasFile("image")) {
             $imagePath = $request->file('image')->store('Achievement', 'public');
             Storage::disk('public')->delete($Achievement->image);
             $Achievement->update(['image' => $imagePath]);
         }
    return response()->json($Achievement , 200); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
          $Achievement = Achievement::find($id);
         if (empty($Achievement)) {
            return response()->json(["message" => "data of Achievement not found"]);
        }
        if ($Achievement->image && Storage::disk('public')->exists($Achievement->image)) {
        Storage::disk('public')->delete($Achievement->image);
    }
        $Achievement->delete();
        return response()->json(["message" => "delete data of Achievement successfully"]);
    }
}
