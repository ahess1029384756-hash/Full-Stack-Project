<x-navbar/>

  <!-- Start Page Header -->
    <div class="page-header">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="breadcrumb">
              <a href="{{ route('index') }}"><i class="icon-home"></i> Home</a>
              <span class="crumbs-spacer"><i class="fa fa-angle-double-right"></i></span>
              <span class="current">Login</span>
              <h2 class="entry-title">Login page</h2>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- End Page Header -->

    <!-- Start Content -->
    <div id="content">
      <div class="container">
        <div class="row">
          <div class="col-md-12 col-lg-6 col-lg-offset-3">
            <div class="login">
              <div class="login-form-container">
                <div class="login-text">
                  <h3>Login</h3>
                  <p>Please login using your account details below.</p>
                </div>
                <!-- Login Form Start -->
                <form class="login-form" action="{{ route('user.login_check', absolute: false) }}" method="POST" role="form">
                  @csrf
                  @if ($errors->any())
                    <div class="alert alert-danger">
                      @foreach ($errors->all() as $error)
                        <p class="mb-0">{{ $error }}</p>
                      @endforeach
                    </div>
                  @endif
                  <div class="form-group">
                    <div class="controls">
                      <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Email" required>
                    </div>
                  </div>
                  <div class="form-group">
                    <div class="controls">
                      <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                  </div>
                  <div class="button-box">
                    <div class="login-toggle-btn">
                        <input type="checkbox" name="remember">
                        <label>Remember me</label>
                        <a href="#">Forgot Password?</a>
                    </div>
                    <button type="submit" class="btn btn-common log-btn">Login</button>
                    <p class="mt-3">Don't have an account? <a href="{{ route('user.register_form') }}">Register</a></p>
                  </div>
                </form>
                <!-- Login Form End -->
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

     <x-footer/>
