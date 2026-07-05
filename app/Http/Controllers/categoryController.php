<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\category; 

class categoryController extends Controller
{
    // 1. Soo bandhigista dhamaan Categories (Bogga Shaxda)
    public function allcategory()
    {
        $data = category::latest()->get();
        // Waxaan u baaqaynaa category.all_category mar haddii aad list rabtay
        return view('category.all_category', compact('data'));
    }

    // 2. Marka la riixo Add New, wuxuu dib u soo celinayaa shaxda (maadaama Modal la isticmaalayo)
    public function addcategory()
    {
        return redirect()->route('category');
    }

    // 3. Kaydinta Category cusub (Name iyo Amount)
    public function storecategory(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'amount' => 'required|numeric',
        ]);

        category::insert([
            'name' => $request->name,
            'amount' => $request->amount,
            'created_at' => now(),
        ]);

        return redirect()->route('category')->with([
            'toastr' => 'Category added successfully',
            'alert-type' => 'success'
        ]);
    }

    // 4. Marka la riixo Edit, wuxuu dib u soo celinayaa shaxda (maadaama Modal la isticmaalayo)
    public function viewcategory($id = null)
    {
        return redirect()->route('category');
    }

    // 5. Cusboonaysiinta Category (Update)
    public function updatecategory(Request $request)
    {
        $id = $request->id;

        $request->validate([
            'name' => 'required',
            'amount' => 'required|numeric',
        ]);

        category::findOrFail($id)->update([
            'name' => $request->name,
            'amount' => $request->amount,
            'updated_at' => now(),
        ]);

        return redirect()->route('category')->with([
            'toastr' => 'Category updated successfully',
            'alert-type' => 'success'
        ]);
    }

    // 6. Tirtirista Category (Delete)
    public function deletecategory($id)
    {
        category::findOrFail($id)->delete();
        return redirect()->route('category')->with([
            'toastr' => 'Category deleted successfully',
            'alert-type' => 'success'
        ]);
    }
}