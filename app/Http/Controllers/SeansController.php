<?php

namespace App\Http\Controllers;  // ← ОБЯЗАТЕЛЬНО!

use Illuminate\Http\Request;
use App\Models\Seans;           // ← ДОБАВИЛИ!

class SeansController extends Controller
{
    public function index()
    {
        $seansy = \App\Models\Seans::with(['klient', 'kosmetolog', 'okazannyeUslugi.usluga'])->get();
        return view('seansy.index', compact('seansy'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
