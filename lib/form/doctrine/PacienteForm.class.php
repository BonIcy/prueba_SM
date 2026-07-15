<?php

/**
 * Paciente form.
 *
 * @package    prueba
 * @subpackage form
 * @author     Jesús Martínez
 * @version    SVN: $Id: sfDoctrineFormTemplate.php 23810 2009-11-12 11:07:44Z Kris.Wallsmith $
 */

class PacienteForm extends BasePacienteForm
{
  public function configure()
  {
    $this->widgetSchema['fecha_nacimiento'] = new sfWidgetFormInputText(array(), array(
      'type' => 'date'
    ));
  }
}
