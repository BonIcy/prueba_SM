<?php

/**
 * Cita form base class.
 *
 * @method Cita getObject() Returns the current form's model object
 *
 * @package    MedicalControl
 * @subpackage form
 * @author     Jesús Martínez
 * @version    SVN: $Id: sfDoctrineFormGeneratedTemplate.php 24171 2009-11-19 16:37:50Z Kris.Wallsmith $
 */
abstract class BaseCitaForm extends BaseFormDoctrine
{
  public function setup()
  {
    $this->setWidgets(array(
      'id'            => new sfWidgetFormInputHidden(),
      'fecha'         => new sfWidgetFormDate(),
      'hora'          => new sfWidgetFormTime(),
      'motivo'        => new sfWidgetFormTextarea(),
      'observaciones' => new sfWidgetFormTextarea(),
      'estado'        => new sfWidgetFormInputText(),
      'paciente_id'   => new sfWidgetFormDoctrineChoice(array('model' => $this->getRelatedModelName('Paciente'), 'add_empty' => false)),
      'medico_id'     => new sfWidgetFormDoctrineChoice(array('model' => $this->getRelatedModelName('Medico'), 'add_empty' => false)),
    ));

    $this->setValidators(array(
      'id'            => new sfValidatorDoctrineChoice(array('model' => $this->getModelName(), 'column' => 'id', 'required' => false)),
      'fecha'         => new sfValidatorDate(),
      'hora'          => new sfValidatorTime(),
      'motivo'        => new sfValidatorString(array('required' => false)),
      'observaciones' => new sfValidatorString(array('required' => false)),
      'estado'        => new sfValidatorString(array('max_length' => 20, 'required' => false)),
      'paciente_id'   => new sfValidatorDoctrineChoice(array('model' => $this->getRelatedModelName('Paciente'))),
      'medico_id'     => new sfValidatorDoctrineChoice(array('model' => $this->getRelatedModelName('Medico'))),
    ));

    $this->widgetSchema->setNameFormat('cita[%s]');

    $this->errorSchema = new sfValidatorErrorSchema($this->validatorSchema);

    $this->setupInheritance();

    parent::setup();
  }

  public function getModelName()
  {
    return 'Cita';
  }

}
