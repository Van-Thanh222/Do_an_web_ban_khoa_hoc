<?php
$user_id = $_SESSION['id'];

$ketnoi = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc') or die('Lỗi kết nối !!!');
$sql = "SELECT role FROM users WHERE id = '$user_id'";
$ketqua = mysqli_query($ketnoi, $sql);
$row = mysqli_fetch_assoc($ketqua);
$role = $row['role'];

if ($role === 'admin') {
    $teachers = mysqli_query($ketnoi, "SELECT id, name FROM users WHERE role = 'teacher'");
} elseif ($role === 'teacher') {
    $teacher_id = $user_id;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $certificate = $_POST['certificate']; 
    $name = $_POST['name'];
    $description = $_POST['description'];
    $type = $_POST['type'];
    $price = $_POST['price'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $max_students = ($type === 'online') ? $_POST['max_students'] : null;
    $data = date('Y-m-d');
    $trangthai = '0';
    $trangthaipheduyet = '0';
    // if($role === 'teacher'){
    //     $trangthai = '1';
    // }
    if ($role === 'admin') {
        $teacher_id = $_POST['teacher_id'];
        $trangthai = '1';
        $trangthaipheduyet = '1';

    }
    if ($_POST['type'] === 'offline') {
        $trangthai = '1';
    }

    if (strtotime($start_date) >= strtotime($end_date)) {
        $error = "⚠️ Ngày bắt đầu phải trước ngày kết thúc!";
    } else {
        $sql = "INSERT INTO courses (name, description, course_type, price,status,approval_status, certificate, max_students, teacher_id,created_at) 
                VALUES ('$name', '$description', '$type', '$price',' $trangthai','$trangthaipheduyet', '$certificate', '$max_students', '$teacher_id','$data')";
        mysqli_query($ketnoi, $sql);
        $course_id = mysqli_insert_id($ketnoi);

        if ($type === 'online' && isset($_POST['days_of_week'])) {
            foreach ($_POST['days_of_week'] as $index => $day) {
                $start_time = $_POST['start_times'][$index];
                $end_time = $_POST['end_times'][$index];

                if (strtotime($start_time) >= strtotime($end_time)) {
                    $error = "Giờ bắt đầu phải trước giờ kết thúc!";
                    break;
                }

                $insert_sql = "INSERT INTO course_schedules (course_id, teacher_id, start_date, end_date, days_of_week, start_time, end_time) 
                               VALUES ('$course_id', '$teacher_id', '$start_date', '$end_date', '$day', '$start_time', '$end_time')";
                mysqli_query($ketnoi, $insert_sql);
            }
        }

        if (!$error) {
            echo "<p style='color:green;'>Khóa học đã được tạo thành công!</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tạo Khóa Học</title>
    <style>
        .error { color: red; font-size: 14px; }


h2 {
    text-align: center;
    color: #333;
}

form {
    background: white;
    padding: 20px;
    max-width: 500px;
    margin: auto;
    border-radius: 8px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
}

label {
    font-weight: bold;
    display: block;
    margin-top: 10px;
}

input, select, textarea {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 14px;
}

textarea {
    resize: vertical;
    min-height: 80px;
}

button {
    display: block;
    width: 100%;
    background: #e53835;
    color: white;
    border: none;
    padding: 10px;
    font-size: 16px;
    cursor: pointer;
    margin-top: 15px;
    border-radius: 4px;
}

button:hover {
    background: #6c6b6b;
}

.error {
    color: red;
    font-size: 14px;
    margin-top: 5px;
}

#schedule_section {
    margin-top: 15px;
    padding: 10px;
    background: #e9ecef;
    border-radius: 5px;
}

#schedule_container div {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 8px;
}

#schedule_container button {
    background: red;
    padding: 5px;
    font-size: 12px;
}

#schedule_container button:hover {
    background: darkred;
}

    </style>
    <script>
        function toggleSchedule() {
            let type = document.getElementById("course_type").value;
            document.getElementById("schedule_section").style.display = (type === "online") ? "block" : "none";
        }

        function validateForm(event) {
            let valid = true;

            let startDate = new Date(document.querySelector('[name="start_date"]').value);
            let endDate = new Date(document.querySelector('[name="end_date"]').value);
            let startDateError = document.getElementById("startDateError");
            let endDateError = document.getElementById("endDateError");

            startDateError.textContent = "";
            endDateError.textContent = "";

            if (startDate >= endDate) {
                startDateError.textContent = "⚠️ Ngày bắt đầu phải trước ngày kết thúc!";
                valid = false;
            }

            let type = document.getElementById("course_type").value;
            if (type === "online") {
                let startTimes = document.querySelectorAll('[name="start_times[]"]');
                let endTimes = document.querySelectorAll('[name="end_times[]"]');
                let timeErrors = document.querySelectorAll(".timeError");

                timeErrors.forEach(error => error.textContent = "");

                for (let i = 0; i < startTimes.length; i++) {
                    let startTime = startTimes[i].value;
                    let endTime = endTimes[i].value;

                    if (startTime >= endTime) {
                        timeErrors[i].textContent = "⚠️ Giờ bắt đầu phải trước giờ kết thúc!";
                        valid = false;
                    }
                }
            }

            if (!valid) {
                event.preventDefault();
            }
        }

        function addScheduleRow() {
            let container = document.getElementById("schedule_container");
            let row = document.createElement("div");
            row.innerHTML = `
                <select name="days_of_week[]">
                    <option value="2">Thứ 2</option>
                    <option value="3">Thứ 3</option>
                    <option value="4">Thứ 4</option>
                    <option value="5">Thứ 5</option>
                    <option value="6">Thứ 6</option>
                    <option value="7">Thứ 7</option>
                    <option value="CN">Chủ Nhật</option>
                </select>
                <input type="time" name="start_times[]" required> - 
                <input type="time" name="end_times[]" required>
                <span class="error timeError"></span>
                <button type="button" onclick="this.parentElement.remove()">Xóa</button>
            `;
            container.appendChild(row);
        }
    </script>
