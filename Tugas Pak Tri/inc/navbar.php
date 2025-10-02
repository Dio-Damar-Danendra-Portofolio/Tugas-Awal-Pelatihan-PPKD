<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><?php echo isset($_SESSION["Nama"]) ? $_SESSION["Nama"] : ''; ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="profile.php">Profile</a>
        </li>
        <li class="nav-item">
          <?php if(isset($_SESSION["Username"])){ ?>
          <a class="nav-link" href="logout.php" style="display=none;">Logout</a>
          <?php } else {?>
              <a class="nav-link" href="logout.php">Logout</a>
          <?php } ?>

        </li>
      </ul>
    </div>
  </div>
</nav>