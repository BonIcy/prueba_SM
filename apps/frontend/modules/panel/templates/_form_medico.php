<?php if($form->getObject()->isNew()): ?>
    <div class="alert alert-success">
        Formulario NUEVO
    </div>
<?php else: ?>
    <div class="alert alert-danger">
        Editando ID <?php echo $form->getObject()->getId(); ?>
    </div>
<?php endif; ?>
<form
action="<?php echo !$form->getObject()->isNew()
? url_for('panel/updateMedico?id='.$form->getObject()->getId())
: url_for('panel/createMedico') ?>"

method="post">

<div class="mb-3">

<?php echo $form ?>

</div>

<button class="btn btn-success w-100">

<?php echo !$form->getObject()->isNew()
? 'Actualizar Médico'
: 'Guardar Médico' ?>

</button>

</form>