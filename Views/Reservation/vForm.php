<style>
.card{background:#fff;border-radius:8px;padding:26px 30px;max-width:460px;box-shadow:0 1px 6px rgba(0,0,0,.08)}
.card h2{color:#1a237e;margin-bottom:20px}.fg{margin-bottom:15px}
label{display:block;font-size:.83rem;font-weight:600;color:#555;margin-bottom:4px}
input,select{width:100%;padding:8px 11px;border:1px solid #c5cae9;border-radius:5px;font-size:.92rem;outline:none}
input:focus,select:focus{border-color:#1a237e}.row{display:flex;gap:10px;margin-top:20px}
.btn{display:inline-block;padding:7px 20px;border-radius:5px;font-size:.87rem;font-weight:600;text-decoration:none;border:none;cursor:pointer}
.btn-primary{background:#1a237e;color:#fff}.btn-secondary{background:#e8eaf6;color:#1a237e}
</style>
<div class="card">
    <h2><?= $modeEdit ? 'Modifier réservation #'.$reservation['id'] : 'Nouvelle réservation' ?></h2>
    <form method="POST" action="<?= urlFor('Reservation', $modeEdit ? 'update' : 'creer', $reservation['id'] ?? null) ?>">
        <div class="fg">
            <label>Salle *</label>
            <select name="Salle" required>
                <option value="">-- Choisir --</option>
                <?php foreach($salles as $s): ?>
                    <option value="<?= $s['id'] ?>"
                        <?= ($reservation['Salle'] ?? '') == $s['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['Intitule']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="fg">
            <label>Professeur *</label>
            <select name="Prof" required>
                <option value="">-- Choisir --</option>
                <?php foreach($profs as $p): ?>
                    <option value="<?= $p['id'] ?>"
                        <?= ($reservation['Prof'] ?? '') == $p['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['Nom'].' '.$p['Prenom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="fg">
            <label>Date *</label>
            <input type="date" name="Date" required
                   value="<?= $reservation['Date'] ?? '' ?>">
        </div>
        <div class="fg">
            <label>Heure *</label>
            <input type="time" name="Heure" required
                   value="<?= $reservation['Heure'] ?? '' ?>">
        </div>
        <div class="fg">
            <label>Durée (heures) *</label>
            <input type="number" name="Duree" required min="1" max="8"
                   value="<?= $reservation['Duree'] ?? 1 ?>">
        </div>
        <div class="row">
            <button type="submit" class="btn btn-primary">
                <?= $modeEdit ? '💾 Enregistrer' : '➕ Réserver' ?>
            </button>
            <a href="<?= urlFor('Reservation','index') ?>" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
