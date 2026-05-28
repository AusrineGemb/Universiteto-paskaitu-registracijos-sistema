<?=view('_partials/header')?>

<div class="container">
    <?=form_open()?>
        <div class="row">
        <div class="col-md-12 mt-5">
            <div class="card">
                <div class="card-header">
                    <h4><?= $title ?>
                        <a class="btn btn-danger float-end" href="destytojai"><i class="fa-solid fa-xmark me-2"></i>Atšaukti</a>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="vardas">Vardas</label>
								<input type="text" class="form-control" required name="vardas" value="<?=($edit)? $destytojas->vardas : ''?>">
							</div>
                        </div>
						<div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="pavarde">Pavardė</label>
								<input type="text" class="form-control" required name="pavarde" value="<?=($edit)? $destytojas->pavarde : ''?>">
							</div>
                        </div>
						<div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="el_pastas">El. paštas</label>
								<input type="email" class="form-control" required name="el_pastas" value="<?=($edit)? $destytojas->el_pastas : ''?>">
							</div>
                        </div>
                         <div class="col-md-12">
                            <div class="form-group">
							   <button class="btn btn-success" type="submit"><i class="fa-solid fa-check me-2"></i>Išsaugoti</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    <?=form_close()?>

</div>

<?=view('_partials/footer')?>