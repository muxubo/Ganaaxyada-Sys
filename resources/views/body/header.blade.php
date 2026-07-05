 @php

$id = Auth::user()->id;
$profile = App\Models\User::find($id);



@endphp
 
 
 <header id="page-topbar">
                <div class="navbar-header">
                    <div class="d-flex">
                        <!-- LOGO -->
                        <div class="navbar-brand-box">
                            <a href="" class="logo logo-dark">
                                <span class="logo-sm">
                                    <img src="{{asset('assets/images/logo-sm.png')}}" alt="logo-sm" height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="{{asset('assets/images/logo-dark.png')}}" alt="logo-dark" height="20">
                                </span>
                            </a>
                            <a href="" class="logo logo-light">
                                <span class="logo-sm">
                                    <img src="{{asset('assets/images/logo-sm.png')}}" alt="logo-sm-light" height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="{{asset('assets/images/logo.png')}}" alt="logo" height="50">
                                </span>
                            </a>
                        </div>

                        <button type="button" class="btn btn-sm px-3 font-size-24 d-lg-none header-item" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content">
                            <i class="ri-menu-2-line align-middle"></i>
                        </button>

                    </div>
                    <h4 class="text-center text-white">System-ka Ganaaxyada</h4>

                    <div class="d-flex">
                        <div class="dropdown d-inline-block user-dropdown">
                            <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img class="rounded-circle header-profile-user" src="{{ (!empty($profile->photo)) ? url('upload/admin_image/'.$profile->photo) : url('upload/no_image.png') }}"
                                    alt="Header Avatar">
                                <span class="d-none d-xl-inline-block ms-1">{{ $profile->name ? explode(' ', $profile->name)[0] : '' }}</span>
                                <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <!-- item-->
                                <a class="dropdown-item" href="{{route('your.profile')}}"><i class="ri-user-line align-middle me-1"></i> Profile</a>
                                <a class="dropdown-item" href="{{route('change.password')}}"><i class="mdi mdi-key align-middle me-1"></i> Change Password</a>
                              
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-danger" href="{{route('admin.logout')}}"><i class="ri-shut-down-line align-middle me-1 text-danger"></i> Logout</a>
                            </div>
                        </div>

            
                    </div>
                </div>
            </header>
    
                <div class="topnav">
                    <div class="container-fluid">
                        <nav class="navbar navbar-light navbar-expand-lg topnav-menu">
    
                            <div class="collapse navbar-collapse" id="topnav-menu-content">
                                <ul class="navbar-nav">

                                    <li class="nav-item">
                                        <a class="nav-link" href="{{url('/dashboard')}}">
                                            <i class="mdi mdi-home me-2"></i> Dashboard
                                        </a>
                                    </li>
                                      @if (Auth::user()->can('sections.menu'))
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{url('/sections')}}">
                                            <i class="ri-community-line me-2"></i> Sections
                                        </a>
                                    </li>
                                    @endif
                                      <li class="nav-item">
                                        <a class="nav-link" href="{{url('/places')}}">
                                            <i class="ri-community-line me-2"></i> Places
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link" href="{{url('/category')}}">
                                            <i class="ri-community-line me-2"></i> category
                                        </a>
                                    </li>
                                     
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{url('/punishments')}}">
                                            <i class="ri-community-line me-2"></i> punishments
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link" href="{{url('/reportsG')}}">reportsG
                                            <i class="ri-community-line me-2"></i> 
                                        </a>
                                    </li>



                                      @if (Auth::user()->can('reports.menu'))
                                       <li class="nav-item">
                                        <a class="nav-link" href="{{url('/reports')}}">
                                            <i class="mdi mdi-file-document-multiple me-2"></i> Reports
                                        </a>
                                    </li>
                                    @endif
                                    @if (Auth::user()->can('role.and.users'))
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{url('/users')}}">
                                            <i class="ri-key-2-fill me-2"></i> Users
                                        </a>
                                    </li>
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#" id="topnav-apps" role="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ri-admin-line me-2"></i>Role & Permission <div class="arrow-down"></div>
                                        </a>
                                        <ul class="dropdown-menu" aria-labelledby="topnav-apps">
                                            <li><a href="{{route('all.permission')}}" class="dropdown-item">Permissions</a></li>
                                            <li><a href="{{route('all.roles')}}" class="dropdown-item">Roles</a></li>
                                            <li><a href="{{route('add.roles.permission')}}" class="dropdown-item">Assign Permissions</a></li>
                                            <li><a href="{{route('all.roles.permission')}}" class="dropdown-item">Roles in Permissions</a></li>
                                        </ul>
                                    </li>
                                    @endif
    
                                </ul>
                            </div>
                        </nav>
                    </div>
                </div>