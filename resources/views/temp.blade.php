
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile Form</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Kanit', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            padding: 40px 15px;
        }

        .container {
            max-width: 750px;
        }

        .form-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        .form-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .form-header h1 {
            color: #6545c5;
            font-weight: 600;
            font-size: 32px;
        }

        .form-header p {
            color: #888;
            font-weight: 300;
        }

        .section-title {
            color: #6545c5;
            font-size: 19px;
            font-weight: 500;
            margin-bottom: 20px;
            border-bottom: 2px solid #eee9ff;
            padding-bottom: 10px;
        }

        .form-label {
            color: #444;
            font-weight: 400;
        }

        .form-control, .form-select {
            border-radius: 10px;
            padding: 11px 14px;
            border: 1px solid #ddd;
        }

        .form-control:focus, .form-select:focus {
            border-color: #764ba2;
            box-shadow: 0 0 0 0.2rem rgba(118, 75, 162, 0.15);
        }

        .form-field {
            margin-bottom: 10px;
        }

        .form-field label {
            margin-left: 5px;
            color: #555;
        }

        .btn {
            padding: 10px 30px;
            border-radius: 10px;
            font-weight: 500;
        }

        .btn-reset {
            background-color: #eee;
            color: #555;
            border: none;
        }

        .btn-reset:hover {
            background-color: #ddd;
        }

        .btn-submit {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
        }

        .btn-submit:hover {
            background: #593a9c;
            color: white;
        }

        @media (max-width: 576px) {
            .form-card {
                padding: 25px 20px;
            }

            .form-header h1 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="form-card">

            <!-- Header -->
            <div class="form-header">
                <h1>My Profile</h1>
                <p>แบบฟอร์มแนะนำตัวเอง</p>
            </div>

            <form action="#" method="get" enctype="multipart/form-data">

                <h5 class="section-title">ข้อมูลส่วนตัว</h5>

                <div class="row">

                    <!-- ชื่อ -->
                    <div class="col-md-6 mb-4">
                        <label for="fname" class="form-label">ชื่อ</label>
                        <input type="text" class="form-control"
                            id="fname" name="fname"
                            placeholder="กรอกชื่อ" required>
                    </div>

                    <!-- นามสกุล -->
                    <div class="col-md-6 mb-4">
                        <label for="lname" class="form-label">นามสกุล</label>
                        <input type="text" class="form-control"
                            id="lname" name="lname"
                            placeholder="กรอกนามสกุล" required>
                    </div>

                    <!-- วันเกิด -->
                    <div class="col-md-6 mb-4">
                        <label for="dob" class="form-label">วัน/เดือน/ปีเกิด</label>
                        <input type="date" class="form-control"
                            id="dob" name="dob" required>
                    </div>

                    <!-- อายุ -->
                    <div class="col-md-6 mb-4">
                        <label for="age" class="form-label">อายุ</label>
                        <input type="number" class="form-control"
                            id="age" name="age"
                            placeholder="กรอกอายุ" min="1" required>
                    </div>

                    <!-- เพศ -->
                    <div class="col-12 mb-4">
                        <label class="form-label">เพศ</label>

                        <div class="form-field">
                            <input type="radio" id="male"
                                name="gender" value="ชาย" required>
                            <label for="male">ชาย</label>
                        </div>

                        <div class="form-field">
                            <input type="radio" id="female"
                                name="gender" value="หญิง">
                            <label for="female">หญิง</label>
                        </div>
                    </div>

                    <h5 class="section-title mt-2">ข้อมูลเพิ่มเติม</h5>

                    <!-- รูป -->
                    <div class="col-12 mb-4">
                        <label for="picture" class="form-label">รูปภาพ</label>
                        <input type="file" class="form-control"
                            id="picture" name="picture"
                            accept="image/*">
                    </div>

                    <!-- ที่อยู่ -->
                    <div class="col-12 mb-4">
                        <label for="address" class="form-label">ที่อยู่</label>
                        <textarea class="form-control"
                            id="address" name="address"
                            rows="3" placeholder="กรอกที่อยู่"></textarea>
                    </div>

                    <!-- มหาวิทยาลัย -->
                    <div class="col-12 mb-4">
                        <label for="university" class="form-label">มหาวิทยาลัย</label>
                        <input type="text" class="form-control"
                            id="university" name="university"
                            placeholder="กรอกชื่อมหาวิทยาลัย">
                    </div>

                    <!-- คณะ -->
                    <div class="col-12 mb-4">
                        <label for="faculty" class="form-label">คณะ</label>
                        <input type="text" class="form-control"
                            id="faculty" name="faculty"
                            placeholder="กรอกชื่อคณะ">
                    </div>

                    <!-- เกมที่ชอบ -->
                    <div class="col-12 mb-4">
                        <label for="game" class="form-label">เกมที่ชอบ</label>
                        <input type="text" class="form-control"
                            id="game" name="game"
                            placeholder="เช่น Valorant, Minecraft, Roblox">
                    </div>

                    <!-- ยินยอม -->
                    <div class="col-12 mb-4">
                        <div class="form-field">
                            <input type="checkbox" id="consent"
                                name="consent" value="yes" required>
                            <label for="consent">
                                ยินยอมให้เก็บข้อมูล
                            </label>
                        </div>
                    </div>

                    <hr class="my-3">

                    <!-- Buttons -->
                    <div class="col-12">
                        <div class="d-flex justify-content-between">

                            <button type="reset" class="btn btn-reset">
                                Reset
                            </button>

                            <button type="submit" class="btn btn-submit">
                                Submit
                            </button>

                        </div>
                    </div>

                </div>
            </form>

        </div>
    </div>

</body>
</html>
