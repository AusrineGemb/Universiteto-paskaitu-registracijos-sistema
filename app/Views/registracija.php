<?=view('_partials/header')?>

<div class="container">
    <div class="row">
        <div class="col-md-12 mt-5">
            <div class="card">
                <div class="card-header">
                    <h4><?=$title?>
                        <a href="registracija/prideti" class="btn btn-primary float-end"><i class="fa-solid fa-plus me-2"></i>Pridėti registraciją</a>
                    </h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Studentas</th>
                                <th>Kursas</th>
                                <th>Semestras</th>
                                <th>Metai</th>
                                <th>Registracijos data</th>
                                <th class="text-end">Veiksmai</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($registracijos as $registracija):?>
                            <tr>
                                <td><?=$registracija->registracija_id?></td>
                                <td><?=$registracija->studento_vardas?> <?=$registracija->studento_pavarde?></td>
                                <td><?=$registracija->paskaitos_pavadinimas?></td>
                                <td><?=$registracija->semestras?></td>
                                <td><?=$registracija->metai?></td>
                                <td><?=$registracija->registracijos_data?></td>
                                <td class="text-end">
                                    <a class="text-warning" href="registracija/redaguoti/<?=$registracija->registracija_id?>"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <a class="text-danger" href="registracija/istrinti/<?=$registracija->registracija_id?>" onclick="return confirm('Ar tikrai ištrinti?')" ><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?=view('_partials/footer')?>