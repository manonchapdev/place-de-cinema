<?php
$films = [
    0 => 'Marvel',
    1 => 'La mouche',
    2 => 'Greg et la coupe de cheveux',
    3 => 'Le seigneur des anneaux',
    4 => 'Le seigneur des anneaux 2'
  ];

  $rooms = [
    'Athéna',
    'Dyonisos',
    'Hadès',
    'Zeus'
  ];
  ?>


<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Cinéma Rodia - Haut-Cloques</title>
  <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,700" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
  <meta http-equiv="X-UA-Compatible" content="ie=edge,chrome=1">
  <link rel="preconnect" href="https://fonts.gstatic.com">
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&family=PT+Sans+Narrow:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/reset.css">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <header class="header">
    <div class="header__container">
      <h1 class="header__title">
        <div class="header__subtitle">
          Votre cinéma
        </div>
        <div class="header__maintitle">
          Le Rodia
        </div>
      </h1>


    <?php 
    include 'nav.php'; 
    ?>

    </div>
  </header>
  <main class="main-container">
    <section>
      <h2 class="page__title">En salle</h2>
      <ul>
       <?php for ($i = 0; $i < count($films); $i++): ?>
      <li><?= $films[$i]; ?></li>
    <?php endfor; ?>
      </ul>
    </section>

    <section>
      <h2 class="page__title">Salles </h2>
      <ul>
        <li><?php echo $rooms[0]; ?></li>
        <li><?php echo $rooms[1]; ?></li>
        <li><?php echo $rooms[2]; ?></li>
        <li><?php echo $rooms[3]; ?></li>
      </ul>
    </section>
    <section>
      <h2 class="page__title">Salles </h2>
      <ul>
        <?php for ($i = 0, $n = count($rooms); $i < $n; $i++): ?>
      <li><?= $rooms[$i]; ?></li>
    <?php endfor; ?>
      </ul>
    </section>
    <section>
      <h2 class="page__title">Salles ( PHP avec boucle )</h2>
      <?php 
 
      $index = 0; ?>
      <ul>
        <?php while ($index < 4 ) { ?>
        <li><?php echo $rooms[$index]; ?></li>
        <?php $index++;  ?>
        <?php } ?>
      </ul>
    </section>
  </main>
  <footer class="footer">
    Cinéma Rodia - 42, avenue Foch, Haut-Cloques &copy; Tous droits réservés
  </footer>
</body>
</html>