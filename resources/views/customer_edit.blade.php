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
        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        Customer Form
                    </div>
                    <div class="card-body">
                        <form action="{{route('customer.update',$customer->id)}}" method="post">
                            @csrf
                            <div>
                                <label for="">Name:</label>
                                <input class="form-control" type="text" name="name" id="name" value="{{$customer->name}}" placeholder="Enter The Name">
                                @error('name')
                                    <h6 class="text-danger">{{ $message }}</h6>
                                @enderror
                            </div>

                            <div>
                                <label for="">Email:</label>
                                <input class="form-control" type="text" name="email" id="email" value="{{$customer->email}}" placeholder="Enter The Email">
                                @error('email')
                                    <h6 class="text-danger">{{ $message }}</h6>
                                @enderror
                            </div>

                            <div>
                                <label for="">Phone:</label>
                                <input class="form-control" type="text" name="phone" id="phone" value="{{$customer->phone}}" placeholder="Enter The Phone">
                                @error('phone')
                                    <h6 class="text-danger">{{ $message }}</h6>
                                @enderror
                            </div>
                            @php
                                $skills= is_array($customer->skill) ? $customer->skill:explode(',',$customer->skill);
                            @endphp
                            <div>
                                <input type="checkbox" name="skill[]" id="html" value="html" @checked(in_array('html', $skills))>
                                <label for="html">HTML</label>
                                <input type="checkbox" name="skill[]" id="css" value="css" @checked(in_array('css', $skills))> 
                                <label for="css">CSS</label>
                                <input type="checkbox" name="skill[]" id="java" value="java" @checked(in_array('java', $skills))>
                                <label for="html">JAVA</label>
                            </div>

                            <div>
                                <input type="radio" name="gender" id="male" value="male" @if ($customer->gender =='male')
                                    checked
                                @endif>
                                <label for="male">MALE</label>
                                <input type="radio" name="gender" id="female" value="female" @if ($customer->gender =='female')
                                    checked
                                @endif>
                                <label for="male">FEMALE</label>
                            </div>

                            <div>
                                <input type="range" name="age" id="age" min="18" max="100" value="{{$customer->age}}">
                                @error('age')
                                    <h6 class="text-danger">{{ $message }}</h6>
                                @enderror
                            </div>

                            <div>
                                <select name="city" id="city">
                                    <option value="" selected disabled>City</option>
                                    <option value="lahore" @selected( $customer->city =='lahore')>LAHORE</option>
                                    <option value="islamabad" @selected( $customer->city =='islamabad')>islamabad</option>
                                </select>
                                @error('city')
                                    <h6 class="text-danger">{{ $message }}</h6>
                                @enderror
                            </div>

                            <div class="card-footer m-2">
                                <button class="btn btn-success float-end" type="submit">CustomerUpdate</button>
                            </div>
                        </form>
                    </div>
                </div>
        </div>
     </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>