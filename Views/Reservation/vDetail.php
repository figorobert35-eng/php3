<style>
.card{background:#fff;border-radius:8px;padding:26px 30px;max-width:480px;box-shadow:0 1px 6px rgba(0,0,0,.08)}
.card h2{color:#1a237e;margin-bottom:18px}
dl{display:grid;grid-template-columns:140px 1fr;gap:10px;font-size:.9rem}
dt{color:#888;font-weight:600}dd{font-weight:500}
.actions{margin-top:22px;display:flex;gap:8px}
.btn{display:inline-block;padding:6px 16px;border-radius:5px;text-decoration:none;font-size:.83rem;font-weight:600}
.btn-secondary{background:#e8eaf6;color:#1a237e}.btn-warning{background:#ef6c00;color:#fff}
</style>
<div class="card">
    <h2>Réservation #<?= $reservation['id'] ?></h2>
    <dl>
        <dt>Salle</dt>   <dd><?= $reservation['Salle'] ?></dd>
        <dt>Prof</dt>    <dd><?= $reservation['Prof'] ?></dd>
        <dt>Date</dt>    <dd><?= $reservation['Date'] ?></dd>
        <dt>Heure</dt>   <dd><?= $reservation['Heure'] ?></dd>
        <dt>Durée</dt>   <dd><?= $reservation['Duree'] ?>h</dd>
    </dl>
    <div class="actions">
        <a href="<?= urlFor('Reservation','index') ?>" class="btn btn-secondary">← Retour</a>
        <a href="<?= urlFor('Reservation','modifier',$reservation['id']) ?>" class="btn btn-warning">Modifier</a>
    </div>
</div>
