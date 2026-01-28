<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">

    <a class="navbar-brand" href="/discuss">
      <img src="/discuss/public/discuss.png" height="40">
    </a>

    <div class="collapse navbar-collapse">
      <ul class="navbar-nav">

        <li class="nav-item">
          <a class="nav-link active" href="/discuss/server">Home</a>
        </li>

        <?php if (isset($_SESSION['user']['username'])): ?>
          <li class="nav-item">
            <a class="nav-link" href="/discuss/ask.php">Ask a question</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/discuss/server/logout.php">Logout</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="?login=true">Login</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="?signup=true">Signup</a>
          </li>
        <?php endif; ?>

        <li class="nav-item">
          <a class="nav-link" href="/discuss">Latest Questions</a>
        </li>
        

      </ul>
    </div>
  </div>
</nav>
