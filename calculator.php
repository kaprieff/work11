<?php

$number1 = $_POST['number1'] ?? $_GET['number1'] ?? '';
$number2 = $_POST['number2'] ?? $_GET['number2'] ?? '';
$operation = $_POST['operation'] ?? $_GET['operation'] ?? '+';

$result = '';
$error = '';

if ($_POST || $_GET) {
    if (!is_numeric($number1) || !is_numeric($number2)) {
        $error = 'Ошибка: введите числа';
    } else {
        $n1 = (float)$number1;
        $n2 = (float)$number2;

        switch ($operation) {
            case '+':
                $result = $n1 + $n2;
                break;
            case '-':
                $result = $n1 - $n2;
                break;
            case '*':
                $result = $n1 * $n2;
                break;
            case '/':
                if ($n2 == 0) {
                    $error = 'Ошибка: деление на ноль';
                } else {
                    $result = $n1 / $n2;
                }
                break;
            default:
                $error = 'Ошибка: неверная операция';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Калькулятор</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin: 10px 0; }
        label { display: inline-block; width: 120px; }
        input, select { padding: 5px; }
        .result { margin-top: 20px; font-weight: bold; color: #2e7d32; }
        .error { margin-top: 20px; color: #c62828; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Калькулятор</h1>
    <form method="post">
        <div class="form-group">
            <label for="number1">Первое число:</label>
            <input type="text" id="number1" name="number1" value="<?php echo htmlspecialchars($number1); ?>" required>
        </div>
        <div class="form-group">
            <label for="number2">Второе число:</label>
            <input type="text" id="number2" name="number2" value="<?php echo htmlspecialchars($number2); ?>" required>
        </div>
        <div class="form-group">
            <label for="operation">Операция:</label>
            <select id="operation" name="operation">
                <option value="+" <?php echo $operation === '+' ? 'selected' : ''; ?>>+</option>
                <option value="-" <?php echo $operation === '-' ? 'selected' : ''; ?>>-</option>
                <option value="*" <?php echo $operation === '*' ? 'selected' : ''; ?>>*</option>
                <option value="/" <?php echo $operation === '/' ? 'selected' : ''; ?>>/</option>
            </select>
        </div>
        <div class="form-group">
            <button type="submit">Посчитать</button>
        </div>
    </form>

    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php elseif ($result !== ''): ?>
        <div class="result">Результат: <?php echo htmlspecialchars($result); ?></div>
    <?php endif; ?>
</body>
</html>