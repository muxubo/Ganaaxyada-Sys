<!doctype html>
<html lang="en">

    <head>
        
        <meta charset="utf-8" />
        <title> Meeting Minutes.</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="" name="description" />
        <meta content="Themesdesign" name="author" />
        <!-- App favicon -->
        <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/dhb.ico') }}?v=2">

        <!-- Bootstrap Css -->
        <link href="{{asset('assets/css/bootstrap.min.css')}}" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="{{asset('assets/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="{{asset('assets/css/app.min.css')}}" id="app-style" rel="stylesheet" type="text/css" />

        <!-- iziToast -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css">
    </head>
    <style>
.password-wrapper {
  position: relative;
  width: 100%;
}

.password-wrapper input {
  width: 100%;
  padding-right: 40px; /* space for the eye icon */
}

.password-wrapper .toggle-password {
  position: absolute;
  top: 50%;
  right: 10px;
  transform: translateY(-50%);
  cursor: pointer;
  color: #666;
  user-select: none;
}
</style>


    <body class="auth-body-bg">
        <div class="bg-overlay"></div>
        <div class="wrapper-page">
            <div class="container-fluid p-0">
                <div class="card">
                    <div class="card-body">

                        <div class="text-center mt-4">
                            <div class="mb-3">
                                <a href="" class="auth-logo">
                                   <img id="showImage" class="img-circle" style="width: 150px; height: 150px;" src="" />
                                </a>
                            </div>
                        </div>
    
                        <h4 class="text-muted text-center font-size-18"><b>Sign In</b></h4>
    
                        <div class="p-3">
    <form class="form-horizontal mt-3" method="POST" action="{{ route('login') }}">
        @csrf
        @error('email')
            <span class="text-danger"> {{ $message }} </span>
        @enderror

        <div class="form-group mb-3 row">
            <div class="col-12">
                 <label>Email:</label>
                <input class="form-control @error('email') is-invalid @enderror" type="email" value="admin@gmail.com" name="email" placeholder="Email" autocomplete="off">
            </div>
        </div>

      <div class="form-group mb-3 row">
  <div class="col-12">
    <label>Password:</label>
    <div class="float-end">
      <a href="{{ route('password.request') }}" class="text-small">
        <i class="mdi mdi-lock"></i> Forgot your password?
      </a>
    </div>

    <div class="password-wrapper">
      <input
        type="password"
        id="passwordInput"
        name="password" value="111"
        class="form-control @error('password') is-invalid @enderror"
        placeholder="Password"
      />
      <i class="fas fa-eye toggle-password" id="togglePassword"></i>
    </div>
  </div>
</div>

        <div class="form-group mb-3 text-center row mt-3 pt-1">
            <div class="col-12">
                <button class="btn btn-info w-100 waves-effect waves-light" type="submit">Log In</button>
            </div>
        </div>
    </form>
</div>
                        <!-- end -->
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

   <!-- iziToast -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

    <!-- Toast Notifications -->
    <script>
        $(document).ready(function () {
            @if(session('alert-type') == 'success')
                iziToast.success({ message: '{{ session('toastr') }}', position: 'topRight' });
            @elseif(session('alert-type') == 'error')
                iziToast.error({ message: '{{ session('toastr') }}', position: 'topRight' });
            @elseif(session('alert-type') == 'info')
                iziToast.info({ message: '{{ session('toastr') }}', position: 'topRight' });
            @elseif(session('alert-type') == 'warning')
                iziToast.warning({ message: '{{ session('toastr') }}', position: 'topRight' });
            @endif
        });
    </script>

        <script>
    function togglePassword() {
        const passwordField = document.getElementById("passwordInput");
        passwordField.type = passwordField.type === "password" ? "text" : "password";
    }
</script>

<script>
  document.getElementById('togglePassword').addEventListener('click', function () {
    const passwordInput = document.getElementById('passwordInput');
    const icon = this;
    if (passwordInput.type === 'password') {
      passwordInput.type = 'text';
      icon.classList.remove('fa-eye');
      icon.classList.add('fa-eye-slash');
    } else {
      passwordInput.type = 'password';
      icon.classList.remove('fa-eye-slash');
      icon.classList.add('fa-eye');
    }
  });
</script>
    </body>
</html>
