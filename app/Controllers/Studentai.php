<?php

namespace App\Controllers;

class Studentai extends BaseController
{
    protected $studentai_model;

    public function __construct() {
        $this->studentai_model = model('StudentaiModel');
    }

    public function index()
    {
        $data = array(
            'title' => 'Studentų Sąrašas',
            'studentai' => $this->studentai_model->findAll()
        );

        return view('studentai', $data);
    }

    public function prideti()
    {
        helper('form');

        $data = array(
            'title' => 'Pridėti Studentą',
            'edit' => FALSE,
        );

        if ($this->request->is('POST')) {
            $form_data = array(
                'vardas' => $this->request->getPost('vardas', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
                'pavarde' => $this->request->getPost('pavarde', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
                'el_pastas' => $this->request->getPost('el_pastas', FILTER_SANITIZE_FULL_SPECIAL_CHARS)
            );
            // pre($form_data);
            if ($this->studentai_model->insert($form_data)){
                return redirect()->to('studentai');
            }
            
        }

        return view('studentas', $data);
    }

    public function redaguoti($studentas_id)
    {
        helper('form');

        $data = array(
            'title' => 'Redaguoti studentą',
            'edit' => TRUE,
            'studentas' => $this->studentai_model->find($studentas_id),
        );

        if ($this->request->is('POST')) {
             $form_data = array(
                'vardas' => $this->request->getPost('vardas', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
                'pavarde' => $this->request->getPost('pavarde', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
                'el_pastas' => $this->request->getPost('el_pastas', FILTER_SANITIZE_FULL_SPECIAL_CHARS)
            );
            // pre($form_data);
            if ($this->studentai_model->update($studentas_id, $form_data)){
                return redirect()->to('studentai');
            }

        }

        return view('studentas', $data);
    }

    public function istrinti($studentas_id)
    {
        $this->studentai_model->delete($studentas_id);
        return redirect()->to('studentai');
    }

}