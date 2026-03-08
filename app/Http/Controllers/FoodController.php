<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    public function index()
    {
        $foods = Food::all();
        return view('index', compact('foods'));
    }

    public function store(Request $req)
    {
        $image = $req->file('image')->store('foods', 'public');

        Food::create([
            'name' => $req->name,
            'price' => $req->price,
            'qty' => $req->qty,
            'image' => $image,   // path to storage/app/public
            'description' => $req->description
        ]);
        return redirect('/');
    }
    public function update(Request $req)
    {
        $update = Food::findOrFail($req->id);

        if ($req->image) {
            $image = $req->file('image')->store('foods', 'public');
            $update->image = $image;
        }

        $update->update([
            'name' => $req->name,
            'price' => $req->price,
            'qty' => $req->qty,
            'description' => $req->description
        ]);

        return redirect()->back();
    }

    public function destroy($id)
    {
        Food::destroy($id);
        return redirect()->back();
    }
}
