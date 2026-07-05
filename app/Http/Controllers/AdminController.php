<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Sections;
use Illuminate\Support\Facades\Hash;
use Image;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Imagick\Driver;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function AdminDestroy(Request $request) {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

         $notification = array(
            'toastr' => ' You have been logged out successfully. See you again soon!',
            'alert-type' => 'info'
        );


        return redirect('/login')->with($notification);
    } // End Method 

 

  public function YourProfile(){

        $id = Auth::user()->id;
        $profile = User::find($id);
        return view('admin.your_profile',compact('profile'));


    }// End Method

 

   
        public function ProfileStore(Request $request){

            $id = Auth::user()->id;
            $data = User::find($id);
            $data->name = $request->name;
            $data->email = $request->email;
            $data->phone = $request->phone;

                if ($request->hasFile('photo')) {
                $existingImagePath = public_path($data->photo);
                if (file_exists($existingImagePath) && is_file($existingImagePath)) {
                    unlink($existingImagePath);
                }

                $manager = ImageManager::gd();
                $name_gen = hexdec(uniqid()) . '.' . $request->file('photo')->getClientOriginalExtension();
                $img = $manager->read($request->file('photo'));
                $img->resize(225, 225);
                $img->toPng(80)->save(base_path('public/upload/admin_image/' . $name_gen));

                $data->photo = $name_gen;
            }
    
    
                
            $data->save();
    
            $notification = array(
                'toastr' => 'Your profile updated successfully',
                'alert-type' => 'success'
            );
    
            return redirect()->back()->with($notification);
    
    
        }// End Method 

    public function ChangePassword(){
        return view('admin.change_password');
    }// End Method 



    public function UpdatePassword(Request $request){

        /// Validation 
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed',

        ]);

        /// Match The Old Password 
        if (!Hash::check($request->old_password, auth::user()->password)) {

             $notification = array(
            'toastr' => 'Old Password Does not Match!!',
            'alert-type' => 'error'
             ); 
            return back()->with($notification);
           
        }

        //// Update The New Password 

        User::whereId(auth()->user()->id)->update([
            'password' => Hash::make($request->new_password)
        ]);

            $notification = array(
            'toastr' => 'Password Changed Successfully',
            'alert-type' => 'success'
             ); 
            return back()->with($notification);

    }// End Method 









    public function AllUsers(){

        $users = User::latest()->get();
        return view('users.all_users',compact('users'));
    }// End Method 

  

     public function AddUser(){
        $roles = Role::all();
        $sections = Sections::where('status',1)->latest()->get();
        return view('users.add_user',compact('roles','sections'));
    }// End Method 



    public function StoreUser(Request $request){

    $user = new User();
    $user->name = $request->name;
    $user->email = $request->email;
    $user->phone = $request->phone;
    $user->section_id = $request->section_id;
    $user->password = Hash::make($request->password);
    $user->save();

    // Assign role
    if ($request->roles) {
        $user->assignRole($request->roles);
    }

    $notification = array(
        'toastr' => 'User Saved Successfully',
        'alert-type' => 'success'
    );

    return redirect()->route('all.users')->with($notification);  
}


    public function Edituser($id){
        $roles = Role::all();
        $sections = Sections::where('status',1)->latest()->get();
        $user = User::findOrFail($id);
        return view('users.edit_user',compact('roles','user','sections'));
    
    }// End Method 

    
public function UpdateUser(Request $request)
{
    $admin_id = $request->id;

    $user = User::findOrFail($admin_id);
    $user->name = $request->name;
    $user->email = $request->email;
    $user->phone = $request->phone;
    $user->section_id = $request->section_id;
    $user->save();

    // Sync roles
    $user->roles()->detach();
    if ($request->roles) {
        $user->assignRole($request->roles);
    }

    $notification = array(
        'toastr' => 'User Updated Successfully',
        'alert-type' => 'success'
    );

    return redirect()->route('all.users')->with($notification);
}



public function DeleteUser($id){

    $user = User::findOrFail($id);
    if (!is_null($user)) {
        $user->delete();
    }

    $notification = array(
        'toastr' => ' User Deleted Successfully',
        'alert-type' => 'success'
    );

    return redirect()->back()->with($notification); 

}// End Method 


public function ResetUserPassword(Request $request, $id)
{
    // Find the user by ID
    $user = User::find($id);

    $hashedPassword = Hash::make($request->input('password'));

    $user->password = $hashedPassword;
    $user->save();

    $notification = [
        'toastr' => 'Password updated successfully',
        'alert-type' => 'success'
    ];

    return redirect()->back()->with($notification);
}


}
