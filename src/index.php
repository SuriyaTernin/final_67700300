<?php require_once("config/db.php"); ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Management System</title>

    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Inter', 'Sarabun', sans-serif; background-color: #f0f2f5; color: #333; }
        .main-card { border: none; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); background: #fff; }
        .table thead { background-color: #4e73df; color: white; border-radius: 10px 10px 0 0; }
        .table-responsive { border-radius: 15px; }
        .form-control, .form-select { border-radius: 8px; border: 1px solid #ced4da; padding: 0.6rem; }
        .form-control:focus, .form-select:focus { border-color: #4e73df; box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.1); }
        .btn-primary { background-color: #4e73df; border: none; border-radius: 8px; transition: 0.3s; }
        .btn-primary:hover { background-color: #2e59d9; transform: translateY(-1px); }
        .badge-faculty { background-color: #e8efff; color: #4e73df; border: 1px solid #d1daff; }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-11">
            
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="fw-bold mb-1"><i class="fa-solid fa-address-book text-primary me-2"></i>ระบบบริหารจัดการสมาชิก</h2>
                    <p class="text-muted mb-0">จัดการข้อมูลนักศึกษาและบุคลากรภายในคณะ</p>
                </div>
                <span class="badge bg-white text-primary border border-primary px-3 py-2 rounded-pill shadow-sm">
                    <i class="fa-solid fa-user-group me-1"></i> สมาชิกทั้งหมด: 
                    <strong><?php echo $conn->query("SELECT count(*) FROM members")->fetchColumn(); ?></strong>
                </span>
            </div>

            <div class="card main-card p-4 mb-4">
                <h5 class="mb-4 text-dark fw-bold"><i class="fa-solid fa-circle-plus text-success me-2"></i>ลงทะเบียนสมาชิกใหม่</h5>
                <div class="row g-3">
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">รหัสนักศึกษา</label>
                        <input type="text" id="member_id" class="form-control" placeholder="66xxxxx">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">ชื่อ-นามสกุล</label>
                        <input type="text" id="fullname" class="form-control" placeholder="สมชาย ใจดี">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">คณะ/สาขา</label>
                        <select id="faculty" class="form-select">
                            <option value="" disabled selected>เลือกคณะ...</option>
                            <option value="คณะเทคโนโลยีสารสนเทศ">คณะเทคโนโลยีสารสนเทศ</option>
                            <option value="คณะวิศวกรรมศาสตร์">คณะวิศวกรรมศาสตร์</option>
                            <option value="คณะบริหารธุรกิจ">คณะบริหารธุรกิจ</option>
                            <option value="คณะศิลปศาสตร์">คณะศิลปศาสตร์</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">รายละเอียดเพิ่มเติม</label>
                        <div class="input-group">
                            <button id="addBtn" class="btn btn-primary px-4">
                                <i class="fa-solid fa-save me-1"></i> บันทึก
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card main-card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4 py-3">#</th>
                                <th>รหัสนักศึกษา</th>
                                <th>ชื่อ-นามสกุล</th>
                                <th>คณะ</th>
                                <th class="text-center">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $stmt = $conn->query("SELECT * FROM members ORDER BY id DESC");
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        ?>
                            <tr>
                                <td class="ps-4 text-muted"><?= $row['id'] ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($row['member_id']) ?></td>
                                <td><?= htmlspecialchars($row['fullname']) ?></td>
                                <td><span class="badge badge-faculty rounded-pill px-3"><?= htmlspecialchars($row['faculty']) ?></span></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-warning editBtn"
                                        data-id="<?= $row['id'] ?>"
                                        data-member="<?= $row['member_id'] ?>"
                                        data-name="<?= $row['fullname'] ?>"
                                        data-faculty="<?= $row['faculty'] ?>">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger deleteBtn" data-id="<?= $row['id'] ?>">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-user-pen text-warning me-2"></i>แก้ไขข้อมูล</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" id="edit_id">
                <div class="mb-3">
                    <label class="form-label small fw-bold">รหัสนักศึกษา</label>
                    <input type="text" id="edit_member" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">ชื่อ-นามสกุล</label>
                    <input type="text" id="edit_name" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">คณะ/สาขา</label>
                    <select id="edit_faculty" class="form-select">
                        <option value="คณะเทคโนโลยีสารสนเทศ">คณะเทคโนโลยีสารสนเทศ</option>
                        <option value="คณะวิศวกรรมศาสตร์">คณะวิศวกรรมศาสตร์</option>
                        <option value="คณะบริหารธุรกิจ">คณะบริหารธุรกิจ</option>
                        <option value="คณะศิลปศาสตร์">คณะศิลปศาสตร์</option>
                    </select>
                </div>
                <button id="updateBtn" class="btn btn-primary w-100 py-2 fw-bold">
                    <i class="fa-solid fa-circle-check me-1"></i> ยืนยันการอัปเดต
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script type="module" src="js/index.js"></script>

</body>
</html>