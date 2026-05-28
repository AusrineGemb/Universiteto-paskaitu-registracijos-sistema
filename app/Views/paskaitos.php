<?=view('_partials/header')?>

<div class="container">
    <div class="row">
        <div class="col-md-12 mt-5">
            <div class="card">
                <div class="card-header">
                    <h4><?=$title?>
                        <a href="paskaitos/prideti" class="btn btn-primary float-end"><i class="fa-solid fa-plus me-2"></i>Pridėti paskaitą</a>
                    </h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pavadinimas</th>
                                <th>Dėstytojas</th>
                                <th>Kreditai</th>
                                <th class="text-end">Veiksmai</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($paskaitos as $paskaita):?>
                            <tr>
                                <td><?=$paskaita->paskaita_id?></td>
                                <td><?=$paskaita->pavadinimas?></td>
                                <td><?=$paskaita->vardas?> <?=$paskaita->pavarde?></td>
                                <td><?=$paskaita->kreditai?></td>
                                <td class="text-end">
                                    <a class="text-warning" href="paskaitos/redaguoti/<?=$paskaita->paskaita_id?>"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <a class="text-danger" href="paskaitos/istrinti/<?=$paskaita->paskaita_id?>" onclick="return confirm('Ar tikrai ištrinti?')" ><i class="fa-solid fa-trash"></i></a>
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