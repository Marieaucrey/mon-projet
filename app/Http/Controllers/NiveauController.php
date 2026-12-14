<?php

namespace App\Http\Controllers;

use App\Models\Niveau;
use Illuminate\Http\Request;

class NiveauController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //pour afficher la liste des elements
      $niveaux=  Niveau::all();
        return view('niveau.principal',compact('niveaux'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //afficher formulaire d'ajout
        return view('niveau.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //envoyer une donnee en base de donne
        
        $request->validate(['libelle'=> 'required |string|max:225']);
        $data = Niveau::count();
        if($data < 7 ){
             Niveau::create([                  
             'libelle' => $request->libelle
             ]);  
             }                                
       
       
        
      return redirect()->route('niveau.index');
      
    }

    /**
     * Display the specified resource.
     */
    public function show(Niveau $niveau)
    {
        // afficher une ligne de donne a prtir de son id 
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Niveau $niveau)
    {
        // affiche le formule de modification d'une donne
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Niveau $niveau)
    {
        // modification d'une donne a partir de son id
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Niveau $niveau)
    {
        //supprimer une donne a partir de son id
        //r=fonctionalite rest full 
    }
}
