<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sections;
use Str;
use Illuminate\Validation\Rule;

class SectionController extends Controller
{
    public function sectionsList(){
      
        $data = Sections::latest()->get();

    return view('sections.list',compact('data'));

    }// End Method 

    public function storeSection(Request $request){

    $validatedData = $request->validate([
        'name'  => [
            
        ],
    ],[
        'name.unique' => 'This section already exists under the selected forum and department.',
    ]);

    $uuid = Str::uuid()->toString();

    Sections::create([
        
        'name'          => $request->name,
        'status'        => 1,
    ]);

    return back()->with([
        'toastr' => 'Section added successfully',
        'alert-type' => 'success'
    ]);
}

  

    public function updateSection(Request $request, $id)
{
    $section = Sections::find($id);

    if (!$section) {
        return back()->with([
            'toastr' => 'Section not found.',
            'alert-type' => 'error'
        ]);
    }

    $request->validate([
     
        'name'          => [
         
        ]
    ],[
        'name.unique' => 'This section already exists under this forum & department.',
    ]);

    $section->update([
        'name'          => $request->name,
        'status'        => $request->status ?? $section->status,
    ]);

    return back()->with([
        'toastr' => 'Section updated successfully',
        'alert-type' => 'success'
    ]);
}

     public function activateSection($id){
        Sections::findOrFail($id)->update(['status' => 1]);
    
        $notification = array(
            'toastr' => 'Section activated successfully.',
            'alert-type' => 'success'
        );
    
        return redirect()->back()->with($notification);
    
    
    }// End Method
     public function disableSection($id){
        Sections::findOrFail($id)->update(['status' => 0]);
    
        $notification = array(
            'toastr' => 'Section disabled successfully.',
            'alert-type' => 'success'
        );
    
        return redirect()->back()->with($notification);
    
    
    }// End Method

      public function deleteSection($id){
        
      $section =    Sections::findOrFail($id);
      $section->delete();
      $notification = array(
            'toastr' => 'Section deleted successfully.',
            'alert-type' => 'success'
        );
    
        return redirect()->back()->with($notification);
    
    
    }// End Method
}
