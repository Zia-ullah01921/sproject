<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

</head>

<body>
    <div class="container-fluied">
        <div class="row">
            <dv class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        All Api Data
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                            <th>Name</th>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Street</th>
                            <th>Suite</th>
                            <th>City</th>
                            <th>Zipcode</th>
                            <th>Latitude</th>
                            <th>Longitude</th>
                            <th>Phone</th>
                            <th>Website</th>
                            
                        </tr>
                        @foreach ($data as $user )
                        <tr>
                            <td>{{ $user['name'] }}</td>
                            <td>{{ $user['username'] }}</td>
                            <td>{{ $user['email'] }}</td>
                            <td>{{ $user['address']['street'] ?? 'N/A' }}</td>
                            <td>{{ $user['address']['suite'] ?? 'N/A' }}</td>
                            <td>{{ $user['address']['city'] ?? 'N/A' }}</td>
                            <td>{{ $user['address']['zipcode'] ?? 'N/A' }}</td>
                            <td>{{ $user['address']['geo']['lat'] ?? 'N/A' }}</td>
                            <td>{{ $user['address']['geo']['lng'] ?? 'N/A' }}</td>
                            <td>{{ $user['phone'] }}</td>
                            <td>{{ $user['website'] }}</td>
                            <td>{{ $user['company']['name'] ?? 'N/A' }}</td>
                        </tr>
                        @endforeach
                        </table>
                    </div>
                </div>
            </dv>
        </div>
    </div>
</body>

</html>