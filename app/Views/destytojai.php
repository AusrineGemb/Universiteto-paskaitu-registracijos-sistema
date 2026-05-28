<?=view('_partials/header')?>

<div class="container">
    <div class="row">
        <div class="col-md-12 mt-5">
            <div class="card">
                <div class="card-header">
                    <h4><?=$title?>
                        <a href="destytojai/prideti" class="btn btn-primary float-end"><i class="fa-solid fa-plus me-2"></i>Pridėti dėstytoją</a>
                    </h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Vardas</th>
                                <th>Pavarde</th>
                                <th>El. pastas</th>
                                <th class="text-end">Veiksmai</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($destytojai as $destytojas):?>
                            <tr>
                                <td><?=$destytojas->destytojas_id?></td>
                                <td><?=$destytojas->vardas?></td>
                                <td><?=$destytojas->pavarde?></td>
                                <td><?=$destytojas->el_pastas?></td>
                                <td class="text-end">
                                    <a class="text-warning" href="destytojai/redaguoti/<?=$destytojas->destytojas_id?>"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <a class="text-danger" href="destytojai/istrinti/<?=$destytojas->destytojas_id?>" onclick="return confirm('Ar tikrai ištrinti?')" ><i class="fa-solid fa-trash"></i></a>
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