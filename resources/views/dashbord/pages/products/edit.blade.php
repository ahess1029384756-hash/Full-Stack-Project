@extends('dashbord.layout.main')



@section('body')

              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Edit Products</h4>
                    <p class="card-description">Edit Products </p>
                    <form enctype="multipart/form-data" class="forms-sample" method="post" action="{{route('product.update',$product->id)}}">
                        @csrf
                        @method('put')
                      <div class="form-group">
                        @error('name')
                            <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label for="exampleInputName1">Name</label>
                        <input name="name" value="{{$product->name}}" class="form-control" id="exampleInputName1" placeholder="Name">
                      </div>
                      <div class="form-group" >
                         @error('price')
                            <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label for="exampleInputEmail3">price</label>
                        <input name="price"  value="{{$product->price}}" type="text" class="form-control" id="exampleInputEmail3" placeholder="price">
                      </div>

                      <div class="form-group" >
                         @error('sale')
                            <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label for="exampleInputEmail3">sale </label>
                        <input name="sale"  value="{{$product->sale}}" type="text" class="form-control" id="exampleInputEmail3" placeholder="sale">
                      </div>

                      <div class="form-group" >
                         @error('count')
                            <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label for="exampleInputEmail3">count </label>
                        <input name="count"  value="{{$product->count}}" type="text" class="form-control" id="exampleInputEmail3" placeholder="count">
                      </div>



                      <div class="form-group">
                         @error('cat_id')
                            <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label for="exampleSelectGender">Categories</label>
                        <select name="cat_id" class="form-control" id="exampleSelectGender">
                            @foreach ($cats as $cat)

                            <option @selected($product->cat_id==$cat->id) value="{{$cat->id}}">{{$cat->name}}</option>
                            @endforeach

                        </select>
                      </div>


                      <div class="form-group">
                         @error('img')
                            <p class="text-danger">{{$message}}</p>
                        @enderror
                         @error('img.*')
                            <p class="text-danger">{{$message}}</p>
                        @enderror
                        <label for="exampleInputCity1">image</label>
                        <input name="img[]" multiple type="file" class="form-control" id="exampleInputCity1" placeholder="image">
                      </div>



                      <button type="submit" class="btn btn-gradient-primary me-2">Submit</button>
                      <button class="btn btn-light">Cancel</button>
                    </form>
                  </div>
                </div>
              </div>

@endsection

