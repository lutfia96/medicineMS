<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->

        <title>My Medicine Management System
        </title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
<body>
    <h1 class="text-center">Create a New Post</h1>
    <form method="POST" action="/post" class="container mt-5">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">Content</label>
            <textarea class="form-control" id="content" name="content" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Create Post</button>
    </form>
{{-- <form>
  <div class="form-group">
    <label for="exampleFormControlInput1">Email address</label>
    <input type="email" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
  </div>
  <div class="form-group">
    <label for="exampleFormControlSelect1">Example select</label>
    <select class="form-control" id="exampleFormControlSelect1">
      <option>1</option>
      <option>2</option>
      <option>3</option>
      <option>4</option>
      <option>5</option>
    </select>
  </div>
  <div class="form-group">
    <label for="exampleFormControlSelect2">Example multiple select</label>
    <select multiple class="form-control" id="exampleFormControlSelect2">
      <option>1</option>
      <option>2</option>
      <option>3</option>
      <option>4</option>
      <option>5</option>
    </select>
  </div>
  <div class="form-group">
    <label for="exampleFormControlTextarea1">Example textarea</label>
    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
  </div>
</form> --}}
      @auth
        
      <p class="text-center">You are already logged in. Please log out to access your account.</p>
          <form method="POST" action="/logout">
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
          </form>
      @else
          <form class="row g-3" method="POST" action="/login">
  @csrf
    
  <div class="col-md-6">
    <label for="inputEmail4" class="form-label" name="email">Email</label>
    <input  name="email" type="email" class="form-control" id="inputEmail4">
  </div>
  <div class="col-md-6">

    <label for="inputPassword4" class="form-label" name="password">Password</label>
    <input  name="password" type="password" class="form-control" id="inputPassword4">
  </div>
  
  <div class="col-12">
    <button type="submit" class="btn btn-primary">Login</button>
  </div>
</form>
        @endauth
    </body>
</html>