@extends('dashbord.layout.main')



@section('body')

<a href="{{route('product.create')}}" class="btn btn-gradient-primary  text-light mb-3">Add New Product</a>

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
                          <th> price</th>
                          <th> sale </th>
                          <th> count </th>
                          <th> Category </th>
                          <th> Action </th>
                        </tr>
                      </thead>
                      <tbody>
                    @foreach ($products as $key=>$value)
                    <tr>
                        <td> {{++$key}} </td>
                        <td>
                           @foreach ($value->image as $k=>$img)
                           <img src="{{asset('storage/' .$img->img)}}" alt="">

                           @endforeach
                        </td>
                        <td> {{$value->name}}</td>
                        <td>  {{$value->price}}</td>
                        <td>  {{$value->sale}} </td>
                        <td>  {{$value->count}} </td>
                        <td>  {{$value['cat']['name']}} </td>
                        <td class="d-flex gap-3">
                            <a class="btn btn-primary" href="{{route('product.edit' , $value->id)}}">edit</a>
                            <form action="{{route('product.destroy',$value->id)}}" method="post">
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
