<?php

namespace App\Controllers;

class Paskaitos extends BaseController
{
    protected $paskaitos_model;

    public function __construct() {
        $this->paskaitos_model = model('PaskaitosModel');
        $this->destytojai_model = model('DestytojaiModel');
    }

    public function index()
    {
        $data = array(
            'title' => 'Paskaitų Sąrašas',
            'paskaitos' => $this->paskaitos_model->getPaskaitosSuDestytojais()
        );

        return view('paskaitos', $data);
    }

    public function prideti()
    {
        helper('form');

        $data = array(
            'title' => 'Pridėti paskaitą',
            'edit' => FALSE,
            'destytojai' => $this->destytojai_model->findAll(),
        );

        if ($this->request->is('POST')) {
            $form_data = array(
                'pavadinimas' => $this->request->getPost('pavadinimas', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
                'destytojas_id' => $this->request->getPost('destytojas_id', FILTER_SANITIZE_NUMBER_INT),
                'kreditai' => $this->request->getPost('kreditai', FILTER_SANITIZE_NUMBER_INT)
            );
            // pre($form_data);
            if ($this->paskaitos_model->insert($form_data)){
                return redirect()->to('paskaitos');
            }
            
        }

        return view('paskaita', $data);
    }

    public function redaguoti($paskaita_id)
    {
        helper('form');

        $data = array(
            'title' => 'Redaguoti kursą',
            'edit' => TRUE,
            'paskaita' => $this->paskaitos_model->find($paskaita_id),
            'destytojai' => $this->destytojai_model->findAll(),
        );

        if ($this->request->is('POST')) {
             $form_data = array(
                'pavadinimas' => $this->request->getPost('pavadinimas', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
                'destytojas_id' => $this->request->getPost('destytojas_id', FILTER_SANITIZE_NUMBER_INT),
                'kreditai' => $this->request->getPost('kreditai', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
            );
            // pre($form_data);
            if ($this->paskaitos_model->update($paskaita_id, $form_data)){
                return redirect()->to('paskaitos');
            }

        }

        return view('paskaita', $data);
    }

    public function istrinti($paskaita_id)
    {
        $this->paskaitos_model->delete($paskaita_id);
        return redirect()->to('paskaitos');
    }

}