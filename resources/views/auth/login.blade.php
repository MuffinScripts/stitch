


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="shortcut icon" href="{{ asset('public/assets/images/fav.png') }}">

<link rel="stylesheet" href="style.css">
<style>
@import url(https://fonts.googleapis.com/css?family=Lobster);

* {
  margin: 0;
  padding: 0;
  -moz-box-sizing: border-box;
  box-sizing: border-box;
  user-select:none;
}

body {
  margin: 0;
  padding: 0;
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: Arial, sans-serif;
  background: #fff; /* white background */
  overflow: hidden; /* prevent scrollbars */
  position: relative;
}

/* remove the old dark overlay */
body::before {
  content: none;
}
/* 🔴 Red Lines Background Animation */
.background {
  transform: rotate(-35deg);
  transform-origin: left top;
  position: fixed;
  top: 0;
  left: -50%;
  height: 100%;
  width: 200%;
  opacity: 1;
  z-index: -1; /* behind everything */
}#background-line .line {
  position: fixed;
  top: 0;
  width: 25px;
  height: 300%;
  /* Rainbow, but red is repeated more so it dominates */
  background: linear-gradient(
    to bottom,
    red 0%,
    red 15%,        /* extra red */
    orange 25%,     
    yellow 40%,     
    red 50%,        /* another red stop */
    green 60%,      
    blue 75%,       
    indigo 85%,     
    violet 95%,     
    red 100%        /* close again with red */
  );
  background-size: 100% 300%;
  opacity: 0;
  animation: run 15s linear infinite, colorShift 6s ease-in-out infinite alternate;
  z-index: -1;
}

@keyframes run {
  0%   { top: -300%; opacity: 1; }
  50%  { top: 0; }
  100% { top: 300%; }
}

@keyframes colorShift {
  0% { background-position: 0% 0%; }
  100% { background-position: 0% 100%; }
}



