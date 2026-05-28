<?=view('_partials/header')?>

<div class="container">
    <?=form_open()?>
        <div class="row">
        <div class="col-md-12 mt-5">
            <div class="card">
                <div class="card-header">
                    <h4><?= $title ?>
                        <a class="btn btn-danger float-end" href="paskaitos"><i class="fa-solid fa-xmark me-2"></i>Atšaukti</a>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="pavadinimas">Pavadinimas</label>
								<input type="text" class="form-control" required name="pavadinimas" value="<?=($edit)? $paskaita->pavadinimas : ''?>">
							</div>
                        </div>
						<div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="destytojas_id">Dėstytojas</label>
								<select name="destytojas_id" class="form-control" required>
									<option value="">-- Pasirinkite dėstytoją --</option>

									<?php foreach ($destytojai as $destytojas): ?>
										<option value="<?= $destytojas->destytojas_id ?>"
											<?= isset($paskaita) && $paskaita->destytojas_id == $destytojas->destytojas_id ? 'selected' : '' ?>>
											<?= $destytojas->vardas?> <?=$destytojas->pavarde ?>
										</option>
									<?php endforeach; ?>
								</select>
							</div>
                        </div>
						<div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="kreditai">Kreditai</label>
								<input type="number" min="1" class="form-control" required name="kreditai" value="<?=($edit)? $paskaita->kreditai : ''?>">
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