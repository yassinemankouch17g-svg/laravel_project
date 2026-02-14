<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\Categorie;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $documents = Document::with(['categorie', 'historiques' => function($q) {
        $q->orderBy('date_action', 'desc');
    }])->get();
        return view('documents.index',compact('documents'));
    }
    private function ajouterHistorique(Document $document, string $action)
{
    $document->historiques()->create([
        'action' => $action,
        'date_action' => now()
    ]);
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Categorie::all() ;
        return view('documents.create',compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
                    'reference'   => 'required|string|max:2048',
                    'titre'       => 'required|string|max:255',
                    'description' => 'required|string',
                    'type'        => 'required|in:facture,contrat,rapport,autre',
                    'fichier'     => 'required|file|mimes:jpg,png,jpeg,svg|max:11000',
                    'statut'      => 'required|in:en_attente,valide,rejete',
                    'date_depot'  => 'required|date',
                    'montant'     => 'required|numeric|min:0',
                    'est_actif'   => 'boolean',
                    'categorie_id' => 'required|exists:categories,id',
]);
        $validated['fichier'] = $request->file('fichier')->store('documents','public');
        $document = Document::create($validated);

        $this->ajouterHistorique($document, 'création');

        return redirect()->route('documents.index') ;
    }

    /**
     * Display the specified resource.
     */
    public function show(Document $document)
    {
        $historiques = $document->historiques()->orderBy('date_action', 'desc')->get();
        return view('documents.show',compact('document','historiques'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Document $document)
    {
        return view('documents.edit',compact('document'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Document $document)
    {

        $validated = $request->validate([
                    'reference'   => 'required|string|max:2048',
                    'titre'       => 'required|string|max:255',
                    'description' => 'required|string',
                    'type'        => 'required|in:facture,contrat,rapport,autre',
                    'fichier'     => 'required|file|mimes:jpg,png,jpeg,svg|max:11000',
                    'statut'      => 'required|in:en_attente,valide,rejete',
                    'date_depot'  => 'required|date',
                    'montant'     => 'required|numeric|min:0',
                    'est_actif'   => 'boolean',
]);
        $validated['fichier'] = $request->file('fichier')->store('documents','public');
        $document->update($validated);

        $this->ajouterHistorique($document, 'modification');

        return redirect()->route('documents.index') ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Document $document)
    {
         $this->ajouterHistorique($document, 'suppression');
        $document->delete();

       
        return redirect()->route('documents.index');
    }
}
