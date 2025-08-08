<?php
// Initialize variables
$bmi = '';
$category = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize inputs
    $weight = filter_input(INPUT_POST, 'weight', FILTER_VALIDATE_FLOAT);
    $height_cm = filter_input(INPUT_POST, 'height', FILTER_VALIDATE_FLOAT);

    if (!$weight || !$height_cm) {
        $error = 'Please enter valid numbers for weight and height.';
    } else {
        // Convert height from cm to meters
        $height_m = $height_cm / 100;

        if ($height_m <= 0) {
            $error = 'Height must be greater than zero.';
        } else {
            // Calculate BMI
            $bmi = $weight / ($height_m * $height_m);
            $bmi = round($bmi, 2);

            // Determine category
            if ($bmi < 18.5) {
                $category = 'Underweight';
            } elseif ($bmi < 25) {
                $category = 'Normal weight';
            } elseif ($bmi < 30) {
                $category = 'Overweight';
            } else {
                $category = 'Obesity';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BMI Calculator</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f0f0; padding: 2rem; }
        .calculator { background: #fff; padding: 1.5rem; border-radius: 8px; max-width: 400px; margin: auto; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        input[type="number"] { width: 100%; padding: .5rem; margin-bottom: 1rem; }
        button { padding: .5rem 1rem; }
        .result { margin-top: 1rem; font-weight: bold; }
        .error { color: #c00; }
    </style>
</head>
<body>
    <div class="calculator">
        <h2>BMI Calculator</h2>
        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form method="post">
            <label>
                Weight (kg):<br>
                <input type="number" name="weight" step="0.1" value="<?= isset($_POST['weight']) ? htmlspecialchars($_POST['weight']) : '' ?>" required>
            </label>
            <label>
                Height (cm):<br>
                <input type="number" name="height" step="0.1" value="<?= isset($_POST['height']) ? htmlspecialchars($_POST['height']) : '' ?>" required>
            </label>
            <button type="submit">Calculate BMI</button>
        </form>

        <?php if ($bmi !== ''): ?>
            <div class="result">
                Your BMI is <?= $bmi ?> (<?= $category ?>)
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
