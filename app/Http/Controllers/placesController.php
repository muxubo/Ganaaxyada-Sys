<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\places; 

class placesController extends Controller
{
    // 1. Soo bandhigista dhamaan Meelaha
    public function allplaces()
    {
        // Waxaan u bixisay $places si uu bogga liiska (All Places) u aqoonsado
        $places = places::latest()->get();
        return view('places.all_places', compact('places'));
    } // End Method

    // 2. Bogga Foomka Wax lagu darayo
    public function addplaces()
    {
        return view('places.add_place');
    } // End Method

    // 3. Keydinta Xogta Cusub (Store)
    public function storeplaces(Request $request)
    {
        // Hubi haddii talefonku hore u jiray
        $existingPhone = places::where('phone', $request->phone)->first();

        if ($existingPhone) {
            $notification = [
                'toastr' => 'Phone already exists. You can update it instead.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }

        // Keydi xogta tooska ah ee Table-ka places
        places::create([
            'name'      => $request->name,
            'phone'     => $request->phone,
            'place'     => $request->place,
            'instition' => $request->instition, // Hubi higgaadda database-kaaga (instition)
            'reg_date'  => $request->reg_date ?? now(),
        ]);

        return redirect()->route('places')->with([
            'toastr' => 'Place added successfully',
            'alert-type' => 'success'
        ]);
    } // End Method

    // 4. Bogga Faahfaahinta Hal Meel (View Single Record)
    public function viewplaces($id)
    {
        // Koodkani wuxuu si toos ah u soo helayaa xogta isaga oo aan raadinayn Department kale
        $places = places::findOrFail($id);
        return view('places.view', compact('places'));
    } // End Method 
    public function editplaces($id)
    {
       $places = places::findOrFail($id);
        return view('places.edit_place', compact('places'));
    } // End Method 

    // 5. Tirtirista (Delete)
    public function deleteplaces($id)
    {
        $place = places::findOrFail($id);
        $place->delete();

        return redirect()->back()->with([
            'message'    => 'Place successfully deleted.',
            'alert-type' => 'success'
        ]);
    } // End Method
}g