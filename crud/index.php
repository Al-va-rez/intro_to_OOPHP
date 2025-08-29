<?php require_once 'crud.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>

    <!-- FORMS -->
    <div class="flex justify-evenly gap-8 bg-gray-100 w-full h-fit mx-auto py-20">
    
        <!-- STUDENT -->
        <form method="post" class="space-y-10 bg-white p-6 rounded shadow-md w-1/3">

            <!-- HEADER -->
            <h2 class="text-3xl font-bold text-center">
                <?= $editStudent ? "Edit Student" : "Add Student" ?>
            </h2>
            <!-- /HEADER -->


            <!-- INPUTS -->
            <input type="hidden" name="student_id_hidden" value="<?= $editStudent['id'] ?? '' ?>">
            <div class="space-y-4">

                <!-- STUDENT ID -->
                <div>
                    <label class="block">ID Number:</label>
                    <input type="text" name="idNum" class="border px-3 py-2 w-full" 
                           value="<?= $editStudent['student_id'] ?? '' ?>" required>
                </div>

                <!-- NAME -->
                <div>
                    <label class="block">Name:</label>
                    <input type="text" name="studentName" class="border px-3 py-2 w-full" 
                           value="<?= $editStudent['name'] ?? '' ?>" required>
                </div>

                <!-- EMAIL -->
                <div>
                    <label class="block">Email:</label>
                    <input type="email" name="studentEmail" class="border px-3 py-2 w-full" 
                           value="<?= $editStudent['email'] ?? '' ?>" required>
                </div>
            </div>
            <!-- /INPUTS -->

            
            <!-- SUBMIT BUTTON -->
            <div class="text-center">
                <button type="submit" name="add_student" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-700">
                    <?= $editStudent ? "Edit Student Record" : "Add Student" ?>
                </button>
            </div>

        </form>
        <!-- /STUDENT -->


        <!-- ATTENDANCE -->
        <form method="post" class="space-y-10 bg-white p-6 rounded shadow-md w-1/3">

            <!-- HEADER -->
            <h2 class="text-3xl font-bold text-center">
                <?= $editAttendance ? "Edit Attendance" : "Record Attendance" ?>
            </h2>
            <!-- /HEADER -->


            <!-- INPUTS -->
            <input type="hidden" name="attendance_id_hidden" value="<?= $editAttendance['id'] ?? '' ?>">
            <div class="space-y-4">
                
                <!-- STUDENT -->
                <div>
                    <label class="block">Student:</label>
                    <select name="student_id" class="border px-3 py-2 w-full" required 
                            onchange="document.getElementById('att_name').value=this.options[this.selectedIndex].dataset.name">
                        <option value="">-- Select Student --</option>
                        <?php foreach ($students as $s): ?>
                            <option value="<?= $s['student_id'] ?>" 
                                data-name="<?= $s['name'] ?>"
                                <?= ($editAttendance && $editAttendance['student_id'] == $s['student_id']) ? "selected" : "" ?>>
                                <?= $s['student_id'] ?> - <?= $s['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <input type="hidden" name="studentName" id="att_name" value="<?= $editAttendance['name'] ?? '' ?>">


                <!-- DATE -->
                <div>
                    <label class="block">Date:</label>
                    <input type="date" name="date" class="border px-3 py-2 w-full" 
                           value="<?= $editAttendance['date'] ?? '' ?>" required>
                </div>


                <!-- STATUS -->
                <div>
                    <label class="block">Status:</label>
                    <select name="status" class="border px-3 py-2 w-full" required>
                        <option value="Present" <?= ($editAttendance && $editAttendance['status']=="Present") ? "selected" : "" ?>>Present</option>
                        <option value="Absent" <?= ($editAttendance && $editAttendance['status']=="Absent") ? "selected" : "" ?>>Absent</option>
                    </select>
                </div>
            </div>
            <!-- /INPUTS -->


            <!-- SUBMIT BUTTON -->
            <div class="text-center">
                <button type="submit" name="add_attendance" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-700">
                    <?= $editAttendance ? "Edit Attendance Record" : "Save Attendance" ?>
                </button>
            </div>

        </form>
        <!-- ATTENDANCE -->

    </div>
    <!-- /FORMS -->


    <!-- TABLES -->
    <div class="flex justify-evenly gap-8 max-w-7xl mx-auto my-10">
        
        <!-- STUDENT LIST -->
        <div class="w-1/2">
            <h2 class="text-2xl font-bold mb-4">Student Records</h2>
            <table class="w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border p-2">#</th>
                        <th class="border p-2">Student ID</th>
                        <th class="border p-2">Name</th>
                        <th class="border p-2">Email</th>
                        <th class="border p-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $index => $record): ?>
                        <tr class="text-center">
                            <td class="border p-2"><?= $index+1 ?></td>
                            <td class="border p-2"><?= $record['student_id'] ?></td>
                            <td class="border p-2"><?= $record['name'] ?></td>
                            <td class="border p-2"><?= $record['email'] ?></td>
                            <td class="border p-2 space-x-2">
                                <a href="?edit_student=<?= $record['id'] ?>" 
                                   class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-700">Edit</a>
                                <a href="?delete_student=<?= $record['id'] ?>" 
                                   class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-700"
                                   onclick="return confirm('Delete this student?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <!-- /STUDENT LIST -->


        <!-- ATTENDANCE LIST -->
        <div class="w-1/2">
            <h2 class="text-2xl font-bold mb-4">Attendance Records</h2>
            <table class="w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border p-2">#</th>
                        <th class="border p-2">Student ID</th>
                        <th class="border p-2">Name</th>
                        <th class="border p-2">Date</th>
                        <th class="border p-2">Status</th>
                        <th class="border p-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($attendance as $index => $record): ?>
                        <tr class="text-center">
                            <td class="border p-2"><?= $index+1 ?></td>
                            <td class="border p-2"><?= $record['student_id'] ?></td>
                            <td class="border p-2"><?= $record['name'] ?></td>
                            <td class="border p-2"><?= $record['date'] ?></td>
                            <td class="border p-2"><?= $record['status'] ?></td>
                            <td class="border p-2 space-x-2">  <!-- actions -->
                                <a href="?edit_attendance=<?= $record['id'] ?>" 
                                   class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-700">Edit</a>
                                <a href="?delete_attendance=<?= $record['id'] ?>" 
                                   class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-700"
                                   onclick="return confirm('Delete this record?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <!-- /ATTENDANCE LIST -->

    </div>
    <!-- /TABLES -->

</body>
</html>
