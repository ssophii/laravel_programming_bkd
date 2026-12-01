<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\AbsensiResource;
// use App\Models\Absensi;
use App\Models\User;

class Absensi extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Absensi::all();
        return AbsensiResource::collection($data);

    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal' => 'required|date',
            'status' => 'required|string',
            'user_id' => 'required|exists:users,id',
            'timestamp' => 'required|date',
        ]);

        $absensi = Absensi::create($data);
        return (new AbsensiResource($absensi));
    }

    /**
     * Display the specified resource.
     */
    public function show(Absensi $absensi)
    {
        return new AbsensiResource($absensi);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Absensi $absensi)
    {
        $absensi=$request->validate([
            'tanggal' => 'required|date',
            'status' => 'required|string',
            'user_id' => 'required|exists:users,id',
            'timestamp' => 'required|date',
        ]);
        $absensi->update($absensi);
        return (new AbsensiResource($absensi));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Absensi $absensi)
    {
        $absensi->delete();
        return response()->json(['message' => 'Absensi deleted successfully']);
    }
}
