<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body>
    <div class="container">
        <!-- ya jab data database me save hu ga tab message show hu ga ok  -->
        @if ($message = Session::get('success'))
            <div class="alert alert-success">
                <strong>{{$message}}</strong>
            </div>
        @endif
        <!-- ya message tab show hu ga jab data delete hu ga ok -->
         @if ($message=Session::get('danger'))
             <div class="alert alert-danger">
                <strong>{{$message}}</strong>
             </div>
         @endif
         <!-- ya data jab update hu gaye tab message ata ha  -->
          @if ($message=Session::get('primary'))
              <div class="alert alert-primary">
                <strong>{{$message}}</strong>
              </div>
          @endif
        <!-- ya es leye jab kohe input fiel khale hu ga tu ya errors uper show hu ge form ke uper -->
         @if ($errors->any())
             @foreach ($errors->all() as $error )
                 <h5 class="text-danger">{{$error}}</h5>
             @endforeach
         @endif
        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        Customer Form
                    </div>
                    <div class="card-body">
                        <form action="{{route('customer.save')}}" method="post">
                            @csrf
                            <div>
                                <label for="">Name:</label>
                                <input class="form-control" type="text" name="name" id="name" placeholder="Enter The Name">
                                @error('name')
                                    <h6 class="text-danger">{{ $message }}</h6>
                                @enderror
                            </div>

                            <div>
                                <label for="">Email:</label>
                                <input class="form-control" type="text" name="email" id="email" placeholder="Enter The Email">
                                @error('email')
                                    <h6 class="text-danger">{{ $message }}</h6>
                                @enderror
                            </div>

                            <div>
                                <label for="">Phone:</label>
                                <input class="form-control" type="text" name="phone" id="phone" placeholder="Enter The Phone">
                                @error('phone')
                                    <h6 class="text-danger">{{ $message }}</h6>
                                @enderror
                            </div>

                            <div>
                                <input type="checkbox" name="skill[]" id="html" value="html">
                                <label for="html">HTML</label>
                                <input type="checkbox" name="skill[]" id="css" value="css">
                                <label for="css">CSS</label>
                                <input type="checkbox" name="skill[]" id="java" value="java">
                                <label for="html">JAVA</label>
                            </div>

                            <div>
                                <input type="radio" name="gender" id="male" value="male">
                                <label for="male">MALE</label>
                                <input type="radio" name="gender" id="female" value="female">
                                <label for="male">FEMALE</label>
                            </div>

                            <div>
                                <input type="range" name="age" id="age" min="18" max="100">
                                @error('age')
                                    <h6 class="text-danger">{{ $message }}</h6>
                                @enderror
                            </div>

                            <div>
                                <select name="city" id="city">
                                    <option value="" selected disabled>City</option>
                                    <option value="lahore">LAHORE</option>
                                    <option value="islamabad">islamabad</option>
                                </select>
                                @error('city')
                                    <h6 class="text-danger">{{ $message }}</h6>
                                @enderror
                            </div>

                            <div class="card-footer m-2">
                                <button class="btn btn-success float-end" type="submit">SAVE</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        All Customer Data
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <thead>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Skills</th>
                                    <th>Gender</th>
                                    <th>Age</th>
                                    <th>City</th>
                                    <th>Action</th>
                                </thead>
                            </tr>
                            @foreach ($customers as $customer )
                                <tr>
                                    <td>{{$customer->name}}</td>
                                    <td>{{$customer->email}}</td>
                                    <td>{{$customer->phone}}</td>
                                    <td>{{$customer->skill}}</td>
                                    <td>{{$customer->gender}}</td>
                                    <td>{{$customer->age}}</td>
                                    <td>{{$customer->city}}</td>
                                    <td>
                                        <a href="{{route('customer.delete',$customer->id)}}">
                                            <button class="btn btn-danger" type="submit">Delete</button>
                                        </a>

                                        <a href="{{route('customer.edit',$customer->id)}}">
                                            <button class="btn btn-success" type="submit">Edit</button>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>