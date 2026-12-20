<?php
require_once __DIR__ . '/includes/db.php';

$resultat = mysqli_query($cnx, 'SELECT id, titre, categorie, date_heure, lieu, image, description, places FROM activite ORDER BY date_heure');
$activites = mysqli_fetch_all($resultat, MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="fr">
	<head>
		<meta charset="UTF-8" />
		<title>Gestion d’Activité Communautaire</title>
		<link rel="stylesheet" href="css/index.css" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
	</head>
	<body>
		<header class="site-header">
			<div>
				<h1>Gestion d’Activité Communautaire</h1>
				<button
					class="nav-toggle"
					type="button"
					aria-label="Ouvrir le menu"
					aria-expanded="false"
					aria-controls="home-nav"
				>
					<span></span>
					<span></span>
					<span></span>
				</button>
				<nav class="nav" id="home-nav">
					<a href="index.html">Accueil</a>
					<a href="activites.php" class="nav-active">Activités</a>
					<a href="ajouter.php">Ajouter</a>
					<a href="inscriptions.html">Inscriptions</a>
				</nav>
			</div>
		</header>

		<main class="activities-main">
			<div class="activities-header">
				<div>
					<h2 class="activities-title">Activités</h2>
					<p class="activities-subtitle">Nombre d’activités : <?= count($activites) ?></p>
				</div>
				<a class="activity-link" href="ajouter.php">Ajouter une activité</a>
			</div>

			<?php if (isset($_GET['ajoute']) && $_GET['ajoute'] === '1'): ?>
				<p class="success-message" role="status">L’activité a été ajoutée avec succès.</p>
			<?php endif; ?>

			<?php if (empty($activites)): ?>
				<p>Aucune activité pour le moment.</p>
			<?php else: ?>
				<section class="activities-list" aria-label="Liste des activités">
					<?php foreach ($activites as $activite): ?>
						<article class="activity-card">
							<?php if ($activite['image'] !== ''): ?>
								<img
									src="img/<?= htmlspecialchars($activite['image'], ENT_QUOTES, 'UTF-8') ?>"
									alt="<?= htmlspecialchars($activite['titre'], ENT_QUOTES, 'UTF-8') ?>"
								/>
							<?php endif; ?>
							<h3><?= htmlspecialchars($activite['titre'], ENT_QUOTES, 'UTF-8') ?></h3>
							<p class="activity-category">Catégorie : <?= htmlspecialchars($activite['categorie'], ENT_QUOTES, 'UTF-8') ?></p>
							<p>Date : <?= htmlspecialchars((new DateTime($activite['date_heure']))->format('d/m/Y \à H \h i'), ENT_QUOTES, 'UTF-8') ?></p>
							<p>Lieu : <?= htmlspecialchars($activite['lieu'], ENT_QUOTES, 'UTF-8') ?></p>
							<p class="activity-short-description"><?= htmlspecialchars($activite['description'], ENT_QUOTES, 'UTF-8') ?></p>
							<p>Nombre de places : <?= htmlspecialchars((string) $activite['places'], ENT_QUOTES, 'UTF-8') ?></p>
						</article>
					<?php endforeach; ?>
				</section>
			<?php endif; ?>
		</main>

		<footer class="footer">
			<div class="footer-i">
				<span class="footer-titre">GAC</span>
				<nav class="footer-nav">
					<a href="index.html">Accueil</a>
					<a href="activites.php">Activités</a>
					<a href="ajouter.php">Ajouter</a>
					<a href="inscriptions.html">Inscriptions</a>
				</nav>
			</div>
		</footer>

		<script src="js/menu.js"></script>
	</body>
</html>
