<?=view('_partials/header')?>

<div class="container">
    <div class="row">
        <div class="col-md-12 mt-5">
            <div class="card">
                <div class="card-header">
                    <h4><?=$title?>
                        <a href="studentai/prideti" class="btn btn-primary float-end"><i class="fa-solid fa-plus me-2"></i>Pridėti studentą</a>
                    </h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Vardas</th>
                                <th>Pavarde</th>
                                <th>El. paštas</th>
                                <th class="text-end">Veiksmai</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($studentai as $studentas):?>
                            <tr>
                                <td><?=$studentas->studentas_id?></td>
                                <td><?=$studentas->vardas?></td>
                                <td><?=$studentas->pavarde?></td>
                                <td><?=$studentas->el_pastas?></td>
                                <td class="text-end">
                                    <a class="text-warning" href="studentai/redaguoti/<?=$studentas->studentas_id?>"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <a class="text-danger" href="studentai/istrinti/<?=$studentas->studentas_id?>" onclick="return confirm('Ar tikrai ištrinti?')" ><i class="fa-solid fa-trash"></i></a>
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