.login {
    position: absolute;
    top: 50%;
    left: 50%;
    margin: -10rem 0 0 -10rem;
    width: 20rem;
    height: 20rem;
    padding: 3em;
    background: #fff;
    border-radius: 50%;
    overflow: hidden;
    transition: all 1s ease;
    perspective: 1000px; /* Enable 3D */
  }
  
  .header {
    position: absolute;
    left: 0;
    top: 0;
    z-index: 1;
    width: 20rem;
    height: 20rem;
    background: #000;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background-color: #ffffff  !important;

  }
  
  .flip-container {
    width: 80%;
    height: 80%;
    transform-style: preserve-3d;
    transition: transform 1s ease;
    position: relative;
  }
  
  .logo-side,
  .text-side {
    position: absolute;
    width: 100%;
    height: 100%;
    backface-visibility: hidden;
    display: flex;
    align-items: left;
    justify-content: center;
  }
  
  .logo-side {
    width: 100%;
    height: 100%;
    object-fit: contain; /* or cover if you want full fit */
    transform: scale(1.4); /* Zoom in logo */
  }
  .text-side {
    color: black;
    font-size: 1rem; /* Increased for better visibility */
    font-weight: bold ;
    transform: rotateY(180deg) translateX(-50%); /* Shifted more to the left */
    writing-mode: vertical-rl;
    text-orientation: upright;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .login:hover .flip-container {
    transform: rotateY(180deg) translateX(-20px); /* Flip and slide */
  }
  
  /* Loader (keeps your old design) */
  .loader {
    display: none; /* Your loader styles can stay here */
  }
.login:hover > .header, .login.clicked > .header {
  width: 3rem;
}
.login:hover > .header > .text, .login.clicked > .header > .text {
  font-size: 1rem;
  -webkit-transform: rotate(-90deg);
  transform: rotate(-90deg);
}
.login.loading > .header {
  width: 20rem;
  transition:all 1s ease;
}
.header {
    position: absolute;
    left: 0;
    top: 0;
    z-index: 1;
    width: 20rem;
    height: 20rem;
    background: hsla(0, 5%, 0%, 1);
    transition: width 0.5s ease-in-out;
    overflow: hidden;
  }
  
  .header-logo {
    width: 100%;
    height: 100%;
    object-fit: contain; /* Keeps image proportions */
    display: block;
    transition: all 0.5s ease-in-out;
  }
  
  /* Hover and click effect (rotate or shrink) */
  .login:hover .header-logo,
  .login.clicked .header-logo {
    transform: rotate(-90deg) scale(0.7);
  }
.login.loading > .header > .loader {
  display: block;
}

.header > .text {
  display: block;
  width: 100%;
  height: 100%;
  font-size: 5rem;
  text-align: center;
  line-height: 20rem;
  color: hsla(255,255%,255%,1);
  transition: all 0.5s ease-in-out;
}
.header > .loader {
  display: none;
  position: absolute;
  left: 5rem;
  top: 5rem;
  width: 10rem;
  height: 10rem;
  border-left: 10px solid hsla(255, 255%, 255%, 1);
  border-bottom:10px solid hsla(255,255%,255%,1);
  border-right:10px solid hsla(255,255%,255%,1);
  border-top: 8px solid hsla(255,255%,255%,1);
  border-radius: 50%;
  box-shadow:inset 2px 2px 2px 2px hsla(0, 5%, 0%, 1);
  animation: loading 2s linear infinite;
}
.header > .loader:after {
  content: "";
  position: absolute;
  left: 4.15rem;
  top: -0.5rem;
  width: 1rem;
  height: 1rem;
  background: hsla(1, 75%, 55%, 1);
  border-radius: 50%;
  border-right: 1px solid hsla(1, 75%, 55%, 1);
  
}
.header > .loader:before {
  content: "";
  position: absolute;
  left: 3.4rem;
  top: -0.5rem;
  width: 0;
  height: 0;
  border-right: 1rem solid hsla(1, 75%, 55%, 1);
  border-top: 0.5rem solid transparent;
  border-bottom: 0.5rem solid transparent;
}

@keyframes loading {
  50% {
  border-left: 10px solid hsla(1, 95%, 25%, 1);
  border-bottom:10px solid hsla(1, 95%, 25%, 1);
  border-right:10px solid hsla(1, 95%, 25%, 1);
  border-top:8px solid hsla(1, 95%, 25%, 1);  
  }

  100% {
    transform: rotate(360deg);
  }
}
.form {
  margin: 0 0 0 2rem;
  padding: 0.5rem;
}
input:-webkit-autofill {
    appearance: menulist-button;
    background-image: none !important;
    background-color: transparent !important;
    color: #000 !important; /* Set your text color */
    -webkit-box-shadow: 0 0 0 1000px #fff inset !important; /* match your circle bg */
    box-shadow: 0 0 0 1000px #fff inset !important;

}
.input1{
  display: block;
  width: 100%;
  font-size: 1.2rem;
  padding: 2.8rem 0.5rem 0.5rem 0.5rem;
  box-shadow: none;
  border-color:transparent;
  border-width: 0 0 3px 0;
  transition: all .5s ease-in;
  outline:transparent;
  background:transparent;
}

.input2 {
    display: block;
    width: 100%;
    font-size: 1.2rem;
    padding: 1rem  0.5rem 0.5rem 0.5rem;
    box-shadow: none;
    border-color: hsla(0, 5%, 0%, 1);
    border-width: 0 0 3px 0;
    transition: all .5s ease-in;
    outline:transparent;
  }

.input1 + .input2 {
  margin: 20px 0 0;
}
.input1:focus, .input2:focus  {
  border-bottom: 1px solid #fe0000  ;
}

.btn {
  position: absolute;
  right: 7.8rem;
  bottom: 2rem;
  width: 4rem;
  height: 4rem;
  border: none;
  background: transparent;
  font-size: 0;
  border: none;
  transition: all 0.3s ease-in-out;
}
.btn:after {
  content: "";
  position: absolute;
  left: 1.4rem;
  top: 1rem;
  width: 0;
  height: 0;
  border-left: 1.6rem solid hsla(1, 75%, 55%, 1);
  border-top: .8rem solid transparent;
  border-bottom: .8rem solid transparent;
  transition: border 0.3s ease-in-out 0s;
}
.btn:hover, .btn:focus, .btn:active {
  outline: none;
  
}
.btn:hover:after, .btn:focus:after, .btn:active:after {
  border-left-color: hsla(0, 5%, 0%, 1);
}
.resetbtn{
  margin:1%;
  border:none;
  padding:.5em;
  width:5em;
  background:hsla(0,0%,0%,1);
  color:hsla(255,255%,255%,1);
  font-size:1.5em;
  border-radius:2px;
  transition:all 1s ease-in-out;
  outline:none;
  box-shadow:0 0 1px 1px hsla(0,0%,0%,0.2);
}
.resetbtn:hover, .resetbtn:focus{
  background:hsla(255,255%,255%,1);
  color:hsla(0,0%,0%,1);
  outline:5px solid hsla(0,0%,0%,1);
}

</style>
</head>
<body>
<div id="background-line" class="background"></div>

@if(session('status'))
                            <div class="alert alert-success">{{ session('status') }}</div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
    <div class="login">
        <header class="header">
          <div class="flip-container">
            <img src="{{ asset('public/assets/images/logo/logo black version.jpg') }}" class="logo-side" alt="Logo">

            <span class="text-side">Login</span>
          </div>
          <span class="loader"></span>
        </header>
        <form class="form" method="POST" action="{{ route('login') }}">
        @csrf
          <input  type="email" name="email" class="input1" type="email" placeholder="Email"  required autofocus>
          <input type="password" name="password" class="input2" type="password" placeholder="Password" type="password" name="password">
          <button class="btn" type="submit"></button>
        </form>
      </div>
      
      
      <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('.input1, .input2').on('focus', function() {
        $('.login').addClass('clicked');
    });

    $('.form').on('submit', function() {
        $('.login').removeClass('clicked').addClass('loading');
        // Don't block the form submission to Laravel
    });
});


$(function() {
    for (let i = 0; i < 150; i++) {
      $("#background-line").append(
        '<div class="line" style="left:'+ (i*25) +'px; animation-delay:'+ (Math.random()*2) +'s; animation-duration:'+ (10+Math.random()*25) +'s;"></div>'
      );
    }
});



</script>
      
</body>
</html>