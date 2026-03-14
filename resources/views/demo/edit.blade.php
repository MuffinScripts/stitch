    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <h2>Edit page</h2>
        <div>
            @if($errors->any())
            <ul>
                @foreach($errors->all() as $error)
                <li>{{$error}}</li>
                @endforeach
</ul>   

@endif
        </div>
        <form method="post"action="{{route('demo.update', ['demo' => $demo])}}">
    @csrf
    @method('put')
        <div>
            <label for="">First name</label>
            <input type="text" name="FirstName" value="{{$demo->FirstName}}"> 
        </div>
            <div>
            <label for="">Last name</label>
            <input type="text" name="LastName" value="{{$demo->LastName}}">
        </div>    <div>
            <label for="">qty</label>
            <input type="number" name="qty" value="{{$demo->qty}}">
        </div>    <div>
            <label for="">text</label>
            <input type="text" name="text" value="{{$demo->text}}">
        </div>    <div>
            <label for="">price</label>
            <input type="number" name="price" value="{{$demo->price}}">
        </div>    

        <div>
            <input type="submit" value="update">
        </div>
        </form>
    </body>
    </html>