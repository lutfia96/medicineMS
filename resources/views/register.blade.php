<<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->

        <title>My Medicine Management System
        </title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>

      {{-- @auth
        
      <p class="text-center">You are already logged in. Please log out to register a new account.</p>
          <form method="POST" action="/logout">
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
          </form>
      @else --}}
          <form class="row g-3" method="POST" action="/register">
  @csrf
    
  <div class="col-md-6">
    <label for="inputEmail4" class="form-label" name="email">Email</label>
    <input  name="email" type="email" class="form-control" id="inputEmail4">
  </div>
  <div class="col-md-6">

    <label for="inputName" class="form-label" name="name">Name</label>
    <input  name="name" type="text" class="form-control" id="inputName">
  </div>
  <div class="col-md-6">
    <label for="inputPassword4" class="form-label" name="password">Password</label>
    <input  name="password" type="password" class="form-control" id="inputPassword4">
  </div>
  <div class="col-12">
    <label for="inputAddress" class="form-label" name="address">Address</label>
    <input  name="address" type="text" class="form-control" id="inputAddress" placeholder="1234 Main St">
  </div>
  <div class="col-12">
    <label for="inputAddress2" class="form-label" name="address2">Address 2</label>
    <input  name="address2" type="text" class="form-control" id="inputAddress2" placeholder="Apartment, studio, or floor">
  </div>
  <div class="col-md-6">
    <label for="inputCity" class="form-label" name="city">City</label>
    <input name="city" type="text" class="form-control" id="inputCity">
  </div>
  <div class="col-md-4">
    <label for="inputState" class="form-label" name="state">State</label>
    <select name="state" id="inputState" class="form-select">
      <option selected>Choose...</option>
      <option>...</option>
    </select>
  </div>
  <div class="col-md-2">
    <label for="inputZip" class="form-label" name="zip">Zip</label>
    <input  name="zip" type="text" class="form-control" id="inputZip">
  </div>
  <div class="col-12">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" id="gridCheck">
      <label class="form-check-label" for="gridCheck">
        Check me out
      </label>
    </div>
  </div>
  <div class="col-12">
    <button type="submit" class="btn btn-primary">Register </button>
  </div>
   <div class="col-12">
    <button type="button" 
            class="btn btn-primary"
            onclick="window.location.href='/login'">
        Login
    </button>
</div>
</form>
      


    {{-- <form class="row g-3" method="POST" action="/login">
  @csrf
    
  <div class="col-md-6">
    <label for="inputEmail4" class="form-label" name="loginemail">Email</label>
    <input  name="email" type="email" class="form-control" id="inputEmail4">
  </div>
 
  <div class="col-md-6">
    <label for="inputPassword4" class="form-label" name="loginpassword">Password</label>
    <input  name="password" type="password" class="form-control" id="inputPassword4">
  </div>
    <div class="col-12">
    <button type="submit" class="btn btn-primary">Sign in</button>
  </div>
</form>
            @endauth   --}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>