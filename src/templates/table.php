<?php
// Variables attendues :
// $columns : ['nom_colonne_sql' => 'Titre affiché', ...]
// $rows    : le résultat d'un fetchAll(PDO::FETCH_ASSOC)
?>
<table>
	<thead>
		<tr>
			<?php foreach ($columns as $label) { ?>
				<th><?= htmlspecialchars($label) ?></th>
			<?php } ?>
		</tr>
	</thead>
	<tbody>
		<?php if (empty($rows)) { ?>
			<tr>
				<td colspan="<?= count($columns) ?>">Aucun résultat</td>
			</tr>
		<?php } ?>
		<?php foreach ($rows as $row) { ?>
			<tr>
				<?php foreach ($columns as $key => $label) { ?>
					<td><?= htmlspecialchars($row[$key] ?? '') ?></td>
				<?php } ?>
			</tr>
		<?php } ?>
	</tbody>
</table>