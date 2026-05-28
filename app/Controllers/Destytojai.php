<?php

namespace App\Controllers;

class Destytojai extends BaseController
{
    protected $destytojai_model;

    public function __construct() {
        $this->destytojai_model = model('DestytojaiModel');
    }

    public function index()
    {
        $data = array(
            'title' => 'Dėstytojų Sąrašas',
            'destytojai' => $this->destytojai_model->findAll()
        );

        return view('destytojai', $data);
    }

    public function prideti()
    {
        helper('form');

        $data = array(
            'title' => 'Pridėti Dėstytoją',
            'edit' => FALSE,
        );

        if ($this->request->is('POST')) {
            $form_data = array(
                'vardas' => $this->request->getPost('vardas', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
                'pavarde' => $this->request->getPost('pavarde', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
                'el_pastas' => $this->request->getPost('el_pastas', FILTER_SANITIZE_FULL_SPECIAL_CHARS)
            );
            // pre($form_data);
            if ($this->destytojai_model->insert($form_data)){
                return redirect()->to('destytojai');
            }
            
        }

        return view('destytojas', $data);
    }

    public function redaguoti($destytojas_id)
    {
        helper('form');

        $data = array(
            'title' => 'Redaguoti Dėstytoją',
            'edit' => TRUE,
            'destytojas' => $this->destytojai_model->find($destytojas_id),
        );

        if ($this->request->is('POST')) {
             $form_data = array(
                'vardas' => $this->request->getPost('vardas', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
                'pavarde' => $this->request->getPost('pavarde', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
                'el_pastas' => $this->request->getPost('el_pastas', FILTER_SANITIZE_FULL_SPECIAL_CHARS)
            );
            // pre($form_data);
            if ($this->destytojai_model->update($destytojas_id, $form_data)){
                return redirect()->to('destytojai');
            }

        }

        return view('destytojas', $data);
    }

    public function istrinti($destytojas_id)
    {
        $this->destytojai_model->delete($destytojas_id);
        return redirect()->to('destytojai');
    }

}