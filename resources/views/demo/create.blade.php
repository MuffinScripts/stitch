    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <h2>Create demo page</h2>
        <div>
            @if($errors->any())
            <ul>
                @foreach($errors->all() as $error)
                <li>{{$error}}</li>
                @endforeach
</ul>   

@endif
        </div>
        <form method="post" action="{{route('demo.store')}}">
    @csrf
    @method('post')
        <div>
            <label for="">First name</label>
            <input type="text" name="FirstName">
        </div>
            <div>
            <label for="">Last name</label>
            <input type="text" name="LastName">
        </div>    <div>
            <label for="">qty</label>
            <input type="number" name="qty">
        </div>    <div>
            <label for="">text</label>
            <input type="text" name="text">
        </div>    <div>
            <label for="">price</label>
            <input type="number" name="price">
        </div>    

        <div>
            <input type="submit">
        </div>
        </form>
    </body>
    </html>