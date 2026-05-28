<?=view('_partials/header')?>

<div class="container">
    <?=form_open()?>
        <div class="row">
        <div class="col-md-12 mt-5">
            <div class="card">
                <div class="card-header">
                    <h4><?= $title ?>
                        <a class="btn btn-danger float-end" href="registracija"><i class="fa-solid fa-xmark me-2"></i>Atšaukti</a>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
						<div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="studentas_id">Studentas</label>
								<select name="studentas_id" class="form-select" required>
                                    <option value="">-- Pasirinkite studentą --</option>

                                    <?php foreach ($studentai as $studentas): ?>
                                        <option value="<?= $studentas->studentas_id ?>"
                                            <?= isset($registracija) && $registracija->studentas_id == $studentas->studentas_id ? 'selected' : '' ?>>
                                            <?= $studentas->vardas?> <?=$studentas->pavarde ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
							</div>
                             <div class="form-group mb-3">
                                <label for="paskaita_id">Paskaita</label>
								<select name="paskaita_id" class="form-select" required>
                                    <option value="">-- Pasirinkite paskaitą --</option>

                                    <?php foreach ($paskaitos as $paskaita): ?>
                                        <option value="<?= $paskaita->paskaita_id ?>"
                                            <?= isset($registracija) && $registracija->paskaita_id == $paskaita->paskaita_id ? 'selected' : '' ?>>
                                            <?= $paskaita->pavadinimas ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
							</div>
                            <div class="form-group mb-3">
                                <label for="semestras">Semestras</label>
								<select name="semestras" class="form-select" required>
                                    <option value="">-- Pasirinkite semestrą --</option>
                                    <option value="Rudens" <?= isset($registracija) && $registracija->semestras == 'Rudens' ? 'selected' : '' ?>>Rudens</option>
                                    <option value="Pavasario" <?= isset($registracija) && $registracija->semestras == 'Pavasario' ? 'selected' : '' ?>>Pavasario</option>
                                </select>
							</div>
                            <div class="form-group mb-3">
                                <label for="metai">Metai</label>
								<input type="number" name="metai" class="form-control"
                                    value="<?= isset($registracija) ? $registracija->metai : date('Y') ?>" required>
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