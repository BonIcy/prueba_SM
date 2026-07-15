<?php

/**
 * Paciente filter form.
 *
 * @package    reto
 * @subpackage filter
 * @author     Your name here
 * @version    SVN: $Id: sfDoctrineFormFilterTemplate.php 23810 2009-11-12 11:07:44Z Kris.Wallsmith $
 */
class PacienteFormFilter extends BasePacienteFormFilter
{
  public function configure()
  {
    $this->widgetSchema['medico_id'] = new sfWidgetFormDoctrineChoice([
      'model' => 'sfGuardUser',
      'add_empty' => true,
      'method' => 'getNombreCompleto',
    ]);

    $this->validatorSchema['medico_id'] = new sfValidatorDoctrineChoice([
      'model' => 'sfGuardUser',
      'required' => false,
    ]);
  }
}