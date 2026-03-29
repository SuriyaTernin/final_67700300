// ฟังก์ชันช่วยแสดง Alert แบบสวยๆ
const toast = (title, icon) => {
    Swal.fire({ title, icon, timer: 1500, showConfirmButton: false });
}

// CREATE
$("#addBtn").click(function(){
    const data = {
        action: "create",
        member_id: $("#member_id").val(),
        fullname: $("#fullname").val(),
        faculty: $("#faculty").val()
    };

    if(!data.member_id || !data.fullname) {
        Swal.fire("กรุณากรอกข้อมูลให้ครบ", "", "warning");
        return;
    }

    $.post("action/member_action.php", data, function(){
        toast("เพิ่มข้อมูลสำเร็จ", "success");
        setTimeout(() => location.reload(), 1000);
    });
});

// DELETE (ใช้ SweetAlert2 แทน confirm ธรรมดา)
$(".deleteBtn").click(function(){
    const id = $(this).data("id");
    Swal.fire({
        title: 'ยืนยันการลบ?',
        text: "คุณจะไม่สามารถกู้คืนข้อมูลนี้ได้!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'ใช่, ลบเลย!',
        cancelButtonText: 'ยกเลิก'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("action/member_action.php", { action: "delete", id: id }, function(){
                location.reload();
            });
        }
    });
});

// เปิด modal
$(".editBtn").click(function(){
    $("#edit_id").val($(this).data("id"));
    $("#edit_member").val($(this).data("member"));
    $("#edit_name").val($(this).data("name"));
    $("#edit_faculty").val($(this).data("faculty"));
    new bootstrap.Modal(document.getElementById('editModal')).show();
});

// UPDATE
$("#updateBtn").click(function(){
    $.post("action/member_action.php", {
        action: "update",
        id: $("#edit_id").val(),
        member_id: $("#edit_member").val(),
        fullname: $("#edit_name").val(),
        faculty: $("#edit_faculty").val()
    }, function(){
        toast("อัปเดตเรียบร้อย", "success");
        setTimeout(() => location.reload(), 1000);
    });
});