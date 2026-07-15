<div class="container">

<h1 class="mb-5 text-center">

<h1>Aplicativo Médico</h1>

<h2>Pacientes</h2>

<div class="mb-3">

    <button
        class="btn btn-success"
        data-bs-toggle="modal"
        data-bs-target="#modalPaciente">

        + Nuevo Paciente

    </button>

</div>

<div class="modal fade"
     id="modalPaciente"
     tabindex="-1">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">

                    Registrar Paciente

                </h5>

                <button
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <?php include_partial('form_paciente', array(
                    'form'=>$formPaciente
                )) ?>

            </div>

        </div>

    </div>

</div>

<table id="tablaPacientes" class="display">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Documento</th>
            <th>Teléfono</th>
            <th>Correo</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach ($pacientes as $paciente): ?>

        <tr>

            <td>
                <?php echo $paciente->getNombre() ?>
                <?php echo $paciente->getApellido() ?>
            </td>

            <td>
                <?php echo $paciente->getDocumento() ?>
            </td>

            <td>
                <?php echo $paciente->getTelefono() ?>
            </td>

            <td>
                <?php echo $paciente->getCorreo() ?>
            </td>

            <td>

                <a href="<?php echo url_for('panel/editPaciente?id='.$paciente->getId()) ?>">
                    Editar
                </a>

                |

                <form
                    action="<?php echo url_for('panel/deletePaciente?id='.$paciente->getId()) ?>"
                    method="post"
                    style="display:inline;"
                    onsubmit="return confirm('¿Eliminar paciente?');">

                    <input type="submit" value="Eliminar">

                </form>

            </td>

        </tr>

    <?php endforeach; ?>

    </tbody>

</table>


<hr><br>



<h2>Médicos</h2>

<div class="mb-3">

    <button
        class="btn btn-primary"
        data-bs-toggle="modal"
        data-bs-target="#modalMedico">

        + Nuevo Médico

    </button>

</div>

<div class="modal fade"
     id="modalMedico"
     tabindex="-1">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">

                    Registrar Médico

                </h5>

                <button
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <?php include_partial('form_medico', array(
                    'form'=>$formMedico
                )) ?>

            </div>

        </div>

    </div>

</div>

<table id="tablaMedicos" class="display">

    <thead>

        <tr>

            <th>Nombre</th>

            <th>Especialidad</th>

            <th>Teléfono</th>

            <th>Correo</th>

            <th>Acciones</th>

        </tr>

    </thead>

    <tbody>

    <?php foreach($medicos as $medico): ?>

        <tr>

            <td>

                <?php echo $medico->getNombre() ?>

                <?php echo $medico->getApellido() ?>

            </td>

            <td>

                <?php echo $medico->getEspecialidad() ?>

            </td>

            <td>

                <?php echo $medico->getTelefono() ?>

            </td>

            <td>

                <?php echo $medico->getCorreo() ?>

            </td>

            <td>

                <a href="<?php echo url_for('panel/editMedico?id='.$medico->getId()) ?>">
                    Editar
                </a>

                |

                <form
                    action="<?php echo url_for('panel/deleteMedico?id='.$medico->getId()) ?>"
                    method="post"
                    style="display:inline;"
                    onsubmit="return confirm('¿Eliminar médico?');">

                    <input type="submit" value="Eliminar">

                </form>

            </td>

        </tr>

    <?php endforeach; ?>

    </tbody>

</table>


<hr><br>




<h2>Citas</h2>

<div class="mb-3">

    <button
        class="btn btn-warning"
        data-bs-toggle="modal"
        data-bs-target="#modalCita">

        + Nueva Cita

    </button>

</div>

<div class="modal fade"
     id="modalCita"
     tabindex="-1">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">

                    Registrar Cita

                </h5>

                <button
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <?php include_partial('form_cita', array(
                    'form'=>$formCita
                )) ?>

            </div>

        </div>

    </div>

</div>

<table id="tablaCitas" class="display">

    <thead>

        <tr>

            <th>Paciente</th>

            <th>Médico</th>

            <th>Fecha</th>

            <th>Hora</th>

            <th>Estado</th>

            <th>Motivo</th>

            <th>Acciones</th>

        </tr>

    </thead>

    <tbody>

    <?php foreach($citas as $cita): ?>

        <tr>

            <td>

                <?php echo $cita->getPaciente()->getNombre(); ?>

                <?php echo $cita->getPaciente()->getApellido(); ?>

            </td>

            <td>

                <?php echo $cita->getMedico()->getNombre(); ?>

                <?php echo $cita->getMedico()->getApellido(); ?>

            </td>

            <td>

                <?php echo $cita->getFecha(); ?>

            </td>

            <td>

                <?php echo $cita->getHora(); ?>

            </td>

            <td>

                <?php echo $cita->getEstado(); ?>

            </td>

            <td>

                <?php echo $cita->getMotivo(); ?>

            </td>

            <td>

                <a href="<?php echo url_for('panel/editCita?id='.$cita->getId()) ?>">
                    Editar
                </a>

                |

                <form
                    action="<?php echo url_for('panel/deleteCita?id='.$cita->getId()) ?>"
                    method="post"
                    style="display:inline;"
                    onsubmit="return confirm('¿Eliminar cita?');">

                    <input type="submit" value="Eliminar">

                </form>

            </td>

        </tr>

    <?php endforeach; ?>

    </tbody>

</table>

<br><br>

<p>

    <a href="<?php echo url_for('panel/api') ?>">

        Ver API Rick & Morty

    </a>

</p>

<script>
$(document).ready(function(){

    $('#tablaPacientes').DataTable({
        language:{
            url:'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json'
        }
    });

    $('#tablaMedicos').DataTable({
        language:{
            url:'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json'
        }
    });

    $('#tablaCitas').DataTable({
        language:{
            url:'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json'
        }
    });

    <?php if(isset($abrirModalPaciente) && $abrirModalPaciente): ?>
        new bootstrap.Modal(
            document.getElementById('modalPaciente')
        ).show();
    <?php endif; ?>

    <?php if(isset($abrirModalMedico) && $abrirModalMedico): ?>
        new bootstrap.Modal(
            document.getElementById('modalMedico')
        ).show();
    <?php endif; ?>

    <?php if(isset($abrirModalCita) && $abrirModalCita): ?>
        new bootstrap.Modal(
            document.getElementById('modalCita')
        ).show();
    <?php endif; ?>

});
</script>
</div>