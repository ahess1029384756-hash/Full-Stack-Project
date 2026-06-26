<x-navbar/>

  <!-- Start Page Header -->
    <div class="page-header">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="breadcrumb">
              <a href="{{ route('index') }}"><i class="icon-home"></i> Home</a>
              <span class="crumbs-spacer"><i class="fa fa-angle-double-right"></i></span>
              <span class="current">Register</span>
              <h2 class="entry-title">Register page</h2>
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
                  <h3>Register</h3>
                  <p>Create your account using the form below.</p>
                </div>
                <!-- Register Form Start -->
                <form class="login-form" action="{{ route('user.register_store', absolute: false) }}" method="POST" role="form">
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
                      <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Full Name" required>
                    </div>
                  </div>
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
                  <div class="form-group">
                    <div class="controls">
                      <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
                    </div>
                  </div>
                  <div class="button-box">
                    <button type="submit" class="btn btn-common log-btn">Register</button>
                    <p class="mt-3">Already have an account? <a href="{{ route('user.login_form') }}">Login</a></p>
                  </div>
                </form>
                <!-- Register Form End -->
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

     <x-footer/>
