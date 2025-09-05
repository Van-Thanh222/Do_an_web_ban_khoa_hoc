<?php
$user_id = $_SESSION['id'];

$ketnoi = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc') or die('Lỗi kết nối !!!');
$sql = "SELECT role FROM users WHERE id = '$user_id'";
$ketqua = mysqli_query($ketnoi, $sql);
$row = mysqli_fetch_assoc($ketqua);
$role = $row['role'];

if ($role === 'admin') {
    $teachers = mysqli_query($ketnoi, "SELECT id, name FROM users WHERE role = 'teacher'");
} else {
    $teacher_id = $user_id;
}

if (isset($_POST['delete_course'])) {
    $course_id = $_POST['course_id'];
    $course_query = mysqli_query($ketnoi, "SELECT course_type FROM courses WHERE id = '$course_id'");
    $course = mysqli_fetch_assoc($course_query);
    
    if ($course) {
        mysqli_query($ketnoi, "DELETE FROM course_schedules WHERE course_id = '$course_id'");
        mysqli_query($ketnoi, "DELETE FROM course_registrations WHERE course_id = '$course_id'");
        mysqli_query($ketnoi, "DELETE FROM courses WHERE id = '$course_id'");
        echo "✅ Khóa học đã được xóa!";
    } else {
        echo "⚠️ Không tìm thấy khóa học với ID: $course_id";
    }
    $course_id = null;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_course'])) {
    $course_id = $_POST['course_id'] ?? null;
    $certificate = $_POST['certificate'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $type = $_POST['type'];
    $price = $_POST['price'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $max_students = ($type === 'online') ? $_POST['max_students'] : null;

    if ($start_date >= $end_date) {
        die("⚠️ Ngày bắt đầu phải trước ngày kết thúc!");
    }

    if ($role === 'admin') {
        $teacher_id = $_POST['teacher_id'];
    }

    if ($course_id) {

        mysqli_query($ketnoi, "UPDATE courses SET name='$name', description='$description', course_type='$type', price='$price', certificate='$certificate', max_students='$max_students' WHERE id='$course_id'");

   
        mysqli_query($ketnoi, "DELETE FROM course_schedules WHERE course_id = '$course_id'");


        if ($type === 'online' && isset($_POST['schedule_days']) && isset($_POST['start_times']) && isset($_POST['end_times'])) {
            foreach ($_POST['schedule_days'] as $index => $day) {
                $start_time = $_POST['start_times'][$index];
                $end_time = $_POST['end_times'][$index];
                mysqli_query($ketnoi, "INSERT INTO course_schedules (course_id, teacher_id, days_of_week, start_time, end_time) VALUES ('$course_id', '$teacher_id', '$day', '$start_time', '$end_time')");
            }
        }
    } else {

        mysqli_query($ketnoi, "INSERT INTO courses (name, description, course_type, price, certificate, max_students, teacher_id) VALUES ('$name', '$description', '$type', '$price', '$certificate', '$max_students', '$teacher_id')");
        $course_id = mysqli_insert_id($ketnoi);

        if ($type === 'online' && isset($_POST['schedule_days']) && isset($_POST['start_times']) && isset($_POST['end_times'])) {
            foreach ($_POST['schedule_days'] as $index => $day) {
                $start_time = $_POST['start_times'][$index];
                $end_time = $_POST['end_times'][$index];
                mysqli_query($ketnoi, "INSERT INTO course_schedules (course_id, teacher_id, days_of_week, start_time, end_time) VALUES ('$course_id', '$teacher_id', '$day', '$start_time', '$end_time')");
            }
        }
    }
    echo "🎉 Khóa học đã được lưu thành công!";
}
if(isset($_POST['duyet'])){
    $course_id = $_POST['duyet'];
    $sql = "UPDATE courses SET approval_status = '1' WHERE id = '$course_id'";
    mysqli_query($ketnoi, $sql);
    echo "Duyệt thành công";
}
if (isset($_POST['update_status'])) {
    $course_id = $_POST['course_id'];
    $status = $_POST['status'];

    $sql = "UPDATE courses SET status = '$status' WHERE id = '$course_id'";
    if (mysqli_query($ketnoi, $sql)) {
        echo "<script>alert('✅ Cập nhật trạng thái thành công!');</script>";
    } else {
        echo "<script>alert('⚠️ Lỗi khi cập nhật trạng thái!');</script>";
    }
}

$courses = ($role === 'admin') ? 
    mysqli_query($ketnoi, "SELECT c.*, u.name as teacher_name, (SELECT COUNT(*) FROM course_registrations cr WHERE cr.course_id = c.id) as student_count FROM courses c JOIN users u ON c.teacher_id = u.id") : 
    mysqli_query($ketnoi, "SELECT c.*, u.name as teacher_name, (SELECT COUNT(*) FROM course_registrations cr WHERE cr.course_id = c.id) as student_count FROM courses c JOIN users u ON c.teacher_id = u.id WHERE c.teacher_id = '$teacher_id'");

$schedules = mysqli_query($ketnoi, "SELECT * FROM course_schedules");
$schedule_list = [];
while ($row = mysqli_fetch_assoc($schedules)) {
    $schedule_list[$row['course_id']][] = $row;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý khóa học</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        .schedule-container {
            margin-top: 10px;
        }
        .schedule-item {
            margin-bottom: 10px;
        }

h1, h2, h3 {
    color: #333;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

table, th, td {
    border: 1px solid #ddd;
}

th, td {
    padding: 12px;
    text-align: left;
}

th {
    background-color: #e53835;
    color: white;
}

tr:nth-child(even) {
    background-color: #f9f9f9;
}

tr:hover {
    background-color: #f1f1f1;
}

button {
    background-color: #e53835;
    color: white;
    border: none;
    padding: 8px 12px;
    cursor: pointer;
    border-radius: 4px;
    margin-right: 5px;
}

button:hover {
    background-color: #6c6b6b;
}

form {
    margin-top: 10px;
}

.schedule-container {
    margin-top: 10px;
    background: #fff;
    padding: 15px;
    border-radius: 5px;
    box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
}

.schedule-item {
    margin-bottom: 10px;
}

input, select, textarea {
    width: calc(100% - 24px);
    padding: 8px;
    margin: 5px 0;
    border: 1px solid #ddd;
    border-radius: 4px;
}

label {
    font-weight: bold;
    display: block;
    margin-top: 10px;
}

#formContainer {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
}

    </style>
    <script>
        function editCourse(course, schedules) {
            document.getElementById("formContainer").style.display = "block";
            document.getElementById("course_id").value = course.id;
            document.getElementById("name").value = course.name;
            document.getElementById("description").value = course.description;
            document.getElementById("type").value = course.course_type;
            document.getElementById("price").value = course.price;
            document.getElementById("certificate").value = course.certificate;
            document.getElementById("start_date").value = course.start_date;
            document.getElementById("end_date").value = course.end_date;
            document.getElementById("max_students").value = course.max_students || '';
            if (document.getElementById("teacher_id")) {
                document.getElementById("teacher_id").value = course.teacher_id;
            }

            if (course.course_type === 'online') {
                let scheduleContainer = document.getElementById("scheduleContainer");
                scheduleContainer.innerHTML = '';
                schedules.forEach(schedule => {
                    let scheduleItem = document.createElement("div");
                    scheduleItem.className = "schedule-item";
                    scheduleItem.innerHTML = `
                        <label>Ngày trong tuần:</label>
                        <select name="schedule_days[]">
                            <option value="Monday" ${schedule.days_of_week === 'Monday' ? 'selected' : ''}>Thứ 2</option>
                            <option value="Tuesday" ${schedule.days_of_week === 'Tuesday' ? 'selected' : ''}>Thứ 3</option>
                            <option value="Wednesday" ${schedule.days_of_week === 'Wednesday' ? 'selected' : ''}>Thứ 4</option>
                            <option value="Thursday" ${schedule.days_of_week === 'Thursday' ? 'selected' : ''}>Thứ 5</option>
                            <option value="Friday" ${schedule.days_of_week === 'Friday' ? 'selected' : ''}>Thứ 6</option>
                            <option value="Saturday" ${schedule.days_of_week === 'Saturday' ? 'selected' : ''}>Thứ 7</option>
                            <option value="Sunday" ${schedule.days_of_week === 'Sunday' ? 'selected' : ''}>Chủ nhật</option>
                        </select>
                        <label>Giờ bắt đầu:</label>
                        <input type="time" name="start_times[]" value="${schedule.start_time}">
                        <label>Giờ kết thúc:</label>
                        <input type="time" name="end_times[]" value="${schedule.end_time}">
                    `;
                    scheduleContainer.appendChild(scheduleItem);
                });
            }
        }

        function addSchedule() {
            let scheduleContainer = document.getElementById("scheduleContainer");
            let scheduleItem = document.createElement("div");
            scheduleItem.className = "schedule-item";
            scheduleItem.innerHTML = `
                <label>Ngày trong tuần:</label>
                <select name="schedule_days[]">
                    <option value="Monday">Thứ 2</option>
                    <option value="Tuesday">Thứ 3</option>
                    <option value="Wednesday">Thứ 4</option>
                    <option value="Thursday">Thứ 5</option>
                    <option value="Friday">Thứ 6</option>
                    <option value="Saturday">Thứ 7</option>
                    <option value="Sunday">Chủ nhật</option>
                </select>
                <label>Giờ bắt đầu:</label>
                <input type="time" name="start_times[]">
                <label>Giờ kết thúc:</label>
                <input type="time" name="end_times[]">
            `;
            scheduleContainer.appendChild(scheduleItem);
        }
    </script>
</head>
<body>
    <div id="formContainer" style="display:none;">
        <h3>Chỉnh sửa khóa học</h3>
        <form method="POST">
            <input type="hidden" name="course_id" id="course_id">
            <label>Tên khóa học:</label>
            <input type="text" name="name" id="name" required><br>
            <label>Mô tả:</label>
            <textarea name="description" id="description" required></textarea><br>
            <label>Loại:</label>
            <select name="type" id="type" onchange="toggleScheduleFields()">
                <option value="online">Online</option>
                <option value="offline">Offline</option>
            </select><br>
            <label>Giá:</label>
            <input type="number" name="price" id="price" required><br>
            <label>Chứng chỉ:</label>
            <select name="certificate" id="certificate">
            <option value="TOEIC">TOEIC</option>
            <option value="TOEFL">TOEFL</option>
            <option value="IELTS">IELTS</option>
            <option value="Cambridge">Cambridge</option>
            <option value="PTE">PTE</option>
            <option value="SAT">SAT</option></select><br>
            <label>Ngày bắt đầu:</label>
            <input type="date" name="start_date" id="start_date" required><br>
            <label>Ngày kết thúc:</label>
            <input type="date" name="end_date" id="end_date" required><br>
            <label>Số lượng sinh viên tối đa (nếu online):</label>
            <input type="number" name="max_students" id="max_students"><br>
            <?php if ($role === 'admin') { ?>
                <label>Giáo viên:</label>
                <select name="teacher_id" id="teacher_id">
                    <?php while ($teacher = mysqli_fetch_assoc($teachers)) { ?>
                        <option value="<?= $teacher['id'] ?>"><?= $teacher['name'] ?></option>
                    <?php } ?>
                </select><br>
            <?php } ?>
            <div id="scheduleContainer" class="schedule-container"></div>
            <button type="button" onclick="addSchedule()">Thêm lịch học</button><br>
            <button type="submit" name="save_course">Lưu</button>
        </form>
    </div>

    <h2>Danh sách khóa học</h2>
    <table>
        <thead>
            <tr>
                <th>Tên khóa học</th>
                <th>Giáo viên</th>
                <th>Loại</th>
                <th>Giá</th>
                <th>Số học viên</th>
                <th>Trạng thái phê duyệt</th>
                <th>Trang thái khóa học</th>
                <th>Hành động</th>
                
            </tr>
        </thead>
        <tbody>
            <?php while ($course = mysqli_fetch_assoc($courses)) { ?>
                <tr>
                    <td><?= $course['name'] ?></td>
                    <td><?= $course['teacher_name'] ?></td>
                    <td><?= $course['course_type'] ?></td>
                    <td><?= $course['price'] ?></td>
                    <td><?= $course['student_count'] ?></td>
                    <td><?php if($course['approval_status']==0){
                        echo"Chưa Duyệt";
                    }else{  
                        echo"Đã Duyệt";
                    } ?></td>
                    <td><form method="POST">
    <input type="hidden" name="course_id" value="<?= $course['id'] ?>">
    <select name="status">
        <option value="0" <?= $course['status'] == 0 ? 'selected' : '' ?>>Đang diễn ra</option>
        <option value="1" <?= $course['status'] == 1 ? 'selected' : '' ?>>Đã kết thúc</option>
    </select>
    <button type="submit" name="update_status">Cập nhật</button>
</form>
</td>
                    <td>
                        
                        <button onclick="editCourse(<?= htmlspecialchars(json_encode($course)) ?>, <?= htmlspecialchars(json_encode($schedule_list[$course['id'] ?? []])) ?>)">Sửa</button>
                        <form method="POST" style="display:inline;">
                            <?php 
                            $user_id = $_SESSION['id'];

                            $ketnoi = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc') or die('Lỗi kết nối !!!');
                            $sql = "SELECT role FROM users WHERE id = '$user_id'";
                            $ketqua = mysqli_query($ketnoi, $sql);
                            $row = mysqli_fetch_assoc($ketqua);
                            if($row['role']=='admin'){?><button type="submit" name="duyet" value="<?= $course['id'] ?>" >Duyệt</button><?php }?>
                            <input type="hidden" name="course_id" value="<?= $course['id'] ?>">
                            <button type="submit" name="delete_course">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>