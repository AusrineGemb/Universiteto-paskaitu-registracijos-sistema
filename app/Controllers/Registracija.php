<?php

namespace App\Controllers;

class Registracija extends BaseController
{
    protected $registracija_model;
    protected $studentai_model;
    protected $paskaitos_model;

    public function __construct() {
        $this->registracija_model = model('RegistracijaModel');
        $this->studentai_model = model('StudentaiModel');
        $this->paskaitos_model = model('PaskaitosModel');
    }

    public function index()
    {
        $data = array(
            'title' => 'Registracijų Sąrašas',
            'registracijos' => $this->registracija_model->getRegistracijos()
        );

        return view('registracija', $data);
    }

    public function prideti()
    {
        helper('form');

        $data = array(
            'title' => 'užsiregistruoti',
            'edit' => FALSE,
            'studentai' => $this->studentai_model->findAll(),
            'paskaitos' => $this->paskaitos_model->findAll(),
        );

        if ($this->request->is('POST')) {
            $form_data = array(
                'studentas_id' => $this->request->getPost('studentas_id', FILTER_SANITIZE_NUMBER_INT),
                'paskaita_id' => $this->request->getPost('paskaita_id', FILTER_SANITIZE_NUMBER_INT),
                'semestras' => $this->request->getPost('semestras', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
                'metai' => $this->request->getPost('metai', FILTER_SANITIZE_NUMBER_INT),
            );
            // pre($form_data);
            if ($this->registracija_model->insert($form_data)){
                return redirect()->to('registracija');
            }
            
        }

        return view('registracijaF', $data);
    }

    public function redaguoti($registracija_id)
    {
        helper('form');

        $data = array(
            'title' => 'Redaguoti studentą',
            'edit' => TRUE,
            'registracija' => $this->registracija_model->find($registracija_id),
            'studentai' => $this->studentai_model->findAll(),
            'paskaitos' => $this->paskaitos_model->findAll(),
        );

        if ($this->request->is('POST')) {
             $form_data = array(
                'studentas_id' => $this->request->getPost('studentas_id', FILTER_SANITIZE_NUMBER_INT),
                'paskaita_id' => $this->request->getPost('paskaita_id', FILTER_SANITIZE_NUMBER_INT),
                'semestras' => $this->request->getPost('semestras', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
                'metai' => $this->request->getPost('metai', FILTER_SANITIZE_NUMBER_INT),
            );
            // pre($form_data);
            if ($this->registracija_model->update($registracija_id, $form_data)){
                return redirect()->to('registracija');
            }

        }

        return view('registracijaF', $data);
    }

    public function istrinti($registracija_id)
    {
        $this->registracija_model->delete($registracija_id);
        return redirect()->to('registracija');
    }

}