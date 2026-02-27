<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>

</head>
<body>
    <div class ="card mb-4">
    <div class ="card-header">Categories</div>
    <div class ="card-body">
        <div class="row">
            <div class ="list-unstyled mb-0">
                @foreach ($categories as $category)
                 <li><a href="#!">{{$category }}</a></li>
                    
                @endforeach
            </div>
        </div>
    </div>

    </div>
    
</body>
</html>
