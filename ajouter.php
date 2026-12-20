<?php
require_once __DIR__ . '/includes/db.php';

$categories = ['Arts et artisanat', 'Arts visuels', 'Autre'];
$values = [
	'titre' => '',
	'categorie' => '',
	'date_heure' => '',
	'lieu' => '',
	'image' => '',
	'description' => '',
	'places' => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	foreach (array_keys($values) as $field) {
		$submittedValue = $_POST[$field] ?? '';
		$values[$field] = is_string($submittedValue) ? trim($submittedValue) : '';
	}

	if ($values['titre'] === '') {
		$errors['titre'] = 'Le titre est obligatoire.';
	}
	if (!in_array($values['categorie'], $categories, true)) {
		$errors['categorie'] = 'Choisissez une catégorie valide.';
	}
	if ($values['date_heure'] === '') {
		$errors['date_heure'] = 'La date et l’heure sont obligatoires.';
	} else {
		$date = DateTime::createFromFormat('!Y-m-d\TH:i', $values['date_heure']);
		if ($date === false || $date->format('Y-m-d\TH:i') !== $values['date_heure']) {
			$errors['date_heure'] = 'Saisissez une date et une heure valides.';
		}
	}
	if ($values['lieu'] === '') {
		$errors['lieu'] = 'Le lieu est obligatoire.';
	}
	if ($values['description'] === '') {
		$errors['description'] = 'La description est obligatoire.';
	}

	$places = filter_var($values['places'], FILTER_VALIDATE_INT);
	if ($places === false || $places < 1) {
		$errors['places'] = 'Le nombre de places doit être un entier supérieur à 0.';
	}

	$imagePath = '';
	if ($values['image'] !== '') {
		$imageFile = $values['image'];
		$imageLocation = __DIR__ . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . $imageFile;
		if (basename($imageFile) !== $imageFile || !is_file($imageLocation)) {
			$errors['image'] = 'Indiquez le nom d’un fichier existant dans le dossier img/.';
		} else {
			$imagePath = $imageFile;
		}
	}

	if (empty($errors)) {
		$dateHeureSql = $date->format('Y-m-d H:i:s');
		$stmt = mysqli_prepare(
			$cnx,
			'INSERT INTO activite (titre, categorie, date_heure, lieu, image, description, places)
			 VALUES (?, ?, ?, ?, ?, ?, ?)'
		);
		mysqli_stmt_bind_param(
			$stmt,
			'ssssssi',
			$values['titre'],
			$values['categorie'],
			$dateHeureSql,
			$values['lieu'],
			$imagePath,
			$values['description'],
			$places
		);
		mysqli_stmt_execute($stmt);
		mysqli_stmt_close($stmt);

		header('Location: activites.php?ajoute=1');
		exit;
	}
}

$escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="fr">
	<head>
		<meta charset="UTF-8">
		<title>Ajouter une activité</title>
		<link rel="stylesheet" href="css/index.css?v=2">
		<meta name="viewport" content="width=device-width, initial-scale=1">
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
					<a href="activites.php">Activités</a>
					<a href="ajouter.php" class="nav-active">Ajouter</a>
					<a href="inscriptions.html">Inscriptions</a>
				</nav>
			</div>
		</header>

		<main class="activity-form-page">
			<section class="activity-form-card">
				<div class="form-heading">
					<h2>Ajouter une activité</h2>
				</div>

				<form method="POST" class="activity-form add-activity-form">
					<div class="form-field">
						<label for="titre">Titre</label>
						<input id="titre" type="text" name="titre" maxlength="100" value="<?= $escape($values['titre']) ?>" required>
						<?php if (isset($errors['titre'])): ?><p class="field-error"><?= $escape($errors['titre']) ?></p><?php endif; ?>
					</div>

					<div class="form-field">
						<label for="categorie">Catégorie</label>
						<select id="categorie" name="categorie" required>
							<option value="">Choisir une catégorie</option>
							<?php foreach ($categories as $categorie): ?>
								<option value="<?= $escape($categorie) ?>" <?= $values['categorie'] === $categorie ? 'selected' : '' ?>><?= $escape($categorie) ?></option>
							<?php endforeach; ?>
						</select>
						<?php if (isset($errors['categorie'])): ?><p class="field-error"><?= $escape($errors['categorie']) ?></p><?php endif; ?>
					</div>

					<div class="form-field">
						<label for="date_heure">Date et heure</label>
						<input id="date_heure" type="datetime-local" name="date_heure" value="<?= $escape($values['date_heure']) ?>" required>
						<?php if (isset($errors['date_heure'])): ?><p class="field-error"><?= $escape($errors['date_heure']) ?></p><?php endif; ?>
					</div>

					<div class="form-field">
						<label for="lieu">Lieu</label>
						<input id="lieu" type="text" name="lieu" maxlength="100" value="<?= $escape($values['lieu']) ?>" required>
						<?php if (isset($errors['lieu'])): ?><p class="field-error"><?= $escape($errors['lieu']) ?></p><?php endif; ?>
					</div>

					<div class="form-field">
						<label for="image">Image <span>(facultatif)</span></label>
						<input id="image" type="text" name="image" maxlength="255" value="<?= $escape($values['image']) ?>" placeholder="ex. peinture-aquarelle.jpg">
						<p class="field-help">Nom d’un fichier déjà placé dans le dossier img/.</p>
						<?php if (isset($errors['image'])): ?><p class="field-error"><?= $escape($errors['image']) ?></p><?php endif; ?>
					</div>

					<div class="form-field">
						<label for="places">Nombre de places</label>
						<input id="places" type="number" name="places" min="1" step="1" value="<?= $escape($values['places']) ?>" required>
						<?php if (isset($errors['places'])): ?><p class="field-error"><?= $escape($errors['places']) ?></p><?php endif; ?>
					</div>

					<div class="form-field form-field-full">
						<label for="description">Description</label>
						<textarea id="description" name="description" rows="5" required><?= $escape($values['description']) ?></textarea>
						<?php if (isset($errors['description'])): ?><p class="field-error"><?= $escape($errors['description']) ?></p><?php endif; ?>
					</div>

					<div class="form-actions form-field-full">
						<a class="form-cancel" href="activites.php">Retour aux activités</a>
						<button class="save-button" type="submit">Ajouter l’activité</button>
					</div>
				</form>
			</section>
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
