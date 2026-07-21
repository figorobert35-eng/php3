<style>
.btn{display:inline-block;padding:5px 13px;border-radius:5px;text-decoration:none;font-size:.82rem;font-weight:600;border:none;cursor:pointer}
.btn-primary{background:#1a237e;color:#fff}.btn-info{background:#0288d1;color:#fff}
.btn-warning{background:#ef6c00;color:#fff}.btn-danger{background:#c62828;color:#fff}.btn:hover{opacity:.85}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 1px 6px rgba(0,0,0,.08)}
thead{background:#1a237e;color:#fff}th,td{padding:10px 14px;font-size:.88rem;text-align:left}
tbody tr:nth-child(even){background:#f5f7ff}tbody tr:hover{background:#e8eaf6}
.toolbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px}
</style>
<div class="toolbar">
    <h2 style="color:#1a237e">Liste des réservations</h2>
    <a href="<?= urlFor('Reservation','ajouter') ?>" class="btn btn-primary">＋ Ajouter</a>
</div>
<table>
    <thead>
        <tr><th>#</th><th>Salle</th><th>Prof</th><th>Date</th><th>Heure</th><th>Durée</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php if(empty($reservations)): ?>
        <tr><td colspan="7" style="text-align:center;color:#888;padding:20px">Aucune réservation.</td></tr>
    <?php else: ?>
        <?php foreach($reservations as $r): ?>
        <tr>
            <td><?= $r['id'] ?></td>
            <td><?= $r['Salle'] ?></td>
            <td><?= $r['Prof'] ?></td>
            <td><?= $r['Date'] ?></td>
            <td><?= $r['Heure'] ?></td>
            <td><?= $r['Duree'] ?>h</td>
            <td>
                <a href="<?= urlFor('Reservation','detail',$r['id']) ?>" class="btn btn-info">Détail</a>
                <a href="<?= urlFor('Reservation','modifier',$r['id']) ?>" class="btn btn-warning">Modifier</a>
                <a href="<?= urlFor('Reservation','supprimer',$r['id']) ?>" class="btn btn-danger"
                   onclick="return confirm('Supprimer cette réservation ?')">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>
