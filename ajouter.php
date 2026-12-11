<?php
require_once __DIR__ . '/includes/db.php';

$categories = ['Conférence', 'Atelier', 'Sport', 'Culture'];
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
			$imagePath = 'img/' . $imageFile;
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
	</head>
	<body>
		<h1>Ajouter une activité</h1>
		<form method="POST">
			<label>Titre<br><input type="text" name="titre" maxlength="100" value="<?= $escape($values['titre']) ?>" required></label>
			<?php if (isset($errors['titre'])): ?><p><?= $escape($errors['titre']) ?></p><?php endif; ?>

			<label>Catégorie<br>
				<select name="categorie" required>
					<option value="">Choisir une catégorie</option>
					<?php foreach ($categories as $categorie): ?>
						<option value="<?= $escape($categorie) ?>" <?= $values['categorie'] === $categorie ? 'selected' : '' ?>><?= $escape($categorie) ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<?php if (isset($errors['categorie'])): ?><p><?= $escape($errors['categorie']) ?></p><?php endif; ?>

			<label>Date et heure<br><input type="datetime-local" name="date_heure" value="<?= $escape($values['date_heure']) ?>" required></label>
			<?php if (isset($errors['date_heure'])): ?><p><?= $escape($errors['date_heure']) ?></p><?php endif; ?>

			<label>Lieu<br><input type="text" name="lieu" maxlength="100" value="<?= $escape($values['lieu']) ?>" required></label>
			<?php if (isset($errors['lieu'])): ?><p><?= $escape($errors['lieu']) ?></p><?php endif; ?>

			<label>Image (facultatif)<br><input type="text" name="image" maxlength="255" value="<?= $escape($values['image']) ?>" placeholder="ex. peinture-aquarelle.jpg"></label>
			<?php if (isset($errors['image'])): ?><p><?= $escape($errors['image']) ?></p><?php endif; ?>

			<label>Description<br><textarea name="description" rows="5" required><?= $escape($values['description']) ?></textarea></label>
			<?php if (isset($errors['description'])): ?><p><?= $escape($errors['description']) ?></p><?php endif; ?>

			<label>Nombre de places<br><input type="number" name="places" min="1" step="1" value="<?= $escape($values['places']) ?>" required></label>
			<?php if (isset($errors['places'])): ?><p><?= $escape($errors['places']) ?></p><?php endif; ?>

			<br><button type="submit">Ajouter</button>
		</form>
		<p><a href="activites.php">Retour aux activités</a></p>
	</body>
</html>