<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\placesController;
use App\Http\Controllers\categoryController;
use App\Http\Controllers\punishmentsController;
use App\Http\Controllers\ReportsGController;





Route::get('/', function () {
    return view('welcome');
});



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/logout', [AdminController::class, 'AdminDestroy'])->name('admin.logout');




Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

});


Route::middleware('auth')->group(function () {
Route::get('/your/profile', [AdminController::class, 'YourProfile'])->name('your.profile');
Route::post('/profile/store', [AdminController::class, 'ProfileStore'])->name('profile.store');
Route::get('/edit/profile/store/{id}', [AdminController::class, 'EditProfileStore'])->name('edit.profile.store');
Route::get('/change/password', [AdminController::class, 'ChangePassword'])->name('change.password');
Route::post('/update/password', [AdminController::class, 'UpdatePassword'])->name('update.password');

});

Route::middleware('auth')->group(function () {

   Route::controller(AdminController::class)->group(function(){

    Route::get('/users' , 'AllUsers')->name('all.users');
    Route::get('/add/user' , 'AddUser')->name('add.user');
    Route::post('/store/user','StoreUser')->name('user.store');
    Route::get('/edit/user/{id}','Edituser')->name('edit.user');
    Route::post('/update/user','UpdateUser')->name('user.update');
    Route::get('/delete/user/{id}','DeleteUser')->name('delete.user');
    Route::post('/reset/user/{id}','ResetUserPassword')->name('reset.user.password');

});


   Route::controller(SectionController::class)->group(function(){

    Route::get('/sections' , 'sectionsList')->name('sections')->middleware('permission:sections.menu');
    Route::post('/store/section' , 'storeSection')->name('store.section');
    Route::post('/update/section/{id}' , 'updateSection')->name('update.section');
    Route::get('/active/section/{id}' , 'activateSection')->name('activate.section');
    Route::get('/disable/section/{id}' , 'disableSection')->name('disable.section');
    Route::get('/delete/section/{id}' , 'deleteSection')->name('delete.section');
});
 

 Route::controller(placesController::class)->group(function(){

    Route::get('/places' , 'allplaces')->name('places');
    Route::get('/add/places' , 'addplaces')->name('add.places');
    Route::post('/store/places' , 'storeplaces')->name('store.places');
    Route::get('/edit/places/{id}' , 'editplaces')->name('edit.places');
    Route::get('/view/places/{id}' , 'viewplaces')->name('view.places');
    Route::post('/update/places/{id}' , 'updateplaces')->name('update.places');
    Route::get('/active/places/{id}' , 'activateplaces')->name('activate.places');
    Route::get('/disable/places/{id}' , 'disableplaces')->name('disable.places');
    Route::get('/delete/places/{id}' , 'deleteplaces')->name('delete.places');
  
});
  Route::get('/places/edit/{id}', [PlacesController::class, 'EditPlaces'])->name('edit.places');
   Route::post('/places/update/{id}', [PlacesController::class, 'UpdatePlaces'])->name('update.places');

 


   //Permission All Route 
   Route::controller(RoleController::class)->group(function(){
    Route::get('/all/permission','AllPermission')->name('all.permission')->middleware('permission:role.and.users');
    Route::get('/add/permission','AddPermission')->name('add.permission')->middleware('permission:role.and.users');
    Route::post('/store/permission','StorePermission')->name('permission.store');
    Route::get('/edit/permission/{id}','EditPermission')->name('edit.permission');
   
   Route::post('/update/permission/{id}','UpdatePermission')->name('permission.update');
      Route::get('/delete/permission/{id}','DeletePermission')->name('delete.permission');
   
   });

//Roles All Route 
Route::controller(RoleController::class)->group(function(){

    Route::get('/all/roles','AllRoles')->name('all.roles')->middleware('permission:role.and.users');
    //Route::get('/add/roles','AddRoles')->name('add.roles');
    Route::post('/store/roles','StoreRoles')->name('roles.store');
    Route::get('/edit/roles/{id}','EditRoles')->name('edit.roles');
   
   Route::post('/update/roles/{id}','UpdateRoles')->name('roles.update');
    Route::get('/delete/roles/{id}','DeleteRoles')->name('delete.roles');
   
   });


///Add Roles in Permission All Route 
Route::controller(RoleController::class)->group(function(){

    Route::get('/add/roles/permission','AddRolesPermission')->name('add.roles.permission')->middleware('permission:role.and.users');
     Route::post('/role/permission/store','StoreRolesPermission')->name('role.permission.store');
   
      Route::get('/all/roles/permission','AllRolesPermission')->name('all.roles.permission')->middleware('permission:role.and.users');
   
     Route::get('/admin/edit/roles/{id}','AdminEditRoles')->name('admin.edit.roles');
   
       Route::post('/role/permission/update/{id}','RolePermissionUpdate')->name('role.permission.update');
   
     Route::get('/admin/delete/roles/{id}','AdminDeleteRoles')->name('admin.delete.roles');
    
   });

Route::controller(ReportController::class)->group(function(){

    Route::get('/reports' , 'reportView')->name('report.view')->middleware('permission:reports.menu');
    Route::post('/report/by/forum/pdf' , 'reportByForumPdf')->name('report.by.forum.pdf');
    Route::post('/report/by/section/pdf' , 'reportBySectionPdf')->name('report.by.section.pdf');
    
    // Halkan ayaa laga saxay (Wuxuu hadda wacayaa function-ka rasmiga ah ee Controller-ka)
    Route::post('/your/forum/report/pdf' , 'reportByForumPdf')->name('your.forum.report.pdf');
    
    // Hubi haddii aad leedahay reportBySectionPdf in halkan lagu saxo iyo in kale
    Route::post('/your/section/report/pdf' , 'reportBySectionPdf')->name('your.section.report.pdf');
    
    Route::get('/reports/places', 'placesReport')->name('reports.places');
    Route::get('/reports/category', 'categoryReport')->name('reports.category');
    Route::get('/reports/punishments', 'punishmentsReport')->name('reports.punishments');


});


 Route::controller(categoryController::class)->group(function(){
    Route::get('/category', 'allcategory')->name('category');
    Route::get('/add/category', 'addcategory')->name('add.category');
    Route::post('/store/category', 'storecategory')->name('store.category');
    Route::get('/view/category/{id?}', 'viewcategory')->name('view.category');
    Route::post('/update/category', 'updatecategory')->name('update.category');
    Route::get('/delete/category/{id}', 'deletecategory')->name('delete.category');
});
Route::controller(punishmentsController::class)->group(function(){
    Route::get('/punishments', 'allpunishments')->name('punishments');
    Route::get('/add/punishments', 'addpunishments')->name('add.punishments');
    Route::post('/store/punishments', 'storepunishments')->name('store.punishments');
    Route::get('/view/punishments/{id?}', 'viewpunishments')->name('view.punishments');
    Route::post('/update/punishments', 'updatepunishments')->name('update.punishments');
    Route::get('/delete/punishments/{id}', 'deletepunishments')->name('delete.punishments');
});




Route::controller(ReportsGController::class)->group(function () {
    
    // Waxaan u beddelnay '/generate-reports' si uusan ugu dhex dambayn koodhkii hore
    Route::get('/generate-reports', 'index')->name('reports.index');

    // Jidadka PDF-ka ee hoose sidooda u daa
    Route::post('/reports/places/download', 'generatePlacesReport')->name('reports.places.download');
    Route::post('/reports/category/download', 'generateCategoryReport')->name('reports.category.download');
    Route::post('/reports/punishments/download', 'generatePunishmentsReport')->name('reports.punishments.download');
    Route::post('/reports/sections/download', 'generateSectionsReport')->name('reports.sections.download');
});

});//End Middleware

