<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Demo; // ✅ Correct model

class demoController extends Controller
{
  public function index (){
    $products= demo::all();
    return view ('demo.index', ['demo'=> $products]);

    }
  
    public function create (){
return view ('demo.create');
    }
  
    // public function store(Request $request){
    //   dd($request);
    // }

    public function store(Request $request)
    {
      $data= $request->validate([
        'FirstName'=> 'required',
        'LastName'=> 'required',
        'qty'=> 'required|numeric',
        'text'=> 'nullable',
        'price'=> 'required|numeric',
      ]);
       
        // Demo::create($data);
        // return redirect(route('demo.index'))->with('success', 'Data Inserted Successfully!');

        $newProduct = Demo::create($data);
        return redirect(route('demo.index')); 
   
      }

      public function edit(demo $demo)
      {
        return view('demo.edit',['demo' => $demo]);

      }

         public function update(demo $demo, Request $request)
      {
          $data= $request->validate([
        'FirstName'=> 'required',
        'LastName'=> 'required',
        'qty'=> 'required|numeric',
        'text'=> 'nullable',
        'price'=> 'required|numeric',
      ]);
           $demo->  update($data);
        return redirect(route('demo.index'))-> with('success', 'product update successfulyy') ;  

      }


      public function destroy(demo $demo)
      {
        $demo -> delete();
        return redirect(route('demo.index'))-> with('success', 'product delete successfulyy') ;  

      }
  }
