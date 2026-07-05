<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\punishments;

class punishmentsController extends Controller
{
    // 1. Liiska dhamaan Punishments
    public function allpunishments()
    {
        $data = punishments::latest()->get();
        return view('punishments.all_punishments', compact('data'));
    }

    // 2. Bogga lagu daro Punishment
    public function addpunishments()
    {
        return view('punishments.add_punishments');
    }

    // 3. Kaydinta Punishment cusub
    public function storepunishments(Request $request)
    {
        $request->validate([
            'gv' => 'required',
            'received_by' => 'required',
        ]);

        punishments::insert([
            'gv' => $request->gv,
            'received_by' => $request->received_by,
            'description' => $request->description,
            'date' => $request->date,
            'created_at' => now(),
        ]);

        return redirect()->route('punishments')->with([
            'toastr' => 'Punishment added successfully',
            'alert-type' => 'success'
        ]);
    }

    // 4. Bogga View/Edit Punishment
    public function viewpunishments($id = null)
    {
        if ($id) {
            $punishments = punishments::findOrFail($id);
            return view('punishments.edit_punishments', compact('punishments'));
        }
        return redirect()->route('punishments');
    }

    // 5. Wax ka beddelka Punishment (Update)
    public function updatepunishments(Request $request)
    {
        $id = $request->id;

        punishments::findOrFail($id)->update([
            'gv' => $request->gv,
            'received_by' => $request->received_by,
            'description' => $request->description,
            'date' => $request->date,
            'updated_at' => now(),
        ]);

        return redirect()->route('punishments')->with([
            'toastr' => 'Punishment updated successfully',
            'alert-type' => 'success'
        ]);
    }

    // 6. Tirtirista Punishment
    public function deletepunishments($id)
    {
        punishments::findOrFail($id)->delete();
        return redirect()->route('punishments')->with([
            'toastr' => 'Punishment deleted successfully',
            'alert-type' => 'success'
        ]);
    }
}