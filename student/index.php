<?php
$studentName = '';
$gradeMath = '';
$gradeScience = '';
$gradeEnglish = '';
$gradeHistory = '';
$gradeArt = '';
$errorMessage = '';
$result = '';


if ($_POST) {

    $studentName = trim($_POST['studentName'] ?? '');
    $gradeMath = trim($_POST['gradeMath'] ?? '');
    $gradeScience = trim($_POST['gradeScience'] ?? '');
    $gradeEnglish = trim($_POST['gradeEnglish'] ?? '');
    $gradeHistory = trim($_POST['gradeHistory'] ?? '');
    $gradeArt = trim($_POST['gradeArt'] ?? '');
    

    $grades = [$gradeMath, $gradeScience, $gradeEnglish, $gradeHistory, $gradeArt];
    $gradeNames = ['Math', 'Science', 'English', 'History', 'Art'];
    $valid = true;
    

    if (empty($studentName)) {
        $errorMessage = "Error: Student name is required.";
        $valid = false;
    }
    

    if ($valid) {
        foreach ($grades as $index => $grade) {
            if (empty($grade) || !is_numeric($grade) || $grade < 65 || $grade > 100) {
                $errorMessage = "Error: All fields required, grades must be numbers between 65-100.";
                $valid = false;
                break;
            }
        }
    }
    

    if ($valid) {

        $totalGrade = array_sum($grades);
        $average = $totalGrade / 5;
        

        if ($average >= 97.5) {
            $grade = 1;
        } elseif ($average >= 94.5) {
            $grade = 1.25;
        } elseif ($average >= 91.5) {
            $grade = 1.5;
        } elseif ($average >= 88.5) {
            $grade = 1.75;
        } elseif ($average >= 85.5) {
            $grade = 2;
        } elseif ($average >= 82.5) {
            $grade = 2.25;
        } elseif ($average >= 79.5) {
            $grade = 2.5;
        } elseif ($average >= 75.5) {
            $grade = 2.75;
        } elseif ($average >= 74.5) {
            $grade = 3;
        } elseif ($average >= 65) {
            $grade = 5;
        } else {
            $grade = "Invalid";
        }
        

        if ($grade == "Invalid") {
            $status = "Invalid";
        } elseif ($grade == 5) {
            $status = "Failed";
        } elseif ($grade <= 3) {
            $status = "Pass";
        }
        

        $result = "
        <div class='result-container'>
            <h2>Grade Report</h2>
            <p><strong>Student Name:</strong> " . htmlspecialchars($studentName) . "</p>
            <p><strong>Math Grade:</strong> " . $gradeMath . "</p>
            <p><strong>Science Grade:</strong> " . $gradeScience . "</p>
            <p><strong>English Grade:</strong> " . $gradeEnglish . "</p>
            <p><strong>History Grade:</strong> " . $gradeHistory . "</p>
            <p><strong>Art Grade:</strong> " . $gradeArt . "</p>
            <p><strong>Average:</strong> " . number_format($average, 2) . "</p>
            <p><strong>Grade:</strong> " . $grade . "</p>
            <p><strong>Status:</strong> <span class='" . strtolower($status) . "'>" . $status . "</span></p>
        </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grade Calculator</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 550px;
            width: 100%;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        h1 {
            color: #667eea;
            text-align: center;
            margin-bottom: 35px;
            font-size: 28px;
            font-weight: 700;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }
        
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
        }
        
        input[type="text"]:focus, input[type="number"]:focus {
            border-color: #667eea;
            outline: none;
            background-color: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .submit-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 16px 30px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            width: 100%;
            margin-top: 25px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .submit-btn:active {
            transform: translateY(0);
        }
        
        .error {
            color: #d32f2f;
            background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            border-left: 4px solid #d32f2f;
            font-weight: 500;
            animation: shake 0.5s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }
        
        .result-container {
            background: white;
            padding: 0;
            border-radius: 16px;
            margin-top: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .result-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }

        .result-header h2 {
            font-size: 22px;
            margin: 0;
        }

        .student-info {
            padding: 20px;
            text-align: center;
            background: #f8f9fa;
        }

        .student-info h3 {
            color: #333;
            font-size: 24px;
            margin: 0;
        }

        .grades-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            padding: 30px;
        }

        .grade-item {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: transform 0.2s ease;
        }

        .grade-item:hover {
            transform: scale(1.05);
            background: #e9ecef;
        }

        .subject {
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }

        .score {
            font-weight: 700;
            color: #667eea;
            font-size: 18px;
        }

        .summary {
            background: #f8f9fa;
            padding: 30px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .summary-item {
            text-align: center;
            padding: 20px;
            background: white;
            border-radius: 10px;
        }

        .summary-item.full-width {
            grid-column: 1 / -1;
            padding: 0;
            background: transparent;
        }

        .label {
            display: block;
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .value {
            display: block;
            font-size: 24px;
            font-weight: 700;
            color: #333;
        }

        .grade-value {
            color: #667eea;
        }

        .status-text {
            font-size: 28px;
            font-weight: 700;
        }
        
        .pass {
            color: #11998e;
        }
        
        .failed {
            color: #eb3349;
        }
        
        .invalid {
            color: #f09819;
        }
        
        .reset-btn {
            display: block;
            background: #667eea;
            color: white;
            padding: 14px 20px;
            border: none;
            border-radius: 0;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            transition: background 0.3s ease;
        }
        
        .reset-btn:hover {
            background: #5568d3;
        }

        @media (max-width: 600px) {
            .container {
                padding: 30px 20px;
            }

            .grades-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Student Grade Calculator</h1>
        
        <?php
        if (!empty($errorMessage)) {
            echo "<div class='error'>" . $errorMessage . "</div>";
        }
        
        if (!empty($result)) {
            echo $result;
        }
        ?>
        
        <?php if (empty($result)): ?>
        <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
            <div class="form-group">
                <label for="studentName">Student Name:</label>
                <input type="text" id="studentName" name="studentName" 
                       value="<?php echo htmlspecialchars($studentName); ?>" 
                       placeholder="Enter student name" required>
            </div>
            
            <div class="form-group">
                <label for="gradeMath">Math Grade (65-100):</label>
                <input type="number" id="gradeMath" name="gradeMath" 
                       value="<?php echo htmlspecialchars($gradeMath); ?>" 
                       min="65" max="100" placeholder="Enter math grade" required>
            </div>
            
            <div class="form-group">
                <label for="gradeScience">Science Grade (65-100):</label>
                <input type="number" id="gradeScience" name="gradeScience" 
                       value="<?php echo htmlspecialchars($gradeScience); ?>" 
                       min="65" max="100" placeholder="Enter science grade" required>
            </div>
            
            <div class="form-group">
                <label for="gradeEnglish">English Grade (65-100):</label>
                <input type="number" id="gradeEnglish" name="gradeEnglish" 
                       value="<?php echo htmlspecialchars($gradeEnglish); ?>" 
                       min="65" max="100" placeholder="Enter english grade" required>
            </div>
            
            <div class="form-group">
                <label for="gradeHistory">History Grade (65-100):</label>
                <input type="number" id="gradeHistory" name="gradeHistory" 
                       value="<?php echo htmlspecialchars($gradeHistory); ?>" 
                       min="65" max="100" placeholder="Enter history grade" required>
            </div>
            
            <div class="form-group">
                <label for="gradeArt">Art Grade (65-100):</label>
                <input type="number" id="gradeArt" name="gradeArt" 
                       value="<?php echo htmlspecialchars($gradeArt); ?>" 
                       min="65" max="100" placeholder="Enter art grade" required>
            </div>
            
            <button type="submit" class="submit-btn">Calculate Grade</button>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>