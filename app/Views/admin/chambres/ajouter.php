<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une chambre - CVVEN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h2 mb-0">Ajouter une chambre</h1>
                <a href="/admin/chambres" class="btn btn-outline-secondary">Retour</a>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>

            <?php if (empty($villages)): ?>
                <div class="alert alert-warning">Créez d'abord un village avant d'ajouter une chambre.</div>
            <?php else: ?>
                <form action="/admin/chambres/enregistrer" method="post" class="card card-body shadow-sm">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="village_id" class="form-label">Village</label>
                        <select id="village_id" name="village_id" class="form-select" required>
                            <option value="">Choisir un village</option>
                            <?php foreach ($villages as $village): ?>
                                <option value="<?= esc($village['id']) ?>" <?= old('village_id') == $village['id'] ? 'selected' : '' ?>>
                                    <?= esc($village['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom de la chambre</label>
                        <input id="nom" type="text" name="nom" class="form-control" value="<?= esc(old('nom')) ?>" maxlength="100" required>
                    </div>

                    <div class="mb-3">
                        <label for="capacite" class="form-label">Capacité</label>
                        <input id="capacite" type="text" name="capacite" class="form-control" value="<?= esc(old('capacite')) ?>" placeholder="Ex. : 2 personnes" maxlength="100" required>
                    </div>

                    <div class="mb-3">
                        <label for="prix" class="form-label">Prix par nuit (€)</label>
                        <input id="prix" type="number" name="prix" class="form-control" value="<?= esc(old('prix')) ?>" min="0" step="0.01" required>
                    </div>

                    <div class="mb-4">
                        <label for="nombre_disponible" class="form-label">Nombre de chambres disponibles</label>
                        <input id="nombre_disponible" type="number" name="nombre_disponible" class="form-control" value="<?= esc(old('nombre_disponible', '0')) ?>" min="0" step="1" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                        <a href="/admin/chambres" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</main>
</body>
</html>
