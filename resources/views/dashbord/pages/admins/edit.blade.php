@extends('dashbord.layout.main')



@section('body')

              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Add New User</h4>
                    <p class="card-description"> Add New User </p>
                    <form enctype="multipart/form-data" class="forms-sample" method="post" action="{{route('admin.update' , $admin->id)}}">
                        @csrf
                        @method('put')
                      <div class="form-group">
                        @error('name')
                            <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label for="exampleInputName1">Name</label>
                        <input name="name" value="{{$admin->name}}" class="form-control" id="exampleInputName1" placeholder="Name">
                      </div>
                      <div class="form-group" >
                         @error('email')
                            <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label for="exampleInputEmail3">Email address</label>
                        <input name="email"  value="{{$admin->email}}" type="email" class="form-control" id="exampleInputEmail3" placeholder="Email">
                      </div>

                      <div class="form-group">
                         @error('gender')
                            <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label for="exampleSelectGender">Gender</label>
                        <select name="gender" class="form-control" id="exampleSelectGender">
                          <option @selected($admin->gender=='male') value="male">Male</option>
                          <option @selected($admin->gender=='female')  value="female">Female</option>
                        </select>
                      </div>

                         <div class="form-group">
                             @error('phone')
                            <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label for="exampleInputCity1">Phone</label>
                        <input name="phone"  value="{{$admin->phone}}" type="text" class="form-control" id="exampleInputCity1" placeholder="Phon Number">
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
                        <input name="city"  value="{{$admin->city}}" class="form-control" id="exampleInputCity1" placeholder="Location">
                      </div>

                      <button type="submit" class="btn btn-gradient-primary me-2">Submit</button>
                      <button class="btn btn-light">Cancel</button>
                    </form>
                  </div>
                </div>
              </div>

@endsection