</head>
<body>
    <h2>Tạo Khóa Học</h2>
    <form method="POST" onsubmit="validateForm(event)">
        <label>Tên khóa học:</label>
        <input type="text" name="name" required><br>

        <label>Mô tả:</label>
        <textarea name="description" required></textarea><br>

        <label>Loại khóa học:</label>
        <select name="type" id="course_type" onchange="toggleSchedule()">
            <option value="online">Online</option>
            <option value="offline">Offline</option>
        </select><br>

        <label>Giá (VNĐ):</label>
        <input type="number" name="price" required><br>

        <?php if ($role === 'admin') { ?>
            <label>Giáo viên:</label>
            <select name="teacher_id">
                <?php while ($row = mysqli_fetch_assoc($teachers)) { ?>
                    <option value="<?= $row['id'] ?>"><?= $row['name'] ?></option>
                <?php } ?>
            </select><br>
        <?php } else { ?>
            <input type="hidden" name="teacher_id" value="<?= $teacher_id ?>">
        <?php } ?>
        <label>Số lượng tối đa (Chỉ áp dụng cho Online):</label>
        <input type="number" name="max_students"><br>
        <label>Chứng chỉ:</label>
        <select name="certificate" required>
            <option value="TOEIC">TOEIC</option>
            <option value="TOEFL">TOEFL</option>
            <option value="IELTS">IELTS</option>
            <option value="Cambridge">Cambridge</option>
            <option value="PTE">PTE</option>
            <option value="SAT">SAT</option>
        </select><br>
        <label>Ngày bắt đầu:</label>
        <input type="date" name="start_date" required>
        <span class="error" id="startDateError"></span><br>

        <label>Ngày kết thúc:</label>
        <input type="date" name="end_date" required>
        <span class="error" id="endDateError"></span><br>

        <div id="schedule_section" style="display: none;">
            <h3>Đăng ký lịch học</h3>
            <div id="schedule_container"></div>
            <button type="button" onclick="addScheduleRow()">Thêm lịch học</button>
        </div>

        <button type="submit">Tạo khóa học</button>
    </form>
</body>
</html>
