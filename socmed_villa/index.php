<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

  
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


    <link href="views/res/style.css" rel="stylesheet">

    <title>Guilty Gear</title>
</head>

<body>
<div class="app-wrapper">

<?php include 'views/nav.php'?>

<div class="jumbotron text-white">
  <h1 class="display-4">Guilty Gear</h1>
  <p class="lead">Get Ready to Rock!</p>
  <hr class="my-4">
  <p>
    A post-apocalyptic, magic-based universe centered on Sol Badguy, a gear (bio-weapon) bounty hunter 
    fighting to destroy his own creations, the Gears, and their creator, "That Man" (Asuka R. Kreuz).
  </p>
  <p class="lead">
    <a class="btn btn-primary btn-lg" href="about.php" role="button">Learn more</a>
  </p>
</div>

<section id="phenomenon" class="content">
  <div class="custom-card card-banner">
    <h2>Gears vs Humanity</h2>
    <p>
      Humanity created Gears as weapons, but an AI called the Universal Will took control of them through Justice,
      starting a massive war called the Crusades. The war lasted over 100 years and nearly wiped out humanity.
      Human forces led by Ky Kiske and Sol Badguy eventually sealed Justice, ending the war.
      Afterward, Gears were outlawed, though later events reveal they are sentient.
    </p>
  </div>
</section>

<!-- Content Grid -->
<section class="content dark">
  <h2>Content</h2>

  <div class="grid">
    <div class="custom-card card-album">
      <h3>Music Albums</h3>
      <p>Enjoy the music of Daisuke Ishiwatari. Let's Rock!</p>
    </div>

    <div class="custom-card card-character">
      <h3>Character Designs</h3>
      <p>Sketches and full artworks.</p>
    </div>

    <div class="custom-card card-location">
      <h3>Landscapes</h3>
      <p>A series of beautiful landscapes and backgrounds.</p>
    </div>

    <div class="custom-card card-lore">
      <h3>Lore</h3>
      <p>Creative character plots and stories.</p>
    </div>
  </div>
</section>

<!-- Legend Section -->
<section class="content">
  <h2>The Legend</h2>
  <p>
    The creative work of Daisuke Ishiwatari.
  </p>
</section>

<?php include 'views/footer.php' ?>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>