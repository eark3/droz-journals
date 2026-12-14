<div class="salutation">Chère lectrice, cher lecteur,</div>
<div class="content">
	<p>L’ouvrage suivant vient d’être mis en ligne :</p>
	<p style="font-weight: 700;">Actes du colloque « <?php echo $issue['title'] ?? $issue['settings']['title'][$settings['locale']]['value']; ?>" (<?php echo $issue['year']; ?>) ».</p>
	<p>Vous pouvez le consulter en cliquant sur le lien suivant : <a href="<?php echo $baseURL.'/issue/view/'.$short; ?>"><?php echo $baseURL.'/issue/view/'.$short; ?></a></p>
</div>
<div class="signature">La Rédaction.</div>
