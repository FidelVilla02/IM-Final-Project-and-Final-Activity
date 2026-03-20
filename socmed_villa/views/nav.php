<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-light bg-light"> 
  <div class="container-fluid">

    <a class="navbar-brand fw-bold brand-logo" href="index.php">
      Dual One!
    </a>

    <button class="navbar-toggler" type="button" 
            data-bs-toggle="collapse" 
            data-bs-target="#navbarSupportedContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <?php if ($currentPage == 'profile.php' && isset($_SESSION['aid'])): ?>
          
          <li class="nav-item">
            <a class="nav-link" href="timeline.php">Timeline</a>
          </li>

        <?php elseif ($currentPage != 'profile.php' && $currentPage != 'timeline.php'): ?>

          <li class="nav-item">
            <a class="nav-link active" href="index.php">Home</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="about.php">About</a>
          </li>

        <?php endif; ?>

      </ul>

      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        
        <?php if(isset($_SESSION['aid'])) { ?>
        
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" 
               data-bs-toggle="dropdown">
              <?= $_SESSION['firstname']." ".$_SESSION['lastname']; ?>
            </a>

            <ul class="dropdown-menu dropdown-menu-end">

              <?php if($currentPage == 'timeline.php'): ?>
                <!-- Timeline page: ONLY Profile + Logout -->
                <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                <li><a class="dropdown-item" href="models/logout_account.php">Logout</a></li>
              <?php else: ?>
                <!-- Other pages -->
                <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="models/logout_account.php">Logout</a></li>
              <?php endif; ?>

            </ul>
          </li>

        <?php } else { ?>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" 
               data-bs-toggle="dropdown">
              My Account
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="register.php">Register</a></li>
              <li><a class="dropdown-item" href="login.php">Log in</a></li>
            </ul>
          </li>

        <?php } ?>

      </ul>

    </div>
  </div>
</nav>