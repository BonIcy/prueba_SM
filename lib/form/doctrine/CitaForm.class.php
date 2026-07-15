<?php

/**
 * Cita form.
 *
 * @package    MedicalControl
 * @subpackage form
 * @author     Jesús Martínez
 * @version    SVN: $Id: sfDoctrineFormTemplate.php 23810 2009-11-12 11:07:44Z Kris.Wallsmith $
 */

class CitaForm extends BaseCitaForm
{
  public function configure()
  {
    $this->widgetSchema['fecha'] = new sfWidgetFormInput(
      array(),
      array('type' => 'date')
    );

    $this->widgetSchema['hora'] = new sfWidgetFormInput(
      array(),
      array('type' => 'time')
    );

    $this->validatorSchema->setPostValidator(
      new sfValidatorCallback(array(
        'callback' => array($this, 'validarCita')
      ))
    );
  }


  public function validarCita($validator, $values)
  {
    $fecha     = $values['fecha'];
    $hora      = substr($values['hora'], 0, 5);
    $medico    = $values['medico_id'];
    $paciente  = $values['paciente_id'];

    $hoy = date('Y-m-d');

// fecha
    if ($fecha < $hoy)
    {
      throw new sfValidatorErrorSchema($validator, array(
        'fecha' => new sfValidatorError(
          $validator,
          'No se pueden registrar citas en fechas anteriores.'
        )
      ));
    }

// hola
    if ($fecha == $hoy)
    {
      if (strtotime($hora) < strtotime(date('H:i')))
      {
        throw new sfValidatorErrorSchema($validator, array(
          'hora' => new sfValidatorError(
            $validator,
            'La hora no puede ser anterior a la hora actual.'
          )
        ));
      }
    }

    $horaNueva = strtotime($hora);

// medico 30 mins

    $qMedico = Doctrine_Query::create()
      ->from('Cita c')
      ->where('c.medico_id = ?', $medico)
      ->andWhere('c.fecha = ?', $fecha);

    if (!$this->getObject()->isNew())
    {
      $qMedico->andWhere('c.id <> ?', $this->getObject()->getId());
    }

    $citasMedico = $qMedico->execute();

    foreach ($citasMedico as $cita)
    {
      $horaExistente = strtotime(substr($cita->getHora(), 0, 5));

      if (abs($horaNueva - $horaExistente) < 1800)
      {
        throw new sfValidatorErrorSchema($validator, array(
          'hora' => new sfValidatorError(
            $validator,
            'El médico ya tiene una cita dentro de los 30 minutos de ese horario.'
          )
        ));
      }
    }

// paciente 15 mins

    $qPaciente = Doctrine_Query::create()
      ->from('Cita c')
      ->where('c.paciente_id = ?', $paciente)
      ->andWhere('c.fecha = ?', $fecha);

    if (!$this->getObject()->isNew())
    {
      $qPaciente->andWhere('c.id <> ?', $this->getObject()->getId());
    }

    $citasPaciente = $qPaciente->execute();

    foreach ($citasPaciente as $cita)
    {
      $horaExistente = strtotime(substr($cita->getHora(), 0, 5));

      if (abs($horaNueva - $horaExistente) < 900)
      {
        throw new sfValidatorErrorSchema($validator, array(
          'hora' => new sfValidatorError(
            $validator,
            'El paciente ya tiene una cita dentro de los 15 minutos de ese horario.'
          )
        ));
      }
    }

    return $values;
  }
}