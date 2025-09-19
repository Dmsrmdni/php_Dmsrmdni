<?php
    // connection
    $host = "localhost";
    $user = "root";
    $pass = "password";
    $db = "testdb";

    $conn = new mysqli($host, $user, $pass, $db);
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    $search = isset($_GET['search']) ? $_GET['search'] : "";

    $sql = "
        SELECT h.hobi, COUNT(DISTINCT p.id) as jumlah_person
        FROM hobi h
        JOIN person p ON h.person_id = p.id
    ";

    if (!empty($search)) {
        $sql .= " WHERE h.hobi LIKE '%" . $conn->real_escape_string($search) . "%' ";
    }

    $sql .= " GROUP BY h.hobi ORDER BY jumlah_person DESC";

    $result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Soal A - Soal 2</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    </head>
    <body class="bg-light">
        <div class="container mt-5">
            <div class="card shadow">
                <div class="card-header bg-secondary text-white">
                    <p class="card-title mb-0 fs-4">Soal A - Soal 2</p>
                </div>
                <div class="card-body">
                    <!-- Search -->
                    <form method="get" class="row g-3 mb-4">
                        <div class="col-md-10">
                            <input type="text" name="search" class="form-control" placeholder="Cari hobi..."
                                value="<?=htmlspecialchars($search)?>">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn rounded-pill btn-dark w-100">Search</button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Hobi</th>
                                    <th>Jumlah Person</th>
                                </tr>
                            </thead>
                            <?php 
                            $rows = [];
                            if ($result && $result->num_rows > 0) {
                                $rows = $result->fetch_all(MYSQLI_ASSOC);
                            }
                            ?>
                            <tbody class="rounded-5">
                                <?php if (!empty($rows)): ?>
                                    <?php foreach ($rows as $row): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['hobi']) ?></td>
                                            <td><?= $row['jumlah_person'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="2" class="text-center">Tidak ada data</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    </body>
</html>
<?php $conn->close(); ?>
