<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Soal A - Soal 1</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  </head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-secondary text-white">
            <p class="card-title mb-0 fs-4">Soal A - Soal 1</p>
        </div>
        <div class="card-body p-4">
            <!-- Step 1 -->
            <?php if (!isset($_POST['step'])): ?>
                <form method="post" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Inputkan Jumlah Baris:</label>
                        <input type="number" name="rows" min="1" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Inputkan Jumlah Kolom:</label>
                        <input type="number" name="cols" min="1" class="form-control" required>
                    </div>
                    <input type="hidden" name="step" value="2">
                    <div class="col-12">
                        <button type="submit" class="btn btn-secondary rounded-pill px-4">Submit</button>
                    </div>
                </form>
            <!-- Step 2 -->
            <?php elseif ($_POST['step'] == 2): ?>
                <?php
                    $rows = (int) $_POST['rows'];
                    $cols = (int) $_POST['cols'];
                    $_SESSION['rows'] = $rows;
                    $_SESSION['cols'] = $cols;
                ?>
                <form method="post" class="mt-3">
                    <div class="row g-3">
                        <?php for ($i = 1; $i <= $rows; $i++): ?>
                            <?php for ($j = 1; $j <= $cols; $j++): ?>
                                <div class="col-md-4">
                                    <div class="input-group">
                                        <span class="input-group-text bg-secondary text-white"><?= $i ?>.<?= $j ?></span>
                                        <input type="text" 
                                            name="data[<?= $i ?>][<?= $j ?>]" 
                                            class="form-control" 
                                            required>
                                    </div>
                                </div>
                            <?php endfor; ?>
                        <?php endfor; ?>
                    </div>
                    <input type="hidden" name="step" value="3">
                    <div class="mt-3">
                        <button type="submit" class="btn btn-secondary rounded-pill px-4">Submit</button>
                    </div>
                </form>
            <!-- Step 3 -->
            <?php elseif ($_POST['step'] == 3): ?>
                <?php
                    $rows = $_SESSION['rows'];
                    $cols = $_SESSION['cols'];
                    $data = $_POST['data'];
                ?>
               <div class="border rounded-4 bg-white p-3">
                    <ul class="list-group list-group-flush">
                        <?php for ($i = 1; $i <= $rows; $i++): ?>
                            <?php for ($j = 1; $j <= $cols; $j++): ?>
                                <li class="list-group-item">
                                    <strong><?= $i ?>.<?= $j ?></strong> : <?= htmlspecialchars($data[$i][$j]) ?>
                                </li>
                            <?php endfor; ?>
                        <?php endfor; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>
</html>
