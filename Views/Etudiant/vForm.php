<style>
.card{background:#fff;border-radius:8px;padding:26px 30px;max-width:460px;box-shadow:0 1px 6px rgba(0,0,0,.08)}
.card h2{color:#1a237e;margin-bottom:20px}
.fg{margin-bottom:15px}
label{display:block;font-size:.83rem;font-weight:600;color:#555;margin-bottom:4px}
input,select{width:100%;padding:8px 11px;border:1px solid #c5cae9;border-radius:5px;font-size:.92rem;outline:none}
input:focus,select:focus{border-color:#1a237e}
.row{display:flex;gap:10px;margin-top:20px}
.btn{display:inline-block;padding:7px 20px;border-radius:5px;font-size:.87rem;font-weight:600;
     text-decoration:none;border:none;cursor:pointer}
.btn-primary{background:#1a237e;color:#fff} .btn-secondary{background:#e8eaf6;color:#1a237e}
</style>

<div class="card">
    <h2><?= $modeEdit ? 'Modifier étudiant #'.$etudiant['id'] : 'Nouvel étudiant' ?></h2>

    <form method="POST"
          action="<?= urlFor('Etudiant', $modeEdit ? 'update' : 'creer', $etudiant['id'] ?? null) ?>">

        <div class="fg">
            <label>Nom *</label>
            <input type="text" name="Nom" required
                   value="<?= htmlspecialchars($etudiant['Nom'] ?? '') ?>">
        </div>
        <div class="fg">
            <label>Prénom *</label>
            <input type="text" name="Prenom" required
                   value="<?= htmlspecialchars($etudiant['Prenom'] ?? '') ?>">
        </div>
        <div class="fg">
            <label>Filière</label>
            <select name="Filiere">
                <option value="">-- Choisir --</option>
                <?php foreach ($filieres as $f): ?>
                    <option value="<?= $f['id'] ?>"
                        <?= ($etudiant['Filiere'] ?? '') == $f['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($f['Intitule']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="row">
            <button type="submit" class="btn btn-primary">
                <?= $modeEdit ? '💾 Enregistrer' : '➕ Ajouter' ?>
            </button>
            <a href="<?= urlFor('Etudiant','index') ?>" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
