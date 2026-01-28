<div class="container">
<h1 class="heading">Signup</h1>
<form method="post" action="../server/requests.php">
    <div class="mb-3 col-6 offset-sm-3 margin-bottom-15" >
    <label for="username" class="form-label">User Name</label>
    <input type="text" name="username" class="form-control" id="username"  placeholder="enter user name">
  </div>
  <div class="mb-3 col-6 offset-sm-3 margin-bottom-15" >
    <label for="Email" class="form-label">Email Address</label>
    <input type="email" name ="email" class="form-control" id="email"  placeholder="enter email address">
  </div>
  <div class="mb-3 col-6 offset-sm-3 margin-bottom-15" >
    <label for="password" class="form-label">Password</label>
    <input type="password" name="password" class="form-control" id="password"  placeholder="enter Password">
  </div>
   <div class="mb-3 col-6 offset-sm-3 margin-bottom-15" >
    <label for="address" class="form-label">Address</label>
    <input type="address" name="address" class="form-control" id="address"  placeholder="enter address">
  </div>
  <div class="mb-3 col-6 offset-sm-3 margin-bottom-15">
    <button type="submit" name="signup" class="btn btn-primary">Signup</button>
  </div>
</form>
</div> 