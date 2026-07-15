<?php

/**
 * panel actions.
 *
 * @package    prueba
 * @subpackage panel
 */
class panelActions extends sfActions
{


  public function executeApi(sfWebRequest $request)
  {
      $search = trim($request->getParameter('search', ''));
      $page   = (int)$request->getParameter('page', 1);

      if ($page < 1)
      {
          $page = 1;
      }

      $url = "https://rickandmortyapi.com/api/character/?page=".$page;

      if ($search != '')
      {
          $url .= "&name=".urlencode($search);
      }

      $ch = curl_init();

      curl_setopt($ch, CURLOPT_URL, $url);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
      curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

      $response = curl_exec($ch);

      curl_close($ch);

      $data = json_decode($response, true);

      if (!isset($data['results']))
      {
          $this->launches = array();
          $this->totalPages = 1;
          $this->currentPage = 1;
          $this->search = $search;
          return;
      }

      $this->launches = $data['results'];

      $this->totalPages = $data['info']['pages'];

      $this->currentPage = $page;

      $this->search = $search;
  }

  public function executeIndex(sfWebRequest $request)
  {
    $this->pacientes = Doctrine::getTable('Paciente')->findAll();
    $this->medicos   = Doctrine::getTable('Medico')->findAll();
    $this->citas     = Doctrine::getTable('Cita')->findAll();

    $this->formPaciente = new PacienteForm();
    $this->formMedico   = new MedicoForm();
    $this->formCita     = new CitaForm();
  }

  public function executeCreatePaciente(sfWebRequest $request)
  {
    $form = new PacienteForm();
    $form->bind($request->getParameter($form->getName()));

    if($form->isValid())
    {
      $form->save();
      $this->redirect('panel/index');
    }

    $this->executeIndex($request);
    $this->formPaciente = $form;
    $this->setTemplate('index');
  }

  public function executeEditPaciente(sfWebRequest $request)
  {
      $paciente = Doctrine::getTable('Paciente')->find($request->getParameter('id'));

      $this->executeIndex($request);

      $this->formPaciente = new PacienteForm($paciente);

      $this->abrirModalPaciente = true;

      $this->setTemplate('index');
  }

  public function executeUpdatePaciente(sfWebRequest $request)
  {
    $paciente = Doctrine::getTable('Paciente')->find($request->getParameter('id'));

    $form = new PacienteForm($paciente);

    $form->bind($request->getParameter($form->getName()));

    if($form->isValid())
    {
      $form->save();
      $this->redirect('panel/index');
    }

    $this->executeIndex($request);

    $this->formPaciente = $form;

    $this->setTemplate('index');
  }

  public function executeDeletePaciente(sfWebRequest $request)
  {
    if($paciente = Doctrine::getTable('Paciente')->find($request->getParameter('id')))
    {
      $paciente->delete();
    }

    $this->redirect('panel/index');
  }


  public function executeCreateMedico(sfWebRequest $request)
  {
    $form = new MedicoForm();

    $form->bind($request->getParameter($form->getName()));

    if($form->isValid())
    {
      $form->save();
      $this->redirect('panel/index');
    }

    $this->executeIndex($request);

    $this->formMedico = $form;

    $this->setTemplate('index');
  }

  public function executeEditMedico(sfWebRequest $request)
  {
      $medico = Doctrine::getTable('Medico')->find($request->getParameter('id'));

      $this->executeIndex($request);

      $this->formMedico = new MedicoForm($medico);

      $this->abrirModalMedico = true;

      $this->setTemplate('index');
  }

  public function executeUpdateMedico(sfWebRequest $request)
  {
    $medico = Doctrine::getTable('Medico')->find($request->getParameter('id'));

    $form = new MedicoForm($medico);

    $form->bind($request->getParameter($form->getName()));

    if($form->isValid())
    {
      $form->save();
      $this->redirect('panel/index');
    }

    $this->executeIndex($request);

    $this->formMedico = $form;

    $this->setTemplate('index');
  }

  public function executeDeleteMedico(sfWebRequest $request)
  {
    if($medico = Doctrine::getTable('Medico')->find($request->getParameter('id')))
    {
      $medico->delete();
    }

    $this->redirect('panel/index');
  }



  public function executeCreateCita(sfWebRequest $request)
  {
    $form = new CitaForm();

    $form->bind($request->getParameter($form->getName()));

    if($form->isValid())
    {
      $form->save();
      $this->redirect('panel/index');
    }

    $this->executeIndex($request);

    $this->formCita = $form;

    $this->setTemplate('index');
  }

  public function executeEditCita(sfWebRequest $request)
  {
      $cita = Doctrine::getTable('Cita')->find($request->getParameter('id'));

      $this->executeIndex($request);

      $this->formCita = new CitaForm($cita);

      $this->abrirModalCita = true;

      $this->setTemplate('index');
  }
  public function executeUpdateCita(sfWebRequest $request)
  {
    $cita = Doctrine::getTable('Cita')->find($request->getParameter('id'));

    $form = new CitaForm($cita);

    $form->bind($request->getParameter($form->getName()));

    if($form->isValid())
    {
      $form->save();
      $this->redirect('panel/index');
    }

    $this->executeIndex($request);

    $this->formCita = $form;

    $this->setTemplate('index');
  }

  public function executeDeleteCita(sfWebRequest $request)
  {
    if($cita = Doctrine::getTable('Cita')->find($request->getParameter('id')))
    {
      $cita->delete();
    }

    $this->redirect('panel/index');
  }

}