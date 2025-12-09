<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProduitController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $produits = Produit::all();

        return view('dashboard', compact('produits'));
    }

    public function create()
    {
        return view('produits.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nom'       => ['required', 'string', 'max:255'],
        'categorie' => ['required', 'string', 'max:255'],   
        'details'   => ['nullable', 'string'],
        'prix'      => ['required', 'numeric', 'min:0'],
        'image'     => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
    ]);

    $imagePath = $request->file('image')->store('produits', 'public');

        Produit::create([
        'nom'       => $request->nom,
        'categorie' => $request->categorie,   
        'details'   => $request->details,
        'prix'      => $request->prix,
        'image'     => $imagePath,
    ]);

    return redirect()->route('produits.index')
        ->with('success', 'Produit ajouté avec succès.');
}
    public function show($id)
    {
        $produit = Produit::findOrFail($id);

        return view('produits.show', compact('produit'));
    }

    public function edit($id)
    {
        $produit = Produit::findOrFail($id);

        return view('produits.edit', compact('produit'));
    }

  public function update(Request $request, Produit $produit)
{
    $validated = $request->validate([
        'nom'       => ['required', 'string', 'max:255'],
        'categorie' => ['required', 'string', 'max:255'],
        'details'   => ['nullable', 'string'],
        'prix'      => ['required', 'numeric', 'min:0'],
        'image'     => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
    ]);

    // Si une nouvelle image est uploadée, on la remplace
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('produits', 'public');
        $validated['image'] = $imagePath;
    }

    // ✅ MAJ de toutes les colonnes, y compris 'categorie'
    $produit->update($validated);

    return redirect()
        ->route('produits.index')
        ->with('success', 'Produit mis à jour avec succès.');
}



    public function destroy(Produit $produit)
{
    // Supprimer l'image associée si elle existe
    if ($produit->image) {
        Storage::disk('public')->delete($produit->image);
    }

    // Supprimer le produit
    $produit->delete();

    // Redirection avec message
    return redirect()->route('dashboard')->with('success', 'Produit supprimé avec succès.');
}
}
