
<!doctype html>
<html lang="en">

    <head>
        
        <meta charset="utf-8" />
        <title>Recover Password | Meeting Minutes</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
        <meta content="Themesdesign" name="author" />
        <!-- App favicon -->
        <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/dhb.ico') }}?v=2">

        <!-- Bootstrap Css -->
        <link href="{{asset('assets/css/bootstrap.min.css')}}" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="{{asset('assets/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="{{asset('assets/css/app.min.css')}}" id="app-style" rel="stylesheet" type="text/css" />

    </head>

    @php 
 
 $setting = App\Models\Setting::find(1);
 @endphp 

    <body class="auth-body-bg">
        <div class="bg-overlay"></div>
        <div class="wrapper-page">
            <div class="container-fluid p-0">
                <div class="card">
                    <div class="card-body">
    
                        <div class="text-center mt-4">
                            <div class="mb-3">
                                <a href="" class="auth-logo">
                                   
                                    <img id="showImage" class="img-circle" style="width: 150px; height: 150px;" src="{{ asset($setting->logo) }}" />
                                </a>
                            </div>
                        </div>
    
                        <h4 class="text-muted text-center font-size-18"><b>Reset Password</b></h4>
    
                        <div class="p-3">
                            <form class="form-horizontal mt-3" action="{{ route('password.email') }}" method="post">
                                    @csrf
                                  @if(session()->has('status'))
                                        <div class="alert alert-success mb-4">
                                            {{ session('status') }}
                                        </div>
                                    @elseif(session()->has('error'))
                                        <div class="alert alert-danger mb-4">
                                            {{ session('error') }}
                                        </div>
                                    @else
                                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                                            Enter Your <strong>E-mail</strong> to receive password reset instructions.
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    @endif



    
                                <div class="form-group mb-3">
                                    <div class="col-xs-12">
                                        <input class="form-control @error('email') is-invalid @enderror" name="email" type="email" required="" placeholder="Email">
                                    </div>
                                     @error('email')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                </div>
    
                                <div class="form-group pb-2 text-center row mt-3">
                                    <div class="col-12">
                                        <button class="btn btn-info w-100 waves-effect waves-light" type="submit">Send Email</button>
                                    </div>
                                </div>
                                 <div class="form-group mb-0 row mt-2">
                                    <div class="col-sm-12 mt-3">
                                        <div class="text-center">
                                               Remembered your password?         <a href="{{ route('login') }}" ><i class="mdi mdi-lock"></i> Login here.</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- end cardbody -->
                </div>
                <!-- end card -->
            </div>
            <!-- end container -->
        </div>
        <!-- end -->
        

        <!-- JAVASCRIPT -->
        <script src="{{asset('assets/libs/jquery/jquery.min.js')}}"></script>
        <script src="{{asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
        <script src="{{asset('assets/libs/metismenu/metisMenu.min.js')}}"></script>
        <script src="{{asset('assets/libs/simplebar/simplebar.min.js')}}"></script>
        <script src="{{asset('assets/libs/node-waves/waves.min.js')}}"></script>

        <script src="{{asset('assets/js/app.js')}}"></script>

    </body>
</html>