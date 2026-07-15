<form
action="<?php echo !$form->getObject()->isNew()
? url_for('panel/updatePaciente?id='.$form->getObject()->getId())
: url_for('panel/createPaciente') ?>"

method="post">

<div class="mb-3">

<?php echo $form ?>

</div>

<button class="btn btn-success w-100">

<?php echo !$form->getObject()->isNew()
? 'Actualizar Paciente'
: 'Guardar Paciente' ?>

</button>

</form>