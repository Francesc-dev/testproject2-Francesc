<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use App\Models\Llocs;

class LlocsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $llocs = Llocs::all();

        return Inertia::render('Llocs', [
            'user' => $user,
            'llocs' => $llocs,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->has('name') && $request->has('categoria') && $request->has('ciutat') && $request->has('descripcio') && $request->has('valoracio')) {
            Llocs::insert(['name' => $request->input('name'), 'categoria' => $request->input('categoria'), 'ciutat' => $request->input('ciutat'), 'descripcio' => $request->input('descripcio'), 'valoracio' => $request->input('valoracio'), 'created_at' => now()]);
            Inertia::flash(['message' => 'Lloc creat correctament']);
            return;
        };

        Inertia::flash(['message' => 'Faltan valors']);
        return;
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
    }
  
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        
    }

    public function search($id)
    {
        if ($id != 0) {
            $llocs = Llocs::where('categoria', $id)->get();
        } else {
            $llocs = Llocs::get();
        }

        return response()->json(['llocs' => $llocs]);
    }
}
