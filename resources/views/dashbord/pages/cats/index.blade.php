@extends('dashbord.layout.main')






@section('body')
           <div class="row">
              <div class="col-lg-6 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Basic Table</h4>
                    <p class="card-description"> Add class <code>.table</code>
                    </p>
                    <table class="table">
                      <thead>
                        <tr>
                          <th>#</th>
                          <th>Name</th>
                          <th>Number of products</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach ($cats as $key => $value)

                        <tr>
                            <td>{{++$key}}</td>
                            <td>{{$value->name}}</td>
                            <td>{{$value->product_count}} </td>
                            <td>
                                <form action="{{route("cat.destroy",$value->id)}}" method="post">
                                    @method('delete')
                                    @csrf
                                    <button class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>

                        @endforeach
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>


                <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Catogriy Form</h4>
                    <p class="card-description"> Catogriy form layout </p>
                    <form class="forms-sample" method="POST" action="{{route('cat.store')}}">
                        @csrf
                      <div class="form-group row">
                        @error('name')

                        <p class="btn btn-danger">{{$message}}</p>

                        @enderror
                        <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Category</label>
                        <div class="col-sm-9">
                          <input type="text" name="name" class="form-control" id="exampleInputUsername2" placeholder="Categroy name">
                        </div>
                      </div>



                      <button type="submit" class="btn btn-gradient-primary me-2">Submit</button>
                      <button class="btn btn-light">Cancel</button>
                    </form>
                  </div>
                </div>
              </div>
              </div>

@endsection
