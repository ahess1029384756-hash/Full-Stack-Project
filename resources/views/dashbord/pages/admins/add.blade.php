@extends('dashbord.layout.main')



@section('body')

              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Add New User</h4>
                    <p class="card-description"> Add New User </p>
                    <form enctype="multipart/form-data" class="forms-sample" method="post" action="{{route('admin.store')}}">
                        @csrf
                      <div class="form-group">
                        @error('name')
                            <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label for="exampleInputName1">Name</label>
                        <input name="name" value="{{old('name')}}" class="form-control" id="exampleInputName1" placeholder="Name">
                      </div>
                      <div class="form-group" >
                         @error('email')
                            <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label for="exampleInputEmail3">Email address</label>
                        <input name="email"  value="{{old('email')}}" type="email" class="form-control" id="exampleInputEmail3" placeholder="Email">
                      </div>
                      <div class="form-group">
                         @error('password')
                            <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label for="exampleInputPassword4">Password</label>
                        <input name="password"  type="password" class="form-control" id="exampleInputPassword4" placeholder="Password">
                      </div>
                      <div class="form-group">
                         @error('gender')
                            <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label for="exampleSelectGender">Gender</label>
                        <select name="gender" class="form-control" id="exampleSelectGender">
                          <option @selected(old('gender')=='male') value="male">Male</option>
                          <option @selected(old('gender')=='female')  value="female">Female</option>
                        </select>
                      </div>

                         <div class="form-group">
                             @error('phone')
                            <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label for="exampleInputCity1">Phone</label>
                        <input name="phone"  value="{{old('phone')}}" type="text" class="form-control" id="exampleInputCity1" placeholder="Phon Number">
                      </div>

                      <div class="form-group">
                         @error('img')
                            <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label for="exampleInputCity1">image</label>
                        <input name="img" type="file" class="form-control" id="exampleInputCity1" placeholder="image">
                      </div>

                      <div class="form-group">
                         @error('city')
                            <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label for="exampleInputCity1">City</label>
                        <input name="city"  value="{{old('city')}}" class="form-control" id="exampleInputCity1" placeholder="Location">
                      </div>

                      <button type="submit" class="btn btn-gradient-primary me-2">Submit</button>
                      <button class="btn btn-light">Cancel</button>
                    </form>
                  </div>
                </div>
              </div>

@endsection
