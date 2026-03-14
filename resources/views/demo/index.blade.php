    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <h1> demo names</h1>
        <div>
   @if(session()->has('success'))
   <div>
    {{session('success')}}
   </div>
   @endif 
   </div>     
   <div>
            <table>
                <tr>
                    <th>id</th>
                    <th>firstname</th>
                    <th>lname</th>
                    <th>qty</th>
                    <th>price</th>
                    <th>text</th>
                </tr>   
                @foreach($demo as $demo)
                <tr>
                    <td>{{$demo->id}}</td>
                    <td>{{$demo->FirstName}}</td>
                    <td>{{$demo->LastName}}</td>
                    <td>{{$demo->qty}}</td>
                    <td>{{$demo->price}}</td>
                    <td>{{$demo->text}}</td>
                    <td>
                        <a href="{{route('demo.edit', ['demo' => $demo])}}">Edit</a>
                    </td>
                    <td>
                        <form method="post" action="{{route('demo.destroy', ['demo' => $demo])}}">

                            @csrf
                            @method('delete')
                            <input type="submit" value="delete">
                        </form>
                    </td>
</tr>
@endforeach
                </table>
        </div>
    </body>
    </html>