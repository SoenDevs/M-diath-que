<table>
	<thead>
		<tr>
			<?php foreach ($columns as $label) { ?>
				<th><?= htmlspecialchars($label) ?></th>
			<?php } ?>
			<?php if (!empty($actions)){ ?>
			    <th>Action</th>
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
				<?php if (!empty($actions)){ ?>
				    <td>
    				    <?php foreach($actions as $action) {?>
    							<a href="<?= str_replace('{id}',$row['id'],$action["link"]) ?>"><?= $action["label"] ?></a>
    					<?php } ?>
					</td>
				<?php } ?>
			</tr>
		<?php } ?>		    
	</tbody>
</table>