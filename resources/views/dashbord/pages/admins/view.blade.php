@extends('dashbord.layout.main')



@section('body')

<a href="{{route('admin.create')}}" class="btn btn-gradient-primary  text-light mb-3">Add New User</a>

              <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Inverse table</h4>
                    <p class="card-description"> Add class <code>.table-dark</code>
                    </p>
                    <table class="table table-dark">
                      <thead>
                        <tr>
                          <th> # </th>
                          <th> img</th>
                          <th> Name</th>
                          <th> Email</th>
                          <th> Gender </th>
                          <th> Phone </th>
                          <th> City </th>
                          <th> Action </th>
                        </tr>
                      </thead>
                      <tbody>
                       @foreach ($Admins as $key=>$value)

                       <tr>
                           <td> {{++$key}} </td>
                           <td> <img src="{{asset('storage/' .$value->img)}}" alt=""> </td>
                           <td> {{$value->name}}</td>
                           <td>  {{$value->email}}</td>
                           <td>  {{$value->gender}} </td>
                           <td>  {{$value->phone}} </td>
                           <td>  {{$value->city}} </td>
                           <td class="d-flex gap-3">
                               <a class="btn btn-primary" href="{{route('admin.edit' , $value->id)}}">edit</a>
                               <form action="{{route('admin.destroy',$value->id)}}" method="post">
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

@endsection
