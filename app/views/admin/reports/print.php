<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            padding: 30px;
            background-color: #fff;
            color: #000;
        }
        .report-header {
            border-bottom: 3px double #000;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        .company-name {
            font-size: 1.8rem;
            font-weight: bold;
            text-transform: uppercase;
        }
        .report-title {
            text-align: center;
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 25px;
            text-decoration: underline;
        }
        .meta-info {
            margin-bottom: 20px;
            font-size: 0.95rem;
        }
        .table-print th {
            background-color: #f2f2f2 !important;
            color: #000 !important;
            border: 1px solid #000 !important;
            text-align: center;
            font-weight: bold;
            padding: 8px;
        }
        .table-print td {
            border: 1px solid #000 !important;
            padding: 8px;
            vertical-align: middle;
        }
        .badge {
            border: 1px solid #000 !important;
            color: #000 !important;
            background-color: transparent !important;
            padding: 3px 6px;
        }
        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

<!-- Close Print / Back Button for visual ease (non-printed) -->
<div class="no-print mb-4 d-flex justify-content-between">
    <button onclick="window.close()" class="btn btn-sm btn-secondary"><i class="bi bi-x-circle"></i> Tutup Halaman</button>
    <button onclick="window.print()" class="btn btn-sm btn-primary"><i class="bi bi-printer"></i> Cetak Ulang</button>
</div>

<!-- Formal Header / Kop Surat -->
<div class="report-header text-center">
    <div class="company-name"><?= htmlspecialchars($company_name) ?></div>
    <div class="small">Tlp: <?= htmlspecialchars($company_phone) ?> | Alamat: <?= htmlspecialchars($company_address) ?></div>
</div>

<!-- Report Title -->
<div class="report-title"><?= htmlspecialchars($title) ?></div>

<!-- Meta info -->
<div class="meta-info">
    <table class="table table-sm table-borderless m-0 w-auto" style="font-size: 0.95rem;">
        <tr>
            <td>Departemen</td>
            <td>:</td>
            <td><strong><?= htmlspecialchars($department_name) ?></strong></td>
        </tr>
        <tr>
            <td>Tanggal Cetak</td>
            <td>:</td>
            <td><?= date('d-m-Y H:i') ?> WIB</td>
        </tr>
    </table>
</div>

<!-- Data Table -->
<table class="table table-bordered table-print w-100">
    <thead>
        <?php if ($type === 'daily'): ?>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">NIP</th>
                <th>Nama Karyawan</th>
                <th>Departemen</th>
                <th>Jabatan</th>
                <th style="width: 12%;">Jam Masuk</th>
                <th style="width: 12%;">Jam Pulang</th>
                <th style="width: 12%;">Status</th>
            </tr>
        <?php else: ?>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 15%;">NIP</th>
                <th>Nama Karyawan</th>
                <th>Departemen</th>
                <th style="width: 12%;">Jam Masuk</th>
                <th style="width: 12%;">Jam Pulang</th>
                <th style="width: 12%;">Status</th>
            </tr>
        <?php endif; ?>
    </thead>
    <tbody>
        <?php if (empty($results)): ?>
            <tr>
                <td colspan="8" class="text-center py-4">Tidak ada data kehadiran yang tercatat.</td>
            </tr>
        <?php else: ?>
            <?php 
            $no = 1; 
            foreach ($results as $row): 
            ?>
                <?php if ($type === 'daily'): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="text-center"><?= $row['nip'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['department_name'] ? $row['department_name'] : '-') ?></td>
                        <td><?= htmlspecialchars($row['position_name'] ? $row['position_name'] : '-') ?></td>
                        <td class="text-center"><?= $row['check_in'] ? date('H:i', strtotime($row['check_in'])) : '-' ?></td>
                        <td class="text-center"><?= $row['check_out'] ? date('H:i', strtotime($row['check_out'])) : '-' ?></td>
                        <td class="text-center"><span class="badge"><?= $row['status'] ?></span></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="text-center"><?= date('d-m-Y', strtotime($row['attendance_date'])) ?></td>
                        <td class="text-center"><?= $row['nip'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['department_name'] ? $row['department_name'] : '-') ?></td>
                        <td class="text-center"><?= $row['check_in'] ? date('H:i', strtotime($row['check_in'])) : '-' ?></td>
                        <td class="text-center"><?= $row['check_out'] ? date('H:i', strtotime($row['check_out'])) : '-' ?></td>
                        <td class="text-center"><span class="badge"><?= $row['status'] ?></span></td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<!-- Signature Section -->
<div class="row mt-5">
    <div class="col-8"></div>
    <div class="col-4 text-center">
        <div>Jakarta, <?= date('d F Y') ?></div>
        <div class="mb-5">HRD Manager</div>
        <div class="fw-bold mt-5">( ____________________ )</div>
    </div>
</div>

<!-- Trigger Print Automatically -->
<script>
    window.onload = function() {
        window.print();
    }
</script>
</body>
</html>
