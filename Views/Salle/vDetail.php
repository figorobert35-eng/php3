<style>
.card{background:#fff;border-radius:8px;padding:26px 30px;max-width:520px;box-shadow:0 1px 6px rgba(0,0,0,.08)}
.card h2{color:#1a237e;margin-bottom:18px}
dl{display:grid;grid-template-columns:140px 1fr;gap:10px;font-size:.9rem}
dt{color:#888;font-weight:600}dd{font-weight:500}
table{width:100%;border-collapse:collapse;margin-top:20px;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,.06)}
thead{background:#1a237e;color:#fff}th,td{padding:9px 13px;font-size:.86rem;text-align:left}
tbody tr:nth-child(even){background:#f5f7ff}
.actions{margin-top:18px;display:flex;gap:8px}
.btn{display:inline-block;padding:6px 16px;border-radius:5px;text-decoration:none;font-size:.83rem;font-weight:600}
.btn-secondary{background:#e8eaf6;color:#1a237e}.btn-warning{background:#ef6c00;color:#fff}
</style>
<div class="card">
    <h2>Salle #<?= $salle['id'] ?></h2>
    <dl>
        <dt>Intitulé</dt>  <dd><?= htmlspecialchars($salle['Intitule']) ?></dd>
        <dt>Capacité</dt>  <dd><?= $salle['Capacite'] ?> places</dd>
    </dl>
    <h3 style="margin-top:22px;color:#1a237e;font-size:.95rem">
        Réservations (<?= count($reservations) ?>)
    </h3>
    <?php if(!empty($reservations)): ?>
    <table>
        <thead><tr><th>#</th><th>Prof</th><th>Date</th><th>Heure</th><th>Durée</th></tr></thead>
        <tbody>
        <?php foreach($reservations as $r): ?>
            <tr>
                <td><?= $r['id'] ?></td>
                <td><?= $r['Prof'] ?></td>
                <td><?= $r['Date'] ?></td>
                <td><?= $r['Heure'] ?></td>
                <td><?= $r['Duree'] ?>h</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p style="color:#888;font-size:.87rem;margin-top:8px">Aucune réservation.</p>
    <?php endif; ?>
    <div class="actions">
        <a href="<?= urlFor('Salle','index') ?>" class="btn btn-secondary">← Retour</a>
        <a href="<?= urlFor('Salle','modifier',$salle['id']) ?>" class="btn btn-warning">Modifier</a>
    </div>
</div>
