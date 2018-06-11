@extends('app2')
@section('head')
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
@stop
@section('content')
  <main>
    <div class="row">
      <div class="col l12 m12 s12 ">
        <div class="row">
          <div class="error col l5 m3 s3"><h1>Error $num</h1></div>
        </div>
        
        <center>
          <img src="images/main.png">
        </center>
      </div>
    </div>
  </main>
@stop
