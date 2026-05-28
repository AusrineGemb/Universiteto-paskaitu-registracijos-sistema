<?= view('_partials/header') ?>

<div class="container mt-4">

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h1 class="card-title mb-3">Informacija apie projektą</h1>

            <p class="mb-1">
                <strong>Vardas Pavardė: </strong> Aušrinė Gembutaitė
            </p>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h2 class="mb-0">Duomenų bazės modelis</h2>
        </div>

        <div class="card-body">
            <img 
                src="<?= base_url('modelis.png') ?>" 
                alt="Duomenų bazės modelis" 
                class="img-fluid rounded border"
            >
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h2 class="mb-0">Duomenų bazės SQL kodas</h2>
        </div>

        <div class="card-body">
            <pre class="bg-light border rounded p-3">
                CREATE DATABASE universitetas;
                USE universitetas;

                CREATE TABLE destytojai (
                    destytojas_id INT AUTO_INCREMENT PRIMARY KEY,
                    vardas VARCHAR(50) NOT NULL,
                    pavarde VARCHAR(50) NOT NULL,
                    el_pastas VARCHAR(100) NOT NULL UNIQUE,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME NULL,
                    deleted_at DATETIME NULL
                );

                CREATE TABLE studentai (
                    studentas_id INT AUTO_INCREMENT PRIMARY KEY,
                    vardas VARCHAR(50) NOT NULL,
                    pavarde VARCHAR(50) NOT NULL,
                    el_pastas VARCHAR(100) NOT NULL UNIQUE,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME NULL,
                    deleted_at DATETIME NULL
                );

                CREATE TABLE paskaitos (
                    paskaita_id INT AUTO_INCREMENT PRIMARY KEY,
                    pavadinimas VARCHAR(100) NOT NULL,
                    kreditai TINYINT NOT NULL,
                    destytojas_id INT NOT NULL,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME NULL,
                    deleted_at DATETIME NULL,
                    FOREIGN KEY (destytojas_id) REFERENCES destytojai(destytojas_id),
                    INDEX (destytojas_id)
                );

                CREATE TABLE registracija (
                    registracija_id INT AUTO_INCREMENT PRIMARY KEY,
                    studentas_id INT NOT NULL,
                    paskaita_id INT NOT NULL,
                    semestras ENUM('Rudens', 'Pavasario') NOT NULL,
                    metai SMALLINT NOT NULL,
                    registracijos_data DATE DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME NULL,
                    deleted_at DATETIME NULL,
                    FOREIGN KEY (studentas_id) REFERENCES studentai(studentas_id),
                    FOREIGN KEY (paskaita_id) REFERENCES paskaitos(paskaita_id),
                    INDEX (studentas_id),
                    INDEX (paskaita_id),
                    UNIQUE (studentas_id, paskaita_id, semestras, metai)
                );

                INSERT INTO destytojai (vardas, pavarde, el_pastas) VALUES
                ('Jonas', 'Kazlauskas', 'jonas.kazlauskas@uni.lt'),
                ('Asta', 'Petrauskiene', 'asta.petrauskiene@uni.lt'),
                ('Mantas', 'Jankauskas', 'mantas.jankauskas@uni.lt'),
                ('Rasa', 'Vaitkiene', 'rasa.vaitkiene@uni.lt'),
                ('Tomas', 'Stankevicius', 'tomas.stankevicius@uni.lt');

                INSERT INTO studentai (vardas, pavarde, el_pastas) VALUES
                ('Marius', 'Paulauskas', 'marius.paulauskas@student.uni.lt'),
                ('Ieva', 'Simkute', 'ieva.simkute@student.uni.lt'),
                ('Domas', 'Butkus', 'domas.butkus@student.uni.lt'),
                ('Gabriele', 'Navickaite', 'gabriele.navickaite@student.uni.lt'),
                ('Lukas', 'Zukauskas', 'lukas.zukauskas@student.uni.lt');

                INSERT INTO paskaitos (pavadinimas, kreditai, destytojas_id) VALUES
                ('Duomenų bazės', 6, 1),
                ('Programavimo pagrindai', 6, 2),
                ('Interneto technologijos', 5, 3),
                ('Kompiuterių tinklai', 5, 4),
                ('Informacinių sistemų projektavimas', 6, 5);

                INSERT INTO registracija
                (studentas_id, paskaita_id, semestras, metai) VALUES
                (1, 1, 'Rudens', 2025),
                (2, 1, 'Rudens', 2025),
                (3, 2, 'Rudens', 2025),
                (4, 3, 'Pavasario', 2026),
                (5, 4, 'Pavasario', 2026);
            </pre>
        </div>
    </div>

</div>

<?= view('_partials/footer') ?>