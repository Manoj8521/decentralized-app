<div class="container">
<h1 class="heading">Login</h1>
<form action="/discuss/server/requests.php" method="POST">
    <div class="mb-3 col-6 offset-sm-3 margin-bottom-15" >
    <label for="useremail" class="form-label">useremail</label>
    <input type="text" name="email" class="form-control" id="email"  placeholder="enter username">
  </div>
  <div class="mb-3 col-6 offset-sm-3 margin-bottom-15" >
    <label for="password" class="form-label">Password</label>
    <input type="password" name="password" class="form-control" id="password"  placeholder="enter Password">
  </div>
  <div class="mb-3 col-6 offset-sm-3 margin-bottom-15">
    <button type="submit"  name="login" class="btn btn-primary">Login</button>
  </div>
</form>
</div> 