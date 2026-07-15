<form
action="<?php echo !$form->getObject()->isNew()
? url_for('panel/updateCita?id='.$form->getObject()->getId())
: url_for('panel/createCita') ?>"

method="post">

<div class="mb-3">

<?php echo $form ?>

</div>

<button class="btn btn-success w-100">

<?php echo !$form->getObject()->isNew()
? 'Actualizar Cita'
: 'Guardar Cita' ?>

</button>

</form